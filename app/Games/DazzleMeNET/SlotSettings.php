<?php
namespace App\Games\DazzleMeNET
{
use Illuminate\Support\Facades\Log;

class SlotSettings extends \App\Games\BaseSlotSettings

{
    public $splitScreen = null;
    public $reelStrip1 = null;
    public $reelStrip2 = null;
    public $reelStrip3 = null;
    public $reelStrip4 = null;
    public $reelStrip5 = null;
    public $reelStrip6 = null;
    public $reelStripBonus1 = null;
    public $reelStripBonus2 = null;
    public $reelStripBonus3 = null;
    public $reelStripBonus4 = null;
    public $reelStripBonus5 = null;
    public $reelStripBonus6 = null;
    public $slotId = '';
    public $slotDBId = '';
    public $Line = null;
    public $scaleMode = null;
    public $numFloat = null;
    public $gameLine = null;
    public $Bet = null;
    public $isBonusStart = null;
    public $Balance = null;
    public $SymbolGame = null;
    public $GambleType = null;
    public $lastEvent = null;
    public $Jackpots = [];
    public $keyController = null;
    public $slotViewState = null;
    public $hideButtons = null;
    public $slotReelsConfig = null;
    public $slotFreeCount = null;
    public $slotFreeMpl = null;
    public $slotWildMpl = null;
    public $slotExitUrl = null;
    public $slotBonus = null;
    public $slotBonusType = null;
    public $slotScatterType = null;
    public $slotGamble = null;
    public $Paytable = [];
    public $slotSounds = [];
    public $jpgs = null;
    private $Bank = null;
    private $Percent = null;
    private $WinLine = null;
    public $WinGamble = null;
    private $Bonus = null;
    private $shop_id = null;
    public $currency = null;
    public $user = null;
    public $game = null;
    public $shop = null;
    public $jpgPercentZero = false;
    public $count_balance = null;
          public function __construct($sid, $playerId, $user, $game, $shop, $gameData ,  $jpgs = [],$gameDataStatic = [] )
        {
            parent::__construct($user, $game, $shop,$gameData, $jpgs,  $gameDataStatic, null);

        $this->slotId = $sid;
        $this->playerId = $playerId;
        $this->MaxWin = is_array($this->shop) ? $this->shop['max_win'] : $this->shop->max_win;
        $this->increaseRTP = 1;
        $this->scaleMode = 0;
        $this->numFloat = 0;
        $this->Paytable['SYM_0'] = [
            0,
            0,
            0,
            0,
            0
        ];
        $this->Paytable['SYM_1'] = [
            0,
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
            0
        ];
        $this->Paytable['SYM_3'] = [
            0,
            0,
            1,
            12,
            30,
            200
        ];
        $this->Paytable['SYM_4'] = [
            0,
            0,
            1,
            8,
            15,
            100
        ];
        $this->Paytable['SYM_5'] = [
            0,
            0,
            0,
            4,
            8,
            30
        ];
        $this->Paytable['SYM_6'] = [
            0,
            0,
            0,
            4,
            8,
            30
        ];
        $this->Paytable['SYM_7'] = [
            0,
            0,
            0,
            3,
            5,
            20
        ];
        $this->Paytable['SYM_8'] = [
            0,
            0,
            0,
            3,
            5,
            20
        ];
          Log::info('About to instantiate GameReel in SlotSettings constructor');
            $reel = new \App\Games\DazzleMeNET\GameReel();
            Log::info('Successfully instantiated GameReel: ' . get_class($reel));
            $reel = new GameReel();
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
        $this->CurrentDenom = $this->Denominations[0];
        $this->CurrentDenomination = $this->Denominations[0];
        $this->slotFreeCount = [
            0,
            0,
            0,
            8,
            12,
            16
        ];
        $this->slotFreeMpl = 1;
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
            '2',
            '3',
            '4',
            '5',
            '6',
            '7',
            '8'
        ];
        $this->slotCurrency = is_array($this->shop) ? ($this->shop['currency'] ?? 'USD') : $this->shop->currency;
        $this->count_balance = is_array($this->user) ? ($this->user['count_balance'] ?? 0) : ($this->user->count_balance ?? 0);
        if( $this->count_balance > 0 && $this->count_balance == 0 ) 
        {
            $this->Percent = 0;
            $this->jpgPercentZero = true;
        }
        else if( $this->count_balance == 0 ) 
        {
            $this->Percent = 100;
        }
    }

    // public function UpdateJackpots($bet)
    // {
    //     $bet = $bet * $this->CurrentDenom;
    //     $count_balance = $this->count_balance;
    //     $jsum = [];
    //     $payJack = 0;
    //     for( $i = 0; $i < count($this->jpgs); $i++ ) 
    //     {
    //         if( $count_balance == 0 || $this->jpgPercentZero ) 
    //         {
    //             $jsum[$i] = $this->jpgs[$i]->balance;
    //         }
    //         else if( $count_balance < $bet ) 
    //         {
    //             $jsum[$i] = $count_balance / 100 * $this->jpgs[$i]->percent + $this->jpgs[$i]->balance;
    //         }
    //         else
    //         {
    //             $jsum[$i] = $bet / 100 * $this->jpgs[$i]->percent + $this->jpgs[$i]->balance;
    //         }
    //         if( $this->jpgs[$i]->get_pay_sum() < $jsum[$i] && $this->jpgs[$i]->get_pay_sum() > 0 ) 
    //         {
    //             $user_id = is_array($this->user) ? $this->user['id'] : $this->user->id;
    //             if( $this->jpgs[$i]->user_id && $this->jpgs[$i]->user_id != $user_id ) 
    //             {
    //             }
    //             else
    //             {
    //                 $payJack = $this->jpgs[$i]->get_pay_sum() / $this->CurrentDenom;
    //                 $jsum[$i] = $jsum[$i] - $this->jpgs[$i]->get_pay_sum();
    //                 $this->SetBalance($this->jpgs[$i]->get_pay_sum() / $this->CurrentDenom);
    //                 $this->Jackpots['jackPay'] = $payJack;
    //             }
    //         }
    //         $this->jpgs[$i]->balance = $jsum[$i];
    //     }
    //     if( $payJack > 0 ) 
    //     {
    //         $payJack = sprintf('%01.2f', $payJack);
    //         $this->Jackpots['jackPay'] = $payJack;
    //     }
    // }
    public function SaveLogReport($spinSymbols, $bet, $lines, $win, $slotState)
    {
        // Removed stat creation and logging
    }
    public function GetSpinSettings($garantType = 'bet', $bet, $lines)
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
        $linesPercentConfigSpin = $this->game['lines_percent_config_spin'] ?? '';
        $linesPercentConfigBonus = $this->game['lines_percent_config_bonus'] ?? '';
        $linesPercentConfigSpin = is_string($linesPercentConfigSpin) ? json_decode($linesPercentConfigSpin, true) : [];
        $linesPercentConfigBonus = is_string($linesPercentConfigBonus) ? json_decode($linesPercentConfigBonus, true) : [];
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
    public function getNewSpin($game, $spinWin = 0, $bonusWin = 0, $lines, $garantType = 'bet')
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
        $reel = new GameReel();
        if( $slotEvent == 'freespin' ) 
        {
            $reel = new GameReel();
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
            $scattersCnt = rand(3, count($reelsId));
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
            $key[-2] = $key[$cnt - 2];
            $key[-3] = $key[$cnt - 3];
            $key[$cnt] = $key[0];
            $key[$cnt + 1] = $key[1];
            $key[$cnt + 2] = $key[2];
            if( $index == 1 || $index == 2 ) 
            {
                $reel['reel' . $index][0] = $key[$value - 1];
                $reel['reel' . $index][1] = $key[$value];
                $reel['reel' . $index][2] = $key[$value + 1];
                $reel['reel' . $index][3] = '';
                $reel['reel' . $index][4] = '';
                $reel['reel' . $index][5] = '';
            }
            if( $index == 3 || $index == 4 ) 
            {
                $reel['reel' . $index][0] = $key[$value - 1];
                $reel['reel' . $index][1] = $key[$value];
                $reel['reel' . $index][2] = $key[$value + 1];
                $reel['reel' . $index][3] = $key[$value + 2];
                $reel['reel' . $index][4] = '';
                $reel['reel' . $index][5] = '';
            }
            if( $index == 5 ) 
            {
                $reel['reel' . $index][0] = $key[$value - 1];
                $reel['reel' . $index][1] = $key[$value];
                $reel['reel' . $index][2] = $key[$value + 1];
                $reel['reel' . $index][3] = $key[$value + 2];
                $reel['reel' . $index][4] = $key[$value + 3];
                $reel['reel' . $index][5] = '';
            }
            $reel['rp'][] = $value;
        }
        return $reel;
    }
}
}