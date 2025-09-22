<?php
namespace App\Games\FlowersNET
{
    set_time_limit(5);
    use Illuminate\Support\Facades\Log;

    class Server
    {
        private $paylines = [
            [0, 0, 0, 0, 0], [1, 1, 1, 1, 1], [2, 2, 2, 2, 2], [0, 1, 2, 1, 0], [2, 1, 0, 1, 2],
            [0, 0, 1, 2, 2], [2, 2, 1, 0, 0], [1, 0, 0, 0, 1], [1, 2, 2, 2, 1], [0, 1, 0, 1, 0],
            [2, 1, 2, 1, 2], [1, 1, 0, 1, 1], [1, 1, 2, 1, 1], [0, 1, 1, 1, 0], [2, 1, 1, 1, 2],
            [1, 0, 1, 2, 1], [1, 2, 1, 0, 1], [0, 1, 2, 2, 2], [2, 1, 0, 0, 0], [0, 2, 0, 2, 0],
            [2, 0, 2, 0, 2], [1, 0, 2, 0, 1], [1, 2, 0, 2, 1], [0, 0, 2, 0, 0], [2, 2, 0, 2, 2],
            [0, 2, 2, 2, 0], [2, 0, 0, 0, 2], [0, 1, 1, 2, 2], [2, 1, 1, 0, 0], [1, 2, 0, 1, 2]
        ];

        public function handle($action, $userId, $user, $game, $shop, $postData, $gameStateData = [])
        {
            try
            {
                $sid = $shop['id'];
                $playerId = $userId;

                $slotSettings = new SlotSettings($sid, $playerId, $user, $game, $shop, $gameStateData, [], [], $user['currency']);
                if( !$slotSettings->is_active() )
                {
                    $response = '{"responseEvent":"error","responseType":"","serverResponse":"Game is disabled"}';
                    exit( $response );
                }

                $balanceInCents = round($slotSettings->GetBalance() * $slotSettings->CurrentDenom * 100);
                $result_tmp = [];
                $aid = '';
                $postData['slotEvent'] = 'bet';
                if( $postData['action'] == 'freespin' )
                {
                    $postData['slotEvent'] = 'freespin';
                    $postData['action'] = 'spin';
                }
                if( $postData['action'] == 'init' || $postData['action'] == 'reloadbalance' )
                {
                    $postData['action'] = 'init';
                    $postData['slotEvent'] = 'init';
                }
                if( $postData['action'] == 'paytable' )
                {
                    $postData['slotEvent'] = 'paytable';
                }
                if( $postData['action'] == 'initfreespin' )
                {
                    $postData['slotEvent'] = 'initfreespin';
                }
                if( isset($postData['bet_denomination']) && $postData['bet_denomination'] >= 1 )
                {
                    $postData['bet_denomination'] = $postData['bet_denomination'] / 100;
                    $slotSettings->CurrentDenom = $postData['bet_denomination'];
                    $slotSettings->CurrentDenomination = $postData['bet_denomination'];
                    $slotSettings->SetGameData($slotSettings->slotId . 'GameDenom', $postData['bet_denomination']);
                }
                else if( $slotSettings->HasGameData($slotSettings->slotId . 'GameDenom') )
                {
                    $postData['bet_denomination'] = $slotSettings->GetGameData($slotSettings->slotId . 'GameDenom');
                    $slotSettings->CurrentDenom = $postData['bet_denomination'];
                    $slotSettings->CurrentDenomination = $postData['bet_denomination'];
                }
                $balanceInCents = round($slotSettings->GetBalance() * $slotSettings->CurrentDenom * 100);
                if( $postData['slotEvent'] == 'bet' )
                {
                    $lines = 30;
                    $betline = $postData['bet_betlevel'];
                    if( $lines <= 0 || $betline <= 0.0001 )
                    {
                        $response = '{"responseEvent":"error","responseType":"' . $postData['slotEvent'] . '","serverResponse":"invalid bet state"}';
                        exit( $response );
                    }
                    if( $slotSettings->GetBalance() < ($lines * $betline) )
                    {
                        $response = '{"responseEvent":"error","responseType":"' . $postData['slotEvent'] . '","serverResponse":"invalid balance"}';
                        exit( $response );
                    }
                }
                if( $slotSettings->GetGameData($slotSettings->slotId . 'FreeGames') < $slotSettings->GetGameData($slotSettings->slotId . 'CurrentFreeGame') && $postData['slotEvent'] == 'freespin' )
                {
                    $response = '{"responseEvent":"error","responseType":"' . $postData['slotEvent'] . '","serverResponse":"invalid bonus state"}';
                    exit( $response );
                }
                $aid = (string)$postData['action'];
                switch( $aid )
                {
                    case 'init':
                        $result_tmp[] = $this->doInit($slotSettings, $balanceInCents);
                        break;
                    case 'paytable':
                        $result_tmp[] = $this->doPaytable($slotSettings);
                        break;
                    case 'initfreespin':
                        $result_tmp[] = $this->doInitFreespin($slotSettings);
                        break;
                    case 'spin':
                        $result_tmp[] = $this->doSpin($slotSettings, $postData, $balanceInCents);
                        break;
                }
                $response = $result_tmp[0];
                $slotSettings->SaveGameData();
                $slotSettings->SaveGameDataStatic();
                echo $response;
            }
            catch (\Exception $e)
            {
                if( isset($slotSettings) )
                {
                    $slotSettings->InternalErrorSilent($e);
                }
                else
                {
                    $strLog = '';
                    $strLog .= "\n";
                    $strLog .= ('{"responseEvent":"error","responseType":"' . $e . '","serverResponse":"InternalError","request":' . json_encode($_REQUEST) . ',"requestRaw":' . file_get_contents('php://input') . '}');
                    $strLog .= "\n";
                    $strLog .= ' ############################################### ';
                    $strLog .= "\n";
                    $slg = '';
                    if( file_exists(storage_path('logs/') . 'GameInternal.log') )
                    {
                        $slg = file_get_contents(storage_path('logs/') . 'GameInternal.log');
                    }
                    file_put_contents(storage_path('logs/') . 'GameInternal.log', $slg . $strLog);
                }
            }
        }

        private function doInit($slotSettings, $balanceInCents)
        {
            $gameBets = $slotSettings->Bet;
            $lastEvent = $slotSettings->GetHistory();
            $slotSettings->SetGameData('FlowersNETBonusWin', 0);
            $slotSettings->SetGameData('FlowersNETFreeGames', 0);
            $slotSettings->SetGameData('FlowersNETCurrentFreeGame', 0);
            $slotSettings->SetGameData('FlowersNETTotalWin', 0);
            $slotSettings->SetGameData('FlowersNETFreeBalance', 0);
            $freeState = '';
            if( $lastEvent != 'NULL' )
            {
                $slotSettings->SetGameData($slotSettings->slotId . 'BonusWin', $lastEvent->serverResponse->bonusWin);
                $slotSettings->SetGameData($slotSettings->slotId . 'FreeGames', $lastEvent->serverResponse->totalFreeGames);
                $slotSettings->SetGameData($slotSettings->slotId . 'CurrentFreeGame', $lastEvent->serverResponse->currentFreeGames);
                $slotSettings->SetGameData($slotSettings->slotId . 'TotalWin', $lastEvent->serverResponse->bonusWin);
                $slotSettings->SetGameData($slotSettings->slotId . 'FreeBalance', $lastEvent->serverResponse->Balance);
                $freeState = $lastEvent->serverResponse->freeState;
                $reels = $lastEvent->serverResponse->reelsSymbols;
                $curReels = $this->getReelsResponse($reels);
            }
            else
            {
                $reels = $slotSettings->GetReelStrips('none', 'bet');
                $curReels = $this->getReelsResponse($reels);
            }
            for( $d = 0; $d < count($slotSettings->Denominations); $d++ )
            {
                $slotSettings->Denominations[$d] = $slotSettings->Denominations[$d] * 100;
            }
            if( $slotSettings->GetGameData('FlowersNETCurrentFreeGame') < $slotSettings->GetGameData('FlowersNETFreeGames') && $slotSettings->GetGameData('FlowersNETFreeGames') > 0 )
            {
                $freeState = $this->getFreeState($slotSettings, $balanceInCents);
            }

            $response = [
                'rs.i1.r.i0.syms' => 'SYM6,SYM9,SYM11',
                'bl.i6.coins' => 1,
                'g4mode' => 'false',
                'bl.i11.line' => '0,1,0,1,0',
                'bl.i17.reelset' => 'ALL',
                'historybutton' => 'false',
                'bl.i15.id' => 15,
                'bl.i25.line' => '1,0,2,0,1',
                'rs.i0.r.i4.hold' => 'false',
                'bl.i5.id' => 5,
                'gameEventSetters.enabled' => 'false',
                'rs.i1.r.i2.hold' => 'false',
                'rs.i1.r.i3.pos' => 0,
                'rs.i0.r.i1.syms' => 'SYM9,SYM17,SYM10',
                'bl.i3.coins' => 1,
                'bl.i21.id' => 21,
                'bl.i10.coins' => 1,
                'bl.i18.id' => 18,
                'game.win.cents' => 0,
                'staticsharedurl' => 'https://static-shared.casinomodule.com/gameclient_html/devicedetection/current',
                'bl.i23.reelset' => 'ALL',
                'bl.i10.line' => '1,2,1,2,1',
                'bl.i0.reelset' => 'ALL',
                'bl.i20.coins' => 1,
                'rs.i1.r.i3.hold' => 'false',
                'totalwin.coins' => 0,
                'bl.i18.coins' => 1,
                'bl.i5.line' => '0,0,1,0,0',
                'gamestate.current' => 'basic',
                'bl.i10.id' => 10,
                'bl.i28.coins' => 1,
                'bl.i3.reelset' => 'ALL',
                'bl.i4.line' => '2,1,0,1,2',
                'bl.i27.line' => '0,1,2,2,2',
                'jackpotcurrency' => '&#x20AC;',
                'bl.i7.line' => '1,2,2,2,1',
                'bl.i13.coins' => 1,
                'bl.i26.reelset' => 'ALL',
                'bl.i24.line' => '2,0,1,2,0',
                'bl.i27.id' => 27,
                'rs.i0.r.i0.syms' => 'SYM6,SYM8,SYM10',
                'rs.i0.r.i3.syms' => 'SYM8,SYM6,SYM5',
                'rs.i1.r.i1.syms' => 'SYM9,SYM17,SYM10',
                'bl.i2.id' => 2,
                'bl.i16.coins' => 1,
                'rs.i1.r.i1.pos' => 0,
                'bl.i9.coins' => 1,
                'bl.i7.reelset' => 'ALL',
                'isJackpotWin' => 'false',
                'rs.i0.r.i0.pos' => 0,
                'bl.i14.reelset' => 'ALL',
                'bl.i24.id' => 24,
                'rs.i0.r.i1.pos' => 0,
                'bl.i22.coins' => 1,
                'rs.i1.r.i3.syms' => 'SYM8,SYM6,SYM5',
                'game.win.coins' => 0,
                'bl.i29.coins' => 1,
                'bl.i13.id' => 13,
                'bl.i28.line' => '2,1,0,0,0',
                'rs.i1.r.i0.hold' => 'false',
                'rs.i0.r.i1.hold' => 'false',
                'bl.i3.id' => 3,
                'bl.i22.line' => '2,2,0,2,2',
                'bl.i12.coins' => 1,
                'bl.i8.reelset' => 'ALL',
                'clientaction' => 'init',
                'bl.i9.line' => '1,0,1,0,1',
                'rs.i0.r.i2.hold' => 'false',
                'bl.i16.id' => 16,
                'casinoID' => 'netent',
                'betlevel.standard' => 1,
                'bl.i5.coins' => 1,
                'bl.i10.reelset' => 'ALL',
                'gameover' => 'true',
                'bl.i25.reelset' => 'ALL',
                'bl.i8.id' => 8,
                'bl.i23.coins' => 1,
                'rs.i0.r.i3.pos' => 0,
                'bl.i11.coins' => 1,
                'bl.i22.reelset' => 'ALL',
                'bl.i13.reelset' => 'ALL',
                'bl.i0.id' => 0,
                'bl.i6.line' => '2,2,1,2,2',
                'bl.i22.id' => 22,
                'bl.i12.line' => '2,1,2,1,2',
                'bl.i0.line' => '1,1,1,1,1',
                'nextaction' => 'spin',
                'bl.i15.line' => '0,1,1,1,0',
                'bl.i29.reelset' => 'ALL',
                'bl.i3.line' => '0,1,2,1,0',
                'bl.i19.id' => 19,
                'bl.i4.reelset' => 'ALL',
                'bl.i4.coins' => 1,
                'rs.i0.r.i2.syms' => 'SYM8,SYM13,SYM11',
                'bl.i18.line' => '2,0,2,0,2',
                'game.win.amount' => 0,
                'betlevel.all' => '1,2,3,4,5',
                'bl.i9.id' => 9,
                'bl.i17.line' => '0,2,0,2,0',
                'denomination.all' => implode(',', $slotSettings->Denominations),
                'bl.i11.id' => 11,
                'playercurrency' => '&#x20AC;',
                'bl.i27.coins' => 1,
                'bl.i9.reelset' => 'ALL',
                'bl.i17.coins' => 1,
                'bl.i28.id' => 28,
                'bl.i1.id' => 1,
                'bl.i19.reelset' => 'ALL',
                'bl.i25.id' => 25,
                'bl.i11.reelset' => 'ALL',
                'bl.i16.line' => '2,1,1,1,2',
                'rs.i0.id' => 'freespin',
                'credit' => $balanceInCents,
                'rs.i1.r.i4.pos' => 0,
                'denomination.standard' => $slotSettings->CurrentDenomination * 100,
                'bl.i21.line' => '0,0,2,0,0',
                'bl.i1.reelset' => 'ALL',
                'multiplier' => 1,
                'bl.i14.id' => 14,
                'bl.i19.line' => '0,2,2,2,0',
                'bl.i21.coins' => 1,
                'bl.i28.reelset' => 'ALL',
                'bl.i12.reelset' => 'ALL',
                'bl.i2.coins' => 1,
                'bl.i6.id' => 6,
                'bl.i1.line' => '0,0,0,0,0',
                'bl.i21.reelset' => 'ALL',
                'autoplay' => '10,25,50,75,100,250,500,750,1000',
                'bl.i20.id' => 20,
                'rs.i1.r.i4.syms' => 'SYM1,SYM3,SYM14',
                'bl.i17.id' => 17,
                'gamesoundurl' => '',
                'rs.i1.r.i2.pos' => 0,
                'bl.i16.reelset' => 'ALL',
                'nearwinallowed' => 'true',
                'bl.i5.reelset' => 'ALL',
                'bl.i24.coins' => 1,
                'bl.i19.coins' => 1,
                'bl.i7.id' => 7,
                'bl.i18.reelset' => 'ALL',
                'bl.i8.line' => '1,0,0,0,1',
                'playercurrencyiso' => $slotSettings->slotCurrency,
                'bl.i1.coins' => 1,
                'bl.i14.line' => '1,1,2,1,1',
                'playforfun' => 'false',
                'jackpotcurrencyiso' => $slotSettings->slotCurrency,
                'rs.i0.r.i4.syms' => 'SYM1,SYM1,SYM1',
                'bl.i8.coins' => 1,
                'bl.i23.id' => 23,
                'bl.i15.coins' => 1,
                'bl.i25.coins' => 1,
                'rs.i0.r.i2.pos' => 0,
                'bl.i2.line' => '2,2,2,2,2',
                'bl.i13.line' => '1,1,0,1,1',
                'rs.i1.r.i2.syms' => 'SYM8,SYM13,SYM10',
                'bl.i24.reelset' => 'ALL',
                'rs.i1.r.i0.pos' => 0,
                'totalwin.cents' => 0,
                'bl.i0.coins' => 1,
                'bl.i2.reelset' => 'ALL',
                'rs.i0.r.i0.hold' => 'false',
                'restore' => 'false',
                'rs.i1.id' => 'basic',
                'bl.i12.id' => 12,
                'bl.i29.id' => 29,
                'rs.i1.r.i4.hold' => 'false',
                'bl.i4.id' => 4,
                'rs.i0.r.i4.pos' => 0,
                'bl.i7.coins' => 1,
                'bl.i26.coins' => 1,
                'bl.i27.reelset' => 'ALL',
                'bl.standard' => '0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29',
                'bl.i29.line' => '1,0,1,2,1',
                'bl.i6.reelset' => 'ALL',
                'bl.i20.line' => '2,0,0,0,2',
                'bl.i23.line' => '0,2,1,0,2',
                'bl.i20.reelset' => 'ALL',
                'bl.i26.id' => 26,
                'wavecount' => 1,
                'bl.i14.coins' => 1,
                'bl.i15.reelset' => 'ALL',
                'rs.i1.r.i1.hold' => 'false',
                'rs.i0.r.i3.hold' => 'false',
                'bl.i26.line' => '1,2,0,2,1'
            ];
            return http_build_query($response) . $curReels . $freeState;
        }

        private function doPaytable($slotSettings)
        {
            $paytable = [];
            $paytable['pt.i0.id'] = 'basic';
            $paytable['pt.i1.id'] = 'freespin';
            $paytable['pt.i0.comp.i0.symbol'] = 'SYM1';
            $paytable['pt.i0.comp.i0.type'] = 'betline';
            $paytable['pt.i0.comp.i0.n'] = 3;
            $paytable['pt.i0.comp.i0.multi'] = 250;
            $paytable['pt.i0.comp.i0.freespins'] = 0;
            $paytable['pt.i0.comp.i1.symbol'] = 'SYM1';
            $paytable['pt.i0.comp.i1.type'] = 'betline';
            $paytable['pt.i0.comp.i1.n'] = 4;
            $paytable['pt.i0.comp.i1.multi'] = 1000;
            $paytable['pt.i0.comp.i1.freespins'] = 0;
            $paytable['pt.i0.comp.i2.symbol'] = 'SYM1';
            $paytable['pt.i0.comp.i2.type'] = 'betline';
            $paytable['pt.i0.comp.i2.n'] = 5;
            $paytable['pt.i0.comp.i2.multi'] = 5000;
            $paytable['pt.i0.comp.i2.freespins'] = 0;
            $paytable['pt.i0.comp.i3.symbol'] = 'SYM3';
            $paytable['pt.i0.comp.i3.type'] = 'betline';
            $paytable['pt.i0.comp.i3.n'] = 3;
            $paytable['pt.i0.comp.i3.multi'] = 20;
            $paytable['pt.i0.comp.i3.freespins'] = 0;
            $paytable['pt.i0.comp.i4.symbol'] = 'SYM3';
            $paytable['pt.i0.comp.i4.type'] = 'betline';
            $paytable['pt.i0.comp.i4.n'] = 4;
            $paytable['pt.i0.comp.i4.multi'] = 40;
            $paytable['pt.i0.comp.i4.freespins'] = 0;
            $paytable['pt.i0.comp.i5.symbol'] = 'SYM3';
            $paytable['pt.i0.comp.i5.type'] = 'betline';
            $paytable['pt.i0.comp.i5.n'] = 5;
            $paytable['pt.i0.comp.i5.multi'] = 160;
            $paytable['pt.i0.comp.i5.freespins'] = 0;
            $paytable['pt.i0.comp.i6.symbol'] = 'SYM4';
            $paytable['pt.i0.comp.i6.type'] = 'betline';
            $paytable['pt.i0.comp.i6.n'] = 3;
            $paytable['pt.i0.comp.i6.multi'] = 15;
            $paytable['pt.i0.comp.i6.freespins'] = 0;
            $paytable['pt.i0.comp.i7.symbol'] = 'SYM4';
            $paytable['pt.i0.comp.i7.type'] = 'betline';
            $paytable['pt.i0.comp.i7.n'] = 4;
            $paytable['pt.i0.comp.i7.multi'] = 35;
            $paytable['pt.i0.comp.i7.freespins'] = 0;
            $paytable['pt.i0.comp.i8.symbol'] = 'SYM4';
            $paytable['pt.i0.comp.i8.type'] = 'betline';
            $paytable['pt.i0.comp.i8.n'] = 5;
            $paytable['pt.i0.comp.i8.multi'] = 140;
            $paytable['pt.i0.comp.i8.freespins'] = 0;
            return http_build_query($paytable);
        }

        private function doInitFreespin($slotSettings)
        {
            $response = [
                'rs.i1.r.i0.syms' => 'SYM5,SYM0,SYM6',
                'freespins.betlevel' => 1,
                'g4mode' => 'false',
                'freespins.win.coins' => 0,
                'playercurrency' => '&#x20AC;',
                'historybutton' => 'false',
                'rs.i0.r.i4.hold' => 'false',
                'gamestate.history' => 'basic',
                'rs.i1.r.i2.hold' => 'false',
                'rs.i1.r.i3.pos' => 18,
                'rs.i0.r.i1.syms' => 'SYM5,SYM5,SYM7',
                'game.win.cents' => 0,
                'rs.i0.id' => 'freespin',
                'rs.i1.r.i3.hold' => 'false',
                'totalwin.coins' => 0,
                'credit' => 497520,
                'rs.i1.r.i4.pos' => 30,
                'gamestate.current' => 'freespin',
                'freespins.initial' => 15,
                'jackpotcurrency' => '&#x20AC;',
                'multiplier' => 1,
                'bet.betlines' => '0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19',
                'rs.i0.r.i0.syms' => 'SYM2,SYM7,SYM7',
                'freespins.denomination' => '2.000',
                'rs.i0.r.i3.syms' => 'SYM4,SYM4,SYM4',
                'rs.i1.r.i1.syms' => 'SYM2,SYM3,SYM3',
                'rs.i1.r.i1.pos' => 3,
                'freespins.win.cents' => 0,
                'freespins.totalwin.coins' => 0,
                'freespins.total' => 15,
                'isJackpotWin' => 'false',
                'gamestate.stack' => 'basic,freespin',
                'rs.i0.r.i0.pos' => 3,
                'rs.i1.r.i4.syms' => 'SYM1,SYM7,SYM7',
                'freespins.betlines' => '0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19',
                'gamesoundurl' => '',
                'rs.i1.r.i2.pos' => 15,
                'bet.betlevel' => 1,
                'rs.i1.nearwin' => '4,3',
                'rs.i0.r.i1.pos' => 18,
                'rs.i1.r.i3.syms' => 'SYM4,SYM0,SYM6',
                'game.win.coins' => 0,
                'playercurrencyiso' => $slotSettings->slotCurrency,
                'rs.i1.r.i0.hold' => 'false',
                'rs.i0.r.i1.hold' => 'false',
                'freespins.wavecount' => 1,
                'freespins.multiplier' => 1,
                'playforfun' => 'false',
                'jackpotcurrencyiso' => $slotSettings->slotCurrency,
                'clientaction' => 'initfreespin',
                'rs.i0.r.i2.hold' => 'false',
                'rs.i0.r.i4.syms' => 'SYM6,SYM5,SYM5',
                'rs.i0.r.i2.pos' => 0,
                'rs.i1.r.i2.syms' => 'SYM6,SYM6,SYM0',
                'rs.i1.r.i0.pos' => 24,
                'totalwin.cents' => 0,
                'gameover' => 'false',
                'rs.i0.r.i0.hold' => 'false',
                'rs.i1.id' => 'basic',
                'rs.i0.r.i3.pos' => 3,
                'rs.i1.r.i4.hold' => 'false',
                'freespins.left' => 15,
                'rs.i0.r.i4.pos' => 20,
                'rs.i1.r.i2.attention.i0' => 2,
                'rs.i1.r.i0.attention.i0' => 1,
                'rs.i1.r.i3.attention.i0' => 1,
                'nextaction' => 'freespin',
                'wavecount' => 1,
                'rs.i0.r.i2.syms' => 'SYM3,SYM3,SYM3',
                'rs.i1.r.i1.hold' => 'false',
                'rs.i0.r.i3.hold' => 'false',
                'game.win.amount' => '0.00',
                'bet.denomination' => 2,
                'freespins.totalwin.cents' => 0
            ];
            return http_build_query($response);
        }

        private function doSpin($slotSettings, $postData, $balanceInCents)
        {
            $lines = 30;
            $betline = $postData['bet_betlevel'];
            $allbet = $betline * $lines;

            if ($postData['slotEvent'] == 'bet') {
                $slotSettings->SetBalance(-1 * $allbet, $postData['slotEvent']);
                $bankSum = $allbet / 100 * $slotSettings->GetPercent();
                $slotSettings->SetBank($bankSum, 'bet');
                $slotSettings->SetGameData('FlowersNETBonusWin', 0);
                $slotSettings->SetGameData('FlowersNETFreeGames', 0);
                $slotSettings->SetGameData('FlowersNETCurrentFreeGame', 0);
                $slotSettings->SetGameData('FlowersNETTotalWin', 0);
                $slotSettings->SetGameData('FlowersNETFreeBalance', 0);
            }

            $winType = $slotSettings->GetSpinSettings($betline, $lines, 'bet');
            $reels = $slotSettings->GetReelStrips($winType, 'bet');

            $wins = $this->calculateWins($reels, $slotSettings, $betline, $lines);

            $totalWin = $wins['totalWin'];

            if ($totalWin > 0) {
                $slotSettings->SetBank(-1 * $totalWin, 'win');
                $slotSettings->SetBalance($totalWin);
            }

            $slotSettings->SaveLogReport($reels, $allbet, $lines, $totalWin, $postData['slotEvent']);

            return $this->buildSpinResponse($reels, $slotSettings, $balanceInCents, $totalWin, $wins['winLines'], $postData, $lines);
        }

        private function calculateWins($reels, $slotSettings, $betline, $lines)
        {
            $winLines = [];
            $totalWin = 0;

            for ($i = 0; $i < $lines; $i++) {
                $winLine = $this->paylines[$i];
                $lineSymbols = [];
                foreach ($winLine as $reelNum => $symbolNum) {
                    $lineSymbols[] = $reels['reel' . ($reelNum + 1)][$symbolNum];
                }

                $win = $this->getLineWin($lineSymbols, $slotSettings->Paytable, $betline);
                if ($win > 0) {
                    $winLines[] = [
                        'line' => $i,
                        'win' => $win,
                        'symbols' => $lineSymbols
                    ];
                    $totalWin += $win;
                }
            }

            return [
                'totalWin' => $totalWin,
                'winLines' => $winLines
            ];
        }

        private function getLineWin($line, $paytable, $bet)
        {
            $win = 0;
            $wildSymbol = 1;
            $doubleToSingle = [13 => 3, 14 => 4, 15 => 5, 16 => 6, 17 => 7, 12 => 0];

            $lineLength = count($line);
            if ($lineLength == 0) {
                return 0;
            }

            $firstSymbol = -1;
            foreach($line as $symbol){
                if($symbol != $wildSymbol){
                    $firstSymbol = $symbol;
                    break;
                }
            }

            if ($firstSymbol == -1) { // All wilds
                return $paytable['SYM_1'][5] * $bet;
            }

            $baseSymbol = isset($doubleToSingle[$firstSymbol]) ? $doubleToSingle[$firstSymbol] : $firstSymbol;

            $symbolCount = 0;
            for ($i = 0; $i < $lineLength; $i++) {
                $currentSymbol = $line[$i];
                $isWild = ($currentSymbol == $wildSymbol);

                $isDouble = isset($doubleToSingle[$currentSymbol]);

                $baseCurrentSymbol = isset($doubleToSingle[$currentSymbol]) ? $doubleToSingle[$currentSymbol] : $currentSymbol;

                if ($baseCurrentSymbol == $baseSymbol || $isWild) {
                    $symbolCount += $isDouble ? 2 : 1;
                } else {
                    break;
                }
            }

            if ($symbolCount > 0 && isset($paytable['SYM_' . $baseSymbol][$symbolCount])) {
                $win = $paytable['SYM_' . $baseSymbol][$symbolCount] * $bet;
            }

            return $win;
        }

        private function buildSpinResponse($reels, $slotSettings, $balanceInCents, $totalWin, $winLines, $postData, $lines)
        {
            $reelsResponse = $this->getReelsResponse($reels);
            $response = [
                'balance' => $balanceInCents,
                'prepaid' => 'false',
                'servertime' => round(microtime(true) * 1000),
                'b_denomination' => $slotSettings->CurrentDenomination,
                'b_betlevel' => $postData['bet_betlevel'],
                'b_betlines' => $lines,
                'win' => $totalWin,
                'totalwin' => $totalWin,
                'reels' => $reelsResponse,
                'wins' => $winLines,
                'gamestate' => 'basic',
                'nextaction' => 'spin',
                'gameover' => 'true'
            ];
            return http_build_query($response);
        }

        private function getReelsResponse($reels)
        {
            $response = '';
            for($i = 1; $i <= 5; $i++)
            {
                $response .= '&rs.i0.r.i' . ($i-1) . '.syms=SYM' . implode(',SYM', $reels['reel' . $i]);
                $response .= '&rs.i1.r.i' . ($i-1) . '.syms=SYM' . implode(',SYM', $reels['reel' . $i]);
            }
            for($i = 0; $i < 5; $i++)
            {
                $response .= '&rs.i0.r.i' . $i . '.pos=' . $reels['rp'][$i];
                $response .= '&rs.i1.r.i' . $i . '.pos=' . $reels['rp'][$i];
            }
            return $response;
        }

        private function getFreeState($slotSettings, $balanceInCents)
        {
            $fs = $slotSettings->GetGameData('FlowersNETFreeGames');
            $fsl = $slotSettings->GetGameData('FlowersNETFreeGames') - $slotSettings->GetGameData('FlowersNETCurrentFreeGame');
            $response = [
                'previous.rs.i0' => 'freespin',
                'bl.i6.coins' => 1,
                'bl.i17.reelset' => 'ALL',
                'rs.i0.nearwin' => '4,2,3',
                'bl.i15.id' => 15,
                'rs.i0.r.i1.attention.i0' => 1,
                'rs.i0.r.i4.hold' => 'false',
                'gamestate.history' => 'basic,freespin',
                'rs.i1.r.i2.hold' => 'false',
                'bl.i21.id' => 21,
                'game.win.cents' => 300,
                'staticsharedurl' => 'https://static-shared.casinomodule.com/gameclient_html/devicedetection/current',
                'bl.i23.reelset' => 'ALL',
                'bl.i10.line' => '1,2,1,2,1',
                'bl.i0.reelset' => 'ALL',
                'bl.i20.coins' => 1,
                'bl.i18.coins' => 1,
                'bl.i10.id' => 10,
                'freespins.initial' => 10,
                'bl.i3.reelset' => 'ALL',
                'bl.i4.line' => '2,1,0,1,2',
                'bl.i13.coins' => 1,
                'bl.i26.reelset' => 'ALL',
                'bl.i24.line' => '2,0,1,2,0',
                'bl.i27.id' => 27,
                'bl.i2.id' => 2,
                'rs.i1.r.i1.pos' => 68,
                'rs.i0.r.i0.pos' => 66,
                'bl.i14.reelset' => 'ALL',
                'game.win.coins' => 60,
                'bl.i28.line' => '2,1,0,0,0',
                'rs.i1.r.i0.hold' => 'false',
                'bl.i3.id' => 3,
                'bl.i22.line' => '2,2,0,2,2',
                'bl.i12.coins' => 1,
                'bl.i8.reelset' => 'ALL',
                'clientaction' => 'init',
                'rs.i0.r.i2.hold' => 'false',
                'bl.i16.id' => 16,
                'casinoID' => 'netent',
                'bl.i5.coins' => 1,
                'bl.i8.id' => 8,
                'rs.i0.r.i3.pos' => 77,
                'bl.i6.line' => '2,2,1,2,2',
                'bl.i22.id' => 22,
                'rs.i1.r.i2.attention.i0' => 1,
                'bl.i12.line' => '2,1,2,1,2',
                'bl.i0.line' => '1,1,1,1,1',
                'bl.i29.reelset' => 'ALL',
                'game.win.amount' => '3.00',
                'betlevel.all' => '1,2,3,4,5',
                'denomination.all' => implode(',', $slotSettings->Denominations),
                'bl.i27.coins' => 1,
                'current.rs.i0' => 'freespin',
                'bl.i1.id' => 1,
                'bl.i25.id' => 25,
                'rs.i1.r.i4.pos' => 11,
                'denomination.standard' => $slotSettings->CurrentDenomination * 100,
                'multiplier' => 3,
                'bl.i14.id' => 14,
                'bl.i19.line' => '0,2,2,2,0',
                'freespins.denomination' => '5.000',
                'bl.i12.reelset' => 'ALL',
                'bl.i2.coins' => 1,
                'bl.i6.id' => 6,
                'bl.i21.reelset' => 'ALL',
                'autoplay' => '10,25,50,75,100,250,500,750,1000',
                'freespins.totalwin.coins' => 0,
                'freespins.total' => $fs,
                'bl.i20.id' => 20,
                'gamestate.stack' => 'basic,freespin',
                'gamesoundurl' => '',
                'bet.betlevel' => 1,
                'bl.i5.reelset' => 'ALL',
                'bl.i24.coins' => 1,
                'bl.i19.coins' => 1,
                'bl.i7.id' => 7,
                'bl.i18.reelset' => 'ALL',
                'playercurrencyiso' => $slotSettings->slotCurrency,
                'bl.i1.coins' => 1,
                'rs.i0.r.i2.attention.i0' => 2,
                'bl.i14.line' => '1,1,2,1,1',
                'freespins.multiplier' => 3,
                'playforfun' => 'false',
                'jackpotcurrencyiso' => $slotSettings->slotCurrency,
                'bl.i25.coins' => 1,
                'rs.i0.r.i2.pos' => 10,
                'bl.i13.line' => '1,1,0,1,1',
                'bl.i24.reelset' => 'ALL',
                'rs.i1.r.i0.pos' => 45,
                'bl.i0.coins' => 1,
                'bl.i2.reelset' => 'ALL',
                'rs.i1.r.i4.hold' => 'false',
                'freespins.left' => $fsl,
                'bl.i26.coins' => 1,
                'bl.i27.reelset' => 'ALL',
                'bl.standard' => '0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29',
                'bl.i29.line' => '1,0,1,2,1',
                'bl.i23.line' => '0,2,1,0,2',
                'bl.i26.id' => 26,
                'bl.i15.reelset' => 'ALL',
                'rs.i0.r.i3.hold' => 'false',
                'bet.denomination' => $slotSettings->CurrentDenomination * 100,
                'g4mode' => 'false',
                'bl.i11.line' => '0,1,0,1,0',
                'freespins.win.coins' => 0,
                'historybutton' => 'false',
                'bl.i25.line' => '1,0,2,0,1',
                'bl.i5.id' => 5,
                'gameEventSetters.enabled' => 'false',
                'next.rs' => 'freespin',
                'rs.i1.r.i3.pos' => 26,
                'bl.i3.coins' => 1,
                'bl.i10.coins' => 1,
                'bl.i18.id' => 18,
                'rs.i1.r.i3.hold' => 'false',
                'totalwin.coins' => 60,
                'bl.i5.line' => '0,0,1,0,0',
                'gamestate.current' => 'freespin',
                'bl.i28.coins' => 1,
                'bl.i27.line' => '0,1,2,2,2',
                'jackpotcurrency' => '&#x20AC;',
                'bl.i7.line' => '1,2,2,2,1',
                'bet.betlines' => '0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29',
                'bl.i16.coins' => 1,
                'freespins.win.cents' => 0,
                'bl.i9.coins' => 1,
                'bl.i7.reelset' => 'ALL',
                'isJackpotWin' => 'false',
                'bl.i24.id' => 24,
                'freespins.betlines' => '0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29',
                'rs.i0.r.i1.pos' => 9,
                'bl.i22.coins' => 1,
                'bl.i29.coins' => 1,
                'bl.i13.id' => 13,
                'rs.i0.r.i1.hold' => 'false',
                'bl.i9.line' => '1,0,1,0,1',
                'betlevel.standard' => 1,
                'bl.i10.reelset' => 'ALL',
                'gameover' => 'false',
                'bl.i25.reelset' => 'ALL',
                'bl.i23.coins' => 1,
                'bl.i11.coins' => 1,
                'bl.i22.reelset' => 'ALL',
                'bl.i13.reelset' => 'ALL',
                'bl.i0.id' => 0,
                'nextaction' => 'freespin',
                'bl.i15.line' => '0,1,1,1,0',
                'bl.i3.line' => '0,1,2,1,0',
                'bl.i19.id' => 19,
                'bl.i4.reelset' => 'ALL',
                'bl.i4.coins' => 1,
                'bl.i18.line' => '2,0,2,0,2',
                'freespins.totalwin.cents' => 0,
                'bl.i9.id' => 9,
                'bl.i17.line' => '0,2,0,2,0',
                'bl.i11.id' => 11,
                'freespins.betlevel' => 1,
                'playercurrency' => '&#x20AC;',
                'bl.i9.reelset' => 'ALL',
                'bl.i17.coins' => 1,
                'bl.i28.id' => 28,
                'bl.i19.reelset' => 'ALL',
                'bl.i11.reelset' => 'ALL',
                'bl.i16.line' => '2,1,1,1,2',
                'rs.i0.id' => 'basic',
                'credit' => $balanceInCents,
                'bl.i21.line' => '0,0,2,0,0',
                'bl.i1.reelset' => 'ALL',
                'last.rs' => 'freespin',
                'bl.i21.coins' => 1,
                'bl.i28.reelset' => 'ALL',
                'bl.i1.line' => '0,0,0,0,0',
                'bl.i17.id' => 17,
                'rs.i1.r.i2.pos' => 27,
                'bl.i16.reelset' => 'ALL',
                'nearwinallowed' => 'true',
                'bl.i8.line' => '1,0,0,0,1',
                'freespins.wavecount' => 1,
                'bl.i8.coins' => 1,
                'bl.i23.id' => 23,
                'bl.i15.coins' => 1,
                'bl.i2.line' => '2,2,2,2,2',
                'totalwin.cents' => 300,
                'rs.i0.r.i0.hold' => 'false',
                'restore' => 'true',
                'rs.i1.id' => 'freespin',
                'bl.i12.id' => 12,
                'bl.i29.id' => 29,
                'bl.i4.id' => 4,
                'rs.i0.r.i4.pos' => 39,
                'bl.i7.coins' => 1,
                'bl.i6.reelset' => 'ALL',
                'bl.i20.line' => '2,0,0,0,2',
                'bl.i20.reelset' => 'ALL',
                'wavecount' => 1,
                'bl.i14.coins' => 1,
                'rs.i1.r.i1.hold' => 'false',
                'bl.i26.line' => '1,2,0,2,1'
            ];
            return http_build_query($response);
        }
    }
}
