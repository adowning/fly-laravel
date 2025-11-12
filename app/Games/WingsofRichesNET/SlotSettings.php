<?php
namespace App\Games\WingsofRichesNET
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

        public function __construct($sid, $playerId, $user, $game, $shop, $gameData, $jpgs = [], $gameDataStatic = [])
        {
            parent::__construct($user, $game, $shop, $gameData, $jpgs, $gameDataStatic, null);

            $this->slotId = $sid;
            $this->playerId = $playerId;
            $this->MaxWin = is_array($this->shop) ? $this->shop['max_win'] : $this->shop->max_win;
            $this->increaseRTP = 1;
            $this->CurrentDenom = is_array($this->game) ? $this->game['denomination'] : $this->game->denomination;
            $this->scaleMode = 0;
            $this->numFloat = 0;

            $this->Paytable = [
                'SYM_0' => [0, 0, 0, 0, 0, 0],
                'SYM_1' => [0, 0, 0, 0, 0, 0],
                'SYM_2' => [0, 0, 0, 0, 0, 0],
                'SYM_3' => [0, 0, 0, 40, 150, 1500],
                'SYM_4' => [0, 0, 0, 30, 125, 1200],
                'SYM_5' => [0, 0, 0, 25, 100, 700],
                'SYM_6' => [0, 0, 0, 20, 75, 500],
                'SYM_7' => [0, 0, 0, 10, 50, 150],
                'SYM_8' => [0, 0, 0, 8, 30, 125],
                'SYM_9' => [0, 0, 0, 6, 25, 100],
                'SYM_10' => [0, 0, 0, 5, 20, 75],
                'SYM_11' => [0, 0, 0, 4, 15, 50],
                'SYM_12' => [0, 0, 0, 3, 10, 25]
            ];

            $reel = new \App\Games\WingsofRichesNET\GameReel();
            foreach (['reelStrip1', 'reelStrip2', 'reelStrip3', 'reelStrip4', 'reelStrip5', 'reelStrip6'] as $reelStrip) {
                if (count($reel->reelsStrip[$reelStrip])) {
                    $this->$reelStrip = $reel->reelsStrip[$reelStrip];
                }
            }

            $this->keyController = [
                '13' => 'uiButtonSpin,uiButtonSkip', '49' => 'uiButtonInfo', '50' => 'uiButtonCollect', '51' => 'uiButtonExit2',
                '52' => 'uiButtonLinesMinus', '53' => 'uiButtonLinesPlus', '54' => 'uiButtonBetMinus', '55' => 'uiButtonBetPlus',
                '56' => 'uiButtonGamble', '57' => 'uiButtonRed', '48' => 'uiButtonBlack', '189' => 'uiButtonAuto', '187' => 'uiButtonSpin'
            ];
            $this->slotReelsConfig = [[425, 142, 3], [669, 142, 3], [913, 142, 3], [1157, 142, 3], [1401, 142, 3]];
            $this->slotBonusType = 1;
            $this->slotScatterType = 0;
            $this->splitScreen = false;
            $this->slotBonus = true;
            $this->slotGamble = true;
            $this->slotFastStop = 1;
            $this->slotExitUrl = '/';
            $this->slotWildMpl = 1;
            $this->GambleType = 1;
            $this->slotFreeCount = [0, 0, 0, 10, 10, 10];
            $this->slotFreeCountExtra = [0, 0, 0, 10, 10, 10];
            $this->slotFreeMpl = 1;
            $this->slotViewState = is_array($game) ? ($game['slotViewState'] == '' ? 'Normal' : $game['slotViewState']) : ($game->slotViewState == '' ? 'Normal' : $game->slotViewState);
            $this->hideButtons = [];
            $this->slotJackPercent = [];
            $this->slotJackpot = [];
            for ($jp = 1; $jp <= 4; $jp++) {
                $this->slotJackpot[] = is_array($game) ? $game['jp_' . $jp] : $game->{'jp_' . $jp};
                $this->slotJackPercent[] = is_array($game) ? $game['jp_' . $jp . '_percent'] : $game->{'jp_' . $jp . '_percent'};
            }
            $this->Line = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15];
            $this->gameLine = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15];
            $this->Bet = explode(',', (is_array($game) ? $game['bet'] : $game->bet));
            $this->Balance = is_array($user) ? $user['balance'] : $user->balance;
            $this->SymbolGame = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13'];
            $this->Bank = is_array($this->game) ? ($this->game['bank'] ?? 1000) : ($this->game->bank ?? 1000);
            $this->shop_id = is_array($this->shop) ? ($this->shop['id'] ?? null) : $this->shop->id;
            $this->playerId = is_array($this->user) ? ($this->user['id'] ?? null) : $this->user->id;
            $this->slotDBId = is_array($this->game) ? ($this->game['id'] ?? null) : $this->game->id;
            $this->count_balance = is_array($this->user) ? ($this->user['count_balance'] ?? 0) : ($this->user->count_balance ?? 0);
            $this->Percent = is_array($this->shop) ? ($this->shop['percent'] ?? 0) : $this->shop->percent;
            $this->WinGamble = is_array($this->game) ? ($this->game['rezerv'] ?? 0) : $this->game->rezerv;
            $this->Denominations = is_array($this->game) ? ($this->game['denominations'] ?? [0.01]) : $this->game->denominations;
            $this->CurrentDenom = $this->Denominations[0] ?? 0.01;
            $this->slotCurrency = is_array($this->shop) ? ($this->shop['currency'] ?? 'USD') : $this->shop->currency;
        }

        public function SaveLogReport($spinSymbols, $bet, $lines, $win, $slotState)
        {
            $reportName = $this->slotId . ' ' . $slotState;
            if ($slotState == 'freespin') {
                $reportName = $this->slotId . ' FG';
            } else if ($slotState == 'bet') {
                $reportName = $this->slotId . '';
            } else if ($slotState == 'slotGamble') {
                $reportName = $this->slotId . ' DG';
            }
            if (!isset($this->betProfit)) {
                $this->betProfit = 0;
                $this->toGameBanks = 0;
                $this->toSlotJackBanks = 0;
                $this->toSysJackBanks = 0;
            }
            if (!isset($this->toGameBanks)) {
                $this->toGameBanks = 0;
            }
        }

        public function GetSpinSettings($bet, $lines, $garantType = 'bet')
        {
            $curField = 10;
            switch ($lines) {
                case 10: $curField = 10; break;
                case 9: case 8: $curField = 9; break;
                case 7: case 6: $curField = 7; break;
                case 5: case 4: $curField = 5; break;
                case 3: case 2: $curField = 3; break;
                case 1: $curField = 1; break;
                default: $curField = 10; break;
            }
            if ($garantType != 'bet') {
                $pref = '_bonus';
            } else {
                $pref = '';
            }
            $this->AllBet = (float)$bet * (float)$lines;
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
                foreach ($linesPercentConfigSpin[$targetKey] as $k => $v) {
                    if (!is_string($k)) continue;
                    $l = explode('_', $k);
                    if (count($l) >= 2 && is_numeric($l[0]) && is_numeric($l[1])) {
                        $l0 = (int)$l[0];
                        $l1 = (int)$l[1];
                        if ($l0 <= $currentPercent && $currentPercent <= $l1) {
                            $percentLevel = $k;
                            break;
                        }
                    }
                }
            }
            $currentSpinWinChance = is_array($linesPercentConfigSpin) && isset($linesPercentConfigSpin[$targetKey]) && is_array($linesPercentConfigSpin[$targetKey]) && isset($linesPercentConfigSpin[$targetKey][$percentLevel]) ? $linesPercentConfigSpin[$targetKey][$percentLevel] : 15;
            $currentBonusWinChance = is_array($linesPercentConfigBonus) && isset($linesPercentConfigBonus[$targetKey]) && is_array($linesPercentConfigBonus[$targetKey]) && isset($linesPercentConfigBonus[$targetKey][$percentLevel]) ? $linesPercentConfigBonus[$targetKey][$percentLevel] : 100;
            $RtpControlCount = 200;
            if (!$this->HasGameDataStatic('SpinWinLimit')) {
                $this->SetGameDataStatic('SpinWinLimit', 0);
            }
            if (!$this->HasGameDataStatic('RtpControlCount')) {
                $this->SetGameDataStatic('RtpControlCount', $RtpControlCount);
            }
            if ($this->game['stat_in'] > 0) {
                $rtpRange = $this->game['stat_out'] / $this->game['stat_in'] * 100;
            } else {
                $rtpRange = 0;
            }
            if ($this->GetGameDataStatic('RtpControlCount') == 0) {
                if ($currentPercent + rand(1, 2) < $rtpRange && $this->GetGameDataStatic('SpinWinLimit') <= 0) {
                    $this->SetGameDataStatic('SpinWinLimit', rand(25, 50));
                }
                if ($pref == '' && $this->GetGameDataStatic('SpinWinLimit') > 0) {
                    $currentBonusWinChance = 5000;
                    $currentSpinWinChance = 20;
                    $this->MaxWin = rand(1, 5);
                    if ($rtpRange < ($currentPercent - 1)) {
                        $this->SetGameDataStatic('SpinWinLimit', 0);
                        $this->SetGameDataStatic('RtpControlCount', $this->GetGameDataStatic('RtpControlCount') - 1);
                    }
                }
            } else if ($this->GetGameDataStatic('RtpControlCount') < 0) {
                if ($currentPercent + rand(1, 2) < $rtpRange && $this->GetGameDataStatic('SpinWinLimit') <= 0) {
                    $this->SetGameDataStatic('SpinWinLimit', rand(25, 50));
                }
                $this->SetGameDataStatic('RtpControlCount', $this->GetGameDataStatic('RtpControlCount') - 1);
                if ($pref == '' && $this->GetGameDataStatic('SpinWinLimit') > 0) {
                    $currentBonusWinChance = 5000;
                    $currentSpinWinChance = 20;
                    $this->MaxWin = rand(1, 5);
                    if ($rtpRange < ($currentPercent - 1)) {
                        $this->SetGameDataStatic('SpinWinLimit', 0);
                    }
                }
                if ($this->GetGameDataStatic('RtpControlCount') < (-1 * $RtpControlCount) && $currentPercent - 1 <= $rtpRange && $rtpRange <= ($currentPercent + 2)) {
                    $this->SetGameDataStatic('RtpControlCount', $RtpControlCount);
                }
            } else {
                $this->SetGameDataStatic('RtpControlCount', $this->GetGameDataStatic('RtpControlCount') - 1);
            }
            $bonusWin = rand(1, $currentBonusWinChance);
            $spinWin = rand(1, $currentSpinWinChance);
            $return = ['none', 0];
            if ($bonusWin == 1 && $this->slotBonus) {
                $this->isBonusStart = true;
                $garantType = 'bonus';
                $winLimit = $this->GetBank($garantType);
                $return = ['bonus', $winLimit];
                if ($this->game['stat_in'] < ($this->CheckBonusWin() * $bet + $this->game['stat_out']) || $winLimit < ($this->CheckBonusWin() * $bet)) {
                    $return = ['none', 0];
                }
            } else if ($spinWin == 1) {
                $winLimit = $this->GetBank($garantType);
                $return = ['win', $winLimit];
            }
            if ($garantType == 'bet' && $this->GetBalance() <= (2 / $this->CurrentDenom)) {
                $randomPush = rand(1, 10);
                if ($randomPush == 1) {
                    $winLimit = $this->GetBank('');
                    $return = ['win', $winLimit];
                }
            }
            return $return;
        }

        public function getNewSpin($game, $lines, $garantType = 'bet', $spinWin = 0, $bonusWin = 0)
        {
            $curField = 10;
            switch ($lines) {
                case 10: $curField = 10; break;
                case 9: case 8: $curField = 9; break;
                case 7: case 6: $curField = 7; break;
                case 5: case 4: $curField = 5; break;
                case 3: case 2: $curField = 3; break;
                case 1: $curField = 1; break;
                default: $curField = 10; break;
            }
            if ($garantType != 'bet') {
                $pref = '_bonus';
            } else {
                $pref = '';
            }
            if ($spinWin) {
                $win = explode(',', $game->game_win->{'winline' . $pref . $curField});
            }
            if ($bonusWin) {
                $win = explode(',', $game->game_win->{'winbonus' . $pref . $curField});
            }
            $number = rand(0, count($win) - 1);
            return $win[$number];
        }

        public function GetRandomScatterPos($rp)
        {
            $rpResult = [];
            for ($i = 0; $i < count($rp); $i++) {
                if ($rp[$i] == '0') {
                    if (isset($rp[$i + 1]) && isset($rp[$i - 1])) {
                        array_push($rpResult, $i);
                    }
                    if (isset($rp[$i - 1]) && isset($rp[$i - 2])) {
                        array_push($rpResult, $i - 1);
                    }
                    if (isset($rp[$i + 1]) && isset($rp[$i + 2])) {
                        array_push($rpResult, $i + 1);
                    }
                }
            }
            shuffle($rpResult);
            if (!isset($rpResult[0])) {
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
            $reel = new \App\Games\WingsofRichesNET\GameReel();
            if ($slotEvent == 'freespin') {
                $fArr = $reel->reelsStripBonus;
                foreach (['reelStrip1', 'reelStrip2', 'reelStrip3', 'reelStrip4', 'reelStrip5', 'reelStrip6'] as $reelStrip) {
                    $curReel = array_shift($fArr);
                    if (count($curReel)) {
                        $this->$reelStrip = $curReel;
                    }
                }
            }
            if ($winType != 'bonus') {
                $prs = [];
                foreach (['reelStrip1', 'reelStrip2', 'reelStrip3', 'reelStrip4', 'reelStrip5', 'reelStrip6'] as $index => $reelStrip) {
                    if (is_array($this->$reelStrip) && count($this->$reelStrip) > 0) {
                        $prs[$index + 1] = mt_rand(0, count($this->$reelStrip) - 3);
                    }
                }
            } else {
                $reelsId = [];
                foreach (['reelStrip1', 'reelStrip2', 'reelStrip3', 'reelStrip4', 'reelStrip5', 'reelStrip6'] as $index => $reelStrip) {
                    if (is_array($this->$reelStrip) && count($this->$reelStrip) > 0) {
                        $prs[$index + 1] = $this->GetRandomScatterPos($this->$reelStrip);
                        $reelsId[] = $index + 1;
                    }
                }
                $scattersCnt = rand(3, count($reelsId));
                shuffle($reelsId);
                for ($i = 0; $i < count($reelsId); $i++) {
                    if ($i < $scattersCnt) {
                        $prs[$reelsId[$i]] = $this->GetRandomScatterPos($this->{'reelStrip' . $reelsId[$i]});
                    } else {
                        $prs[$reelsId[$i]] = rand(0, count($this->{'reelStrip' . $reelsId[$i]}) - 3);
                    }
                }
            }
            $reel = ['rp' => []];
            foreach ($prs as $index => $value) {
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
