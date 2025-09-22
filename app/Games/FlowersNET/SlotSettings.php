<?php
namespace App\Games\FlowersNET
{
use Illuminate\Support\Facades\Log;

    class SlotSettings extends \App\Games\BaseSlotSettings
    {
        public $splitScreen = null;
        public $slotFastStop = null;
        public $Percent = null;
        public $jpgPercentZero = false;
        public $toGameBanks = null;
        public $toSlotJackBanks = null;
        public $toSysJackBanks = null;
        public $betProfit = null;
        public $betRemains = null;
        public $betRemains0 = null;
        public $AllBet = null;
        private $shop_id = null;

        public function __construct($sid, $playerId, $user, $game, $shop, $gameData, $jpgs = [], $gameDataStatic = [], $currency = 'USD')
        {
            parent::__construct($user, $game, $shop, $gameData, $jpgs, $gameDataStatic, $currency);

            $this->slotId = $sid;
            $this->playerId = $playerId;
            $this->slotCurrency = $currency;
            $this->MaxWin = is_array($this->shop) ? $this->shop['max_win'] : $this->shop->max_win;
            $this->increaseRTP = 1;

            $this->scaleMode = 0;
            $this->numFloat = 0;
            $this->Paytable['SYM_0'] = [
                0,
                0,
                0,
                0,
                2,
                2,
                2,
                2,
                4,
                10
            ];
            $this->Paytable['SYM_1'] = [
                0,
                0,
                0,
                250,
                1000,
                5000,
                0,
                0,
                0,
                0,
                0
            ];
            $this->Paytable['SYM_2'] = [
                0,
                0,
                0,
                0,
                0,
                0,
                0,
                0,
                0,
                0,
                0
            ];
            $this->Paytable['SYM_3'] = [
                0,
                0,
                0,
                20,
                40,
                160,
                250,
                400,
                600,
                1000,
                2000
            ];
            $this->Paytable['SYM_4'] = [
                0,
                0,
                0,
                15,
                35,
                140,
                225,
                350,
                550,
                900,
                1800
            ];
            $this->Paytable['SYM_5'] = [
                0,
                0,
                0,
                15,
                30,
                120,
                200,
                300,
                500,
                800,
                1600
            ];
            $this->Paytable['SYM_6'] = [
                0,
                0,
                0,
                10,
                25,
                100,
                175,
                250,
                450,
                700,
                1400
            ];
            $this->Paytable['SYM_7'] = [
                0,
                0,
                0,
                10,
                20,
                80,
                150,
                200,
                400,
                600,
                1200
            ];
            $this->Paytable['SYM_8'] = [
                0,
                0,
                0,
                5,
                20,
                200,
                0,
                0,
                0,
                0,
                0
            ];
            $this->Paytable['SYM_9'] = [
                0,
                0,
                0,
                5,
                20,
                150,
                0,
                0,
                0,
                0,
                0
            ];
            $this->Paytable['SYM_10'] = [
                0,
                0,
                0,
                5,
                15,
                125,
                0,
                0,
                0,
                0,
                0
            ];
            $this->Paytable['SYM_11'] = [
                0,
                0,
                0,
                5,
                15,
                100,
                0,
                0,
                0,
                0,
                0
            ];
            $this->Paytable['SYM_12'] = [
                0,
                0,
                0,
                0,
                2,
                2,
                2,
                2,
                4,
                10
            ];
            $this->Paytable['SYM_13'] = [
                0,
                0,
                0,
                20,
                40,
                160,
                250,
                400,
                600,
                1000,
                2000
            ];
            $this->Paytable['SYM_14'] = [
                0,
                0,
                0,
                15,
                35,
                140,
                225,
                350,
                550,
                900,
                1800
            ];
            $this->Paytable['SYM_15'] = [
                0,
                0,
                0,
                15,
                30,
                120,
                200,
                300,
                500,
                800,
                1600
            ];
            $this->Paytable['SYM_16'] = [
                0,
                0,
                0,
                10,
                25,
                100,
                175,
                250,
                450,
                700,
                1400
            ];
            $this->Paytable['SYM_17'] = [
                0,
                0,
                0,
                10,
                20,
                80,
                150,
                200,
                400,
                600,
                1200
            ];

            $reel = new \App\Games\FlowersNET\GameReel();
            foreach( [
                'reelStrip1',
                'reelStrip2',
                'reelStrip3',
                'reelStrip4',
                'reelStrip5',
                'reelStrip6'
            ] as $reelStrip )
            {
                if( count($reel->reelsStrip[$reelStrip]) )
                {
                    $this->$reelStrip = $reel->reelsStrip[$reelStrip];
                }
            }
            $this->keyController = [
                '13' => 'uiButtonSpin,uiButtonSkip',
                '49' => 'uiButtonInfo',
                '50' => 'uiButtonCollect',
                '51' => 'uiButtonExit2',
                '52' => 'uiButtonLinesMinus',
                '53' => 'uiButtonLinesPlus',
                '54' => 'uiButtonBetMinus',
                '55' => 'uiButtonBetPlus',
                '56' => 'uiButtonGamble',
                '57' => 'uiButtonRed',
                '48' => 'uiButtonBlack',
                '189' => 'uiButtonAuto',
                '187' => 'uiButtonSpin'
            ];
            $this->slotReelsConfig = [
                [
                    425,
                    142,
                    3
                ],
                [
                    669,
                    142,
                    3
                ],
                [
                    913,
                    142,
                    3
                ],
                [
                    1157,
                    142,
                    3
                ],
                [
                    1401,
                    142,
                    3
                ]
            ];
            $this->slotBonusType = 1;
            $this->slotScatterType = 0;
            $this->splitScreen = false;
            $this->slotBonus = true;
            $this->slotGamble = true;
            $this->slotFastStop = 1;
            $this->slotExitUrl = '/';
            $this->slotWildMpl = 1;
            $this->GambleType = 1;
            $this->slotFreeCount = [
                0,
                0,
                0,
                0,
                10,
                15,
                20,
                25,
                30
            ];
            $this->slotFreeMpl = 3;
            $this->slotViewState = (is_array($game) ? ($game['slotViewState'] == '' ? 'Normal' : $game['slotViewState']) : ($game->slotViewState == '' ? 'Normal' : $game->slotViewState));
            $this->hideButtons = [];
            $this->slotJackPercent = [];
            $this->slotJackpot = [];
            for( $jp = 1; $jp <= 4; $jp++ )
            {
                $this->slotJackpot[] = is_array($game) ? $game['jp_' . $jp] : $game->{'jp_' . $jp};
                $this->slotJackPercent[] = is_array($game) ? $game['jp_' . $jp . '_percent'] : $game->{'jp_' . $jp . '_percent'};
            }
            $this->Line = [
                1,
                2,
                3,
                4,
                5,
                6,
                7,
                8,
                9,
                10,
                11,
                12,
                13,
                14,
                15
            ];
            $this->gameLine = [
                1,
                2,
                3,
                4,
                5,
                6,
                7,
                8,
                9,
                10,
                11,
                12,
                13,
                14,
                15
            ];
            $this->Bet = explode(',', (is_array($game) ? $game['bet'] : $game->bet));
            $this->Balance = is_array($user) ? $user['balance'] : $user->balance;
            $this->SymbolGame = [
                '1',
                '3',
                '4',
                '5',
                '6',
                '7',
                '8',
                '9',
                '10',
                '11'
            ];
            $this->shop_id = is_array($this->shop) ? ($this->shop['id'] ?? null) : $this->shop->id;
            $this->playerId = is_array($this->user) ? ($this->user['id'] ?? null) : $this->user->id;
            $this->slotDBId = is_array($this->game) ? ($this->game['id'] ?? null) : $this->game->id;
            $this->count_balance = is_array($this->user) ? ($this->user['count_balance'] ?? 0) : ($this->user->count_balance ?? 0);
            $this->Percent = is_array($this->shop) ? ($this->shop['percent'] ?? 0) : $this->shop->percent;
            $this->WinGamble = is_array($this->game) ? ($this->game['rezerv'] ?? 0) : $this->game->rezerv;
            $this->MaxWin = is_array($this->shop) ? $this->shop['max_win'] : $this->shop->max_win;
            $this->Denominations = is_array($this->game) ? ($this->game['denominations'] ?? [0.01]) : $this->game->denominations;
            $this->CurrentDenom = $this->Denominations[0] ?? 0.01;
            $this->increaseRTP = 1;
            $this->slotCurrency = is_array($this->shop) ? ($this->shop['currency'] ?? 'USD') : $this->shop->currency;
            $this->Bank = is_array($this->game) ? ($this->game['bank'] ?? 1000) : ($this->game->bank ?? 1000);
        }

        public function SetBank($sum, $slotState = '', $slotEvent = '')
        {
            if( $this->isBonusStart || $slotState == 'bonus' || $slotState == 'freespin' || $slotState == 'respin' )
            {
                $slotState = 'bonus';
            }
            else
            {
                $slotState = '';
            }
            if( $this->GetBank($slotState) + $sum < 0 )
            {
                $this->InternalError('Bank_   ' . $sum . '  CurrentBank_ ' . $this->GetBank($slotState) . ' CurrentState_ ' . $slotState . ' Trigger_ ' . ($this->GetBank($slotState) + $sum));
            }
            $sum = $sum * $this->CurrentDenom;
            $game = $this->game;
            $bankBonusSum = 0;
            if( $sum > 0 && $slotEvent == 'bet' )
            {
                $this->toGameBanks = 0;
                $this->toSlotJackBanks = 0;
                $this->toSysJackBanks = 0;
                $this->betProfit = 0;
                $prc = $this->GetPercent();
                $prc_b = 10;
                if( $prc <= $prc_b )
                {
                    $prc_b = 0;
                }
                $count_balance = $this->count_balance;
                $gameBet = $sum / $this->GetPercent() * 100;
                if( $count_balance < $gameBet && $count_balance > 0 )
                {
                    $firstBid = $count_balance;
                    $secondBid = $gameBet - $firstBid;
                    if( isset($this->betRemains0) )
                    {
                        $secondBid = $this->betRemains0;
                    }
                    $bankSum = $firstBid / 100 * $this->GetPercent();
                    $sum = $bankSum + $secondBid;
                    $bankBonusSum = $firstBid / 100 * $prc_b;
                }
                else if( $count_balance > 0 )
                {
                    $bankBonusSum = $gameBet / 100 * $prc_b;
                }
                for( $i = 0; $i < count($this->jpgs); $i++ )
                {
                    if( !$this->jpgPercentZero )
                    {
                        if( $count_balance < $gameBet && $count_balance > 0 )
                        {
                            $this->toSlotJackBanks += ($count_balance / 100 * $this->jpgs[$i]->percent);
                        }
                        else if( $count_balance > 0 )
                        {
                            $this->toSlotJackBanks += ($gameBet / 100 * $this->jpgs[$i]->percent);
                        }
                    }
                }
                $this->toGameBanks = $sum;
                $this->betProfit = $gameBet - $this->toGameBanks - $this->toSlotJackBanks - $this->toSysJackBanks;
            }
            if( $sum > 0 )
            {
                $this->toGameBanks = $sum;
            }
            if( $bankBonusSum > 0 )
            {
                $sum -= $bankBonusSum;
            }
            if( $sum == 0 && $slotEvent == 'bet' && isset($this->betRemains) )
            {
                $sum = $this->betRemains;
            }
        }

        public function SaveLogReport($spinSymbols, $bet, $lines, $win, $slotState)
        {
            $reportName = $this->slotId . ' ' . $slotState;
            if( $slotState == 'freespin' )
            {
                $reportName = $this->slotId . ' FG';
            }
            else if( $slotState == 'bet' )
            {
                $reportName = $this->slotId . '';
            }
            else if( $slotState == 'slotGamble' )
            {
                $reportName = $this->slotId . ' DG';
            }
            if( !isset($this->betProfit) )
            {
                $this->betProfit = 0;
                $this->toGameBanks = 0;
                $this->toSlotJackBanks = 0;
                $this->toSysJackBanks = 0;
            }
            if( !isset($this->toGameBanks) )
            {
                $this->toGameBanks = 0;
            }
        }

        public function GetSpinSettings($bet, $lines, $garantType = 'bet')
        {
            $curField = 10;
            switch( $lines )
            {
                case 10:
                    $curField = 10;
                    break;
                case 9:
                case 8:
                    $curField = 9;
                    break;
                case 7:
                case 6:
                    $curField = 7;
                    break;
                case 5:
                case 4:
                    $curField = 5;
                    break;
                case 3:
                case 2:
                    $curField = 3;
                    break;
                case 1:
                    $curField = 1;
                    break;
                default:
                    $curField = 10;
                    break;
            }
            if( $garantType != 'bet' )
            {
                $pref = '_bonus';
            }
            else
            {
                $pref = '';
            }
            $this->AllBet = $bet * $lines;
            $linesPercentConfigSpinJson = $this->game['lines_percent_config_spin'] ?? '';
            $linesPercentConfigBonusJson = $this->game['lines_percent_config_bonus'] ?? '';
            $linesPercentConfigSpin = is_string($linesPercentConfigSpinJson) ? json_decode($linesPercentConfigSpinJson, true) : [];
            $linesPercentConfigBonus = is_string($linesPercentConfigBonusJson) ? json_decode($linesPercentConfigBonusJson, true) : [];
            $currentPercent = is_array($this->shop) ? ($this->shop['percent'] ?? 95) : ($this->shop->percent ?? 95);
            $currentSpinWinChance = 0;
            $currentBonusWinChance = 0;
            $percentLevel = '';
            $targetKey = 'line' . $curField . $pref;
            if (is_array($linesPercentConfigSpin) && isset($linesPercentConfigSpin[$targetKey]) && is_array($linesPercentConfigSpin[$targetKey])) {
                foreach( $linesPercentConfigSpin[$targetKey] as $k => $v )
                {
                    if (!is_string($k)) continue;
                    $l = explode('_', $k);
                    if (count($l) >= 2 && is_numeric($l[0]) && is_numeric($l[1])) {
                        $l0 = (int)$l[0];
                        $l1 = (int)$l[1];
                        if( $l0 <= $currentPercent && $currentPercent <= $l1 )
                        {
                            $percentLevel = $k;
                            break;
                        }
                    }
                }
            }
            $currentSpinWinChance = is_array($linesPercentConfigSpin) && isset($linesPercentConfigSpin[$targetKey]) && is_array($linesPercentConfigSpin[$targetKey]) && isset($linesPercentConfigSpin[$targetKey][$percentLevel]) ? $linesPercentConfigSpin[$targetKey][$percentLevel] : 15;
            $currentBonusWinChance = is_array($linesPercentConfigBonus) && isset($linesPercentConfigBonus[$targetKey]) && is_array($linesPercentConfigBonus[$targetKey]) && isset($linesPercentConfigBonus[$targetKey][$percentLevel]) ? $linesPercentConfigBonus[$targetKey][$percentLevel] : 100;
            $RtpControlCount = 200;
            if( !$this->HasGameDataStatic('SpinWinLimit') )
            {
                $this->SetGameDataStatic('SpinWinLimit', 0);
            }
            if( !$this->HasGameDataStatic('RtpControlCount') )
            {
                $this->SetGameDataStatic('RtpControlCount', $RtpControlCount);
            }
            if( $this->game['stat_in'] > 0 )
            {
                $rtpRange = $this->game['stat_out'] / $this->game['stat_in'] * 100;
            }
            else
            {
                $rtpRange = 0;
            }
            if( $this->GetGameDataStatic('RtpControlCount') == 0 )
            {
                if( $currentPercent + rand(1, 2) < $rtpRange && $this->GetGameDataStatic('SpinWinLimit') <= 0 )
                {
                    $this->SetGameDataStatic('SpinWinLimit', rand(25, 50));
                }
                if( $pref == '' && $this->GetGameDataStatic('SpinWinLimit') > 0 )
                {
                    $currentBonusWinChance = 5000;
                    $currentSpinWinChance = 20;
                    $this->MaxWin = rand(1, 5);
                    if( $rtpRange < ($currentPercent - 1) )
                    {
                        $this->SetGameDataStatic('SpinWinLimit', 0);
                        $this->SetGameDataStatic('RtpControlCount', $this->GetGameDataStatic('RtpControlCount') - 1);
                    }
                }
            }
            else if( $this->GetGameDataStatic('RtpControlCount') < 0 )
            {
                if( $currentPercent + rand(1, 2) < $rtpRange && $this->GetGameDataStatic('SpinWinLimit') <= 0 )
                {
                    $this->SetGameDataStatic('SpinWinLimit', rand(25, 50));
                }
                $this->SetGameDataStatic('RtpControlCount', $this->GetGameDataStatic('RtpControlCount') - 1);
                if( $pref == '' && $this->GetGameDataStatic('SpinWinLimit') > 0 )
                {
                    $currentBonusWinChance = 5000;
                    $currentSpinWinChance = 20;
                    $this->MaxWin = rand(1, 5);
                    if( $rtpRange < ($currentPercent - 1) )
                    {
                        $this->SetGameDataStatic('SpinWinLimit', 0);
                    }
                }
                if( $this->GetGameDataStatic('RtpControlCount') < (-1 * $RtpControlCount) && $currentPercent - 1 <= $rtpRange && $rtpRange <= ($currentPercent + 2) )
                {
                    $this->SetGameDataStatic('RtpControlCount', $RtpControlCount);
                }
            }
            else
            {
                $this->SetGameDataStatic('RtpControlCount', $this->GetGameDataStatic('RtpControlCount') - 1);
            }
            $bonusWin = rand(1, $currentBonusWinChance);
            $spinWin = rand(1, $currentSpinWinChance);
            $return = [
                'none',
                0
            ];
            if( $bonusWin == 1 && $this->slotBonus )
            {
                $this->isBonusStart = true;
                $garantType = 'bonus';
                $winLimit = $this->GetBank($garantType);
                $return = [
                    'bonus',
                    $winLimit
                ];
                if( $this->game['stat_in'] < ($this->CheckBonusWin() * $bet + $this->game['stat_out']) || $winLimit < ($this->CheckBonusWin() * $bet) )
                {
                    $return = [
                        'none',
                        0
                    ];
                }
            }
            else if( $spinWin == 1 )
            {
                $winLimit = $this->GetBank($garantType);
                $return = [
                    'win',
                    $winLimit
                ];
            }
            if( $garantType == 'bet' && $this->GetBalance() <= (2 / $this->CurrentDenom) )
            {
                $randomPush = rand(1, 10);
                if( $randomPush == 1 )
                {
                    $winLimit = $this->GetBank('');
                    $return = [
                        'win',
                        $winLimit
                    ];
                }
            }
            return $return;
        }

        public function getNewSpin($game, $lines, $garantType = 'bet', $spinWin = 0, $bonusWin = 0)
        {
            $curField = 10;
            switch( $lines )
            {
                case 10:
                    $curField = 10;
                    break;
                case 9:
                case 8:
                    $curField = 9;
                    break;
                case 7:
                case 6:
                    $curField = 7;
                    break;
                case 5:
                case 4:
                    $curField = 5;
                    break;
                case 3:
                case 2:
                    $curField = 3;
                    break;
                case 1:
                    $curField = 1;
                    break;
                default:
                    $curField = 10;
                    break;
            }
            if( $garantType != 'bet' )
            {
                $pref = '_bonus';
            }
            else
            {
                $pref = '';
            }
            if( $spinWin )
            {
                $win = explode(',', $game->game_win->{'winline' . $pref . $curField});
            }
            if( $bonusWin )
            {
                $win = explode(',', $game->game_win->{'winbonus' . $pref . $curField});
            }
            $number = rand(0, count($win) - 1);
            return $win[$number];
        }

        public function GetRandomScatterPos($rp)
        {
            $rpResult = [];
            for( $i = 0; $i < count($rp); $i++ )
            {
                if( $rp[$i] == '0' )
                {
                    if( isset($rp[$i + 1]) && isset($rp[$i - 1]) )
                    {
                        array_push($rpResult, $i);
                    }
                    if( isset($rp[$i - 1]) && isset($rp[$i - 2]) )
                    {
                        array_push($rpResult, $i - 1);
                    }
                    if( isset($rp[$i + 1]) && isset($rp[$i + 2]) )
                    {
                        array_push($rpResult, $i + 1);
                    }
                }
            }
            shuffle($rpResult);
            if( !isset($rpResult[0]) )
            {
                $rpResult[0] = rand(2, count($rp) - 3);
            }
            return $rpResult[0];
        }

        public function GetGambleSettings()
        {
            $spinWin = rand(1, $this->WinGamble);
            return $spinWin;
        }

        public function GetReelStrips($winType, $slotEvent)
        {
            $game = $this->game;
            if( $slotEvent == 'freespin' )
            {
                $reel = new \App\Games\FlowersNET\GameReel();
                $fArr = $reel->reelsStripBonus;
                foreach( [
                    'reelStrip1',
                    'reelStrip2',
                    'reelStrip3',
                    'reelStrip4',
                    'reelStrip5',
                    'reelStrip6'
                ] as $reelStrip )
                {
                    $curReel = array_shift($fArr);
                    if( count($curReel) )
                    {
                        $this->$reelStrip = $curReel;
                    }
                }
            }
            if( $winType != 'bonus' )
            {
                $prs = [];
                foreach( [
                    'reelStrip1',
                    'reelStrip2',
                    'reelStrip3',
                    'reelStrip4',
                    'reelStrip5',
                    'reelStrip6'
                ] as $index => $reelStrip )
                {
                    if( is_array($this->$reelStrip) && count($this->$reelStrip) > 0 )
                    {
                        $prs[$index + 1] = mt_rand(0, count($this->$reelStrip) - 3);
                    }
                }
            }
            else
            {
                $reelsId = [];
                foreach( [
                    'reelStrip1',
                    'reelStrip2',
                    'reelStrip3',
                    'reelStrip4',
                    'reelStrip5',
                    'reelStrip6'
                ] as $index => $reelStrip )
                {
                    if( is_array($this->$reelStrip) && count($this->$reelStrip) > 0 )
                    {
                        $prs[$index + 1] = $this->GetRandomScatterPos($this->$reelStrip);
                        $reelsId[] = $index + 1;
                    }
                }
                $scattersCnt = rand(4, count($reelsId));
                shuffle($reelsId);
                for( $i = 0; $i < count($reelsId); $i++ )
                {
                    if( $i < $scattersCnt )
                    {
                        $prs[$reelsId[$i]] = $this->GetRandomScatterPos($this->{'reelStrip' . $reelsId[$i]});
                    }
                    else
                    {
                        $prs[$reelsId[$i]] = rand(0, count($this->{'reelStrip' . $reelsId[$i]}) - 3);
                    }
                }
            }
            $reel = [
                'rp' => []
            ];
            foreach( $prs as $index => $value )
            {
                $key = $this->{'reelStrip' . $index};
                $cnt = count($key);
                $key[-1] = $key[$cnt - 1];
                $key[$cnt] = $key[0];
                $reel['reel' . $index][0] = $key[$value - 1];
                $reel['reel' . $index][1] = $key[$value];
                $reel['reel' . $index][2] = $key[$value + 1];
                $reel['reel' . $index][3] = '';
                $reel['rp'][] = $value;
            }
            return $reel;
        }

    }
}
