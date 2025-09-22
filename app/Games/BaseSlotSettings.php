<?php
namespace app\games
{
use Illuminate\Support\Facades\Log;

    abstract class BaseSlotSettings
    {
        public $playerId = null;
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

        private $Bonus = null;
        private $shop_id = null;
        public $currency = null;
        public $user = null;
        public $game = null;
        public $shop = null;
        public $jpgPercentZero = false;
        public $count_balance = null;
        public $MaxWin = null;
        public $increaseRTP = null;
        public $CurrentDenom = null;
        public $gameData = [];
        public $gameDataStatic = [];
        public $AllBet = null;
        public $WinGamble = null;
        private $betRemains = null;
        private $betRemains0 = null;
        public $toGameBanks = null;
        public $toSlotJackBanks = null;
        public $toSysJackBanks = null;
        public $betProfit = null;
        public $slotJackPercent = [];
        public $slotJackpot = [];
        public $CurrentDenomination = null;
        public $Denominations = null;
        public $slotCurrency = null;
        // Injected dependencies
        protected $bankerService;
        protected $userStatusEnum;

        public function __construct(
            $user,
            $game,
            $shop,
            $gameData,
            $jpgs = [],
            $gameDataStatic = [],
            $bankerService = null
        ) {
            $this->user = $user;
            $this->game = $game;
            $this->shop = $shop;
            $this->jpgs = $jpgs;
            $this->gameData = $gameData;
            $this->gameDataStatic = $gameDataStatic;
            $this->bankerService = $bankerService;
            $this->userStatusEnum = 'BANNED';

            // Diagnostic logging for data types
            // Log::info('BaseSlotSettings constructor received user type: ' . gettype($user));
            // Log::info('BaseSlotSettings constructor received game type: ' . gettype($game));
            // Log::info('BaseSlotSettings constructor received shop type: ' . gettype($shop));
            // if (is_array($user)) {
            //     Log::info('User is array with keys: ' . implode(', ', array_keys($user)));
            // }
            // if (is_array($game)) {
            //     Log::info('Game is array with keys: ' . implode(', ', array_keys($game)));
            // }
            // if (is_array($shop)) {
            //     Log::info('Shop is array with keys: ' . implode(', ', array_keys($shop)));
            // }

            // Handle both array and object access
            Log::info('Attempting to access shop_id');
            $this->shop_id = is_array($this->shop) ? $this->shop['id'] : $this->shop->id;
            Log::info('Attempting to access playerId');
            $this->playerId = is_array($this->user) ? $this->user['id'] : $this->user->id;
            Log::info('Attempting to access slotDBId');
            $this->slotDBId = is_array($this->game) ? $this->game['id'] : $this->game->id;
            Log::info('Attempting to access count_balance');
            $this->count_balance = is_array($this->user) ? $this->user['count_balance'] : $this->user->count_balance;
            Log::info('Attempting to access Percent');
            $this->Percent = is_array($this->shop) ? ($this->shop['percent'] ?? 0) : $this->shop->percent;
            Log::info('Attempting to access WinGamble (rezerv)');
            $this->WinGamble = is_array($this->game) ? $this->game['rezerv'] : $this->game->rezerv;
            Log::info('Attempting to access MaxWin');
            $this->MaxWin = is_array($this->shop) ? $this->shop['max_win'] : $this->shop->max_win;
            // $this->CurrentDenom = is_array($this->game) ? $this->game['denomination'] : $this->game->denomination;
              $this->Denominations = is_array($this->game) ? $this->game['denominations'] : $this->game->denominations;
            $this->CurrentDenom = $this->Denominations[0];
            $this->increaseRTP = 1;
            $this->slotCurrency = is_array($this->shop) ? $this->shop['currency'] : $this->shop->currency;
            $this->Bank = is_array($this->shop) ? ($this->shop['balance'] ?? 1000) : ($this->shop->balance ?? 1000);
            //   $this->Bank = is_array($game) ? (isset($game['get_gamebank']) ? $game['get_gamebank']() : 1000) : $game->get_gamebank();
        }

        public function is_active()
        {
            // Handle both array and object access for game properties
            $game_view = is_array($this->game) ? ($this->game['view'] ?? true) : ($this->game->view ?? true);
            $shop_blocked = is_array($this->shop) ? ($this->shop['is_blocked'] ?? false) : ($this->shop->is_blocked ?? false);
            $user_blocked = is_array($this->user) ? ($this->user['is_blocked'] ?? false) : ($this->user->is_blocked ?? false);
            $user_status = is_array($this->user) ? ($this->user['status'] ?? '') : ($this->user->status ?? '');

            if( $this->game && $this->shop && $this->user && (!$game_view || $shop_blocked || $user_blocked || $user_status == $this->userStatusEnum) )
            {
                // Handle user remember_token
                if (!is_array($this->user)) {
                    $this->user->remember_token = null;
                }
                return false;
            }
            if( !$game_view )
            {
                return false;
            }
            if( $shop_blocked )
            {
                return false;
            }
            if( $user_blocked )
            {
                return false;
            }
            if( $user_status == $this->userStatusEnum )
            {
                return false;
            }
            return true;
        }
        public function SetGameData($key, $value)
        {
            $timeLife = 86400;
            $this->gameData[$key] = [
                'timelife' => time() + $timeLife,
                'payload' => $value
            ];
        }
        public function GetGameData($key)
        {
            if( isset($this->gameData[$key]) )
            {
                return $this->gameData[$key]['payload'];
            }
            else
            {
                return 0;
            }
        }
        public function FormatFloat($num)
        {
            $str0 = explode('.', $num);
            if( isset($str0[1]) )
            {
                if( strlen($str0[1]) > 4 )
                {
                    return round($num * 100) / 100;
                }
                else if( strlen($str0[1]) > 2 )
                {
                    return floor($num * 100) / 100;
                }
                else
                {
                    return $num;
                }
            }
            else
            {
                return $num;
            }
        }
        public function SaveGameData()
        {
            if (!is_array($this->user)) {
                $this->user->session = serialize($this->gameData);
            }
        }
        public function CheckBonusWin()
        {
            $allRateCnt = 0;
            $allRate = 0;
            foreach( $this->Paytable as $vl )
            {
                foreach( $vl as $vl2 )
                {
                    if( $vl2 > 0 )
                    {
                        $allRateCnt++;
                        $allRate += $vl2;
                        break;
                    }
                }
            }
            return $allRate / $allRateCnt;
        }
        public function GetRandomPay()
        {
            $allRate = [];
            foreach( $this->Paytable as $vl )
            {
                foreach( $vl as $vl2 )
                {
                    if( $vl2 > 0 )
                    {
                        $allRate[] = $vl2;
                    }
                }
            }
            shuffle($allRate);
            // Handle game properties safely
            $game_stat_in = is_array($this->game) ? $this->game['stat_in'] : $this->game->stat_in;
            $game_stat_out = is_array($this->game) ? $this->game['stat_out'] : $this->game->stat_out;
            if( $game_stat_in < ($game_stat_out + ($allRate[0] * $this->AllBet)) )
            {
                $allRate[0] = 0;
            }
            return $allRate[0];
        }
        public function HasGameDataStatic($key)
        {
            if( isset($this->gameDataStatic[$key]) )
            {
                return true;
            }
            else
            {
                return false;
            }
        }
        public function SaveGameDataStatic()
        {
            if (!is_array($this->game)) {
                $this->game->advanced = serialize($this->gameDataStatic);
            }
        }
        public function SetGameDataStatic($key, $value)
        {
            $timeLife = 86400;
            $this->gameDataStatic[$key] = [
                'timelife' => time() + $timeLife,
                'payload' => $value
            ];
        }
        public function GetGameDataStatic($key)
        {
            if( isset($this->gameDataStatic[$key]) )
            {
                return $this->gameDataStatic[$key]['payload'];
            }
            else
            {
                return 0;
            }
        }
        public function HasGameData($key)
        {
            if( isset($this->gameData[$key]) )
            {
                return true;
            }
            else
            {
                return false;
            }
        }
        public function GetHistory()
        {
            return 'NULL';
        }
        public function UpdateJackpots($bet)
        {
            $bet = $bet * $this->CurrentDenom;
            $count_balance = $this->count_balance;
            $jsum = [];
            $payJack = 0;
            for( $i = 0; $i < count($this->jpgs); $i++ )
            {
                if( $count_balance == 0 || $this->jpgPercentZero )
                {
                    $jsum[$i] = $this->jpgs[$i]->balance;
                }
                else if( $count_balance < $bet )
                {
                    $jsum[$i] = $count_balance / 100 * $this->jpgs[$i]->percent + $this->jpgs[$i]->balance;
                }
                else
                {
                    $jsum[$i] = $bet / 100 * $this->jpgs[$i]->percent + $this->jpgs[$i]->balance;
                }
                if( $this->jpgs[$i]->get_pay_sum() < $jsum[$i] && $this->jpgs[$i]->get_pay_sum() > 0 )
                {
                    $user_id = is_array($this->user) ? $this->user['id'] : $this->user->id;
                    if( $this->jpgs[$i]->user_id && $this->jpgs[$i]->user_id != $user_id )
                    {
                    }
                    else
                    {
                        $payJack = $this->jpgs[$i]->get_pay_sum() / $this->CurrentDenom;
                        $jsum[$i] = $jsum[$i] - $this->jpgs[$i]->get_pay_sum();
                        $this->SetBalance($this->jpgs[$i]->get_pay_sum() / $this->CurrentDenom);
                        if( $this->jpgs[$i]->get_pay_sum() > 0 )
                        {
      $user_id = is_array($this->user) ? $this->user['id'] : $this->user->id;
                if( $this->jpgs[$i]->user_id && $this->jpgs[$i]->user_id != $user_id ) 
                {
                }
                else
                {
                    $payJack = $this->jpgs[$i]->get_pay_sum() / $this->CurrentDenom;
                    $jsum[$i] = $jsum[$i] - $this->jpgs[$i]->get_pay_sum();
                    $this->SetBalance($this->jpgs[$i]->get_pay_sum() / $this->CurrentDenom);
                    $this->Jackpots['jackPay'] = $payJack;
                }                        }
                    }
                }
                $this->jpgs[$i]->balance = $jsum[$i];
                if( $this->jpgs[$i]->balance < $this->jpgs[$i]->get_min('start_balance') )
                {
                    $summ = $this->jpgs[$i]->get_start_balance();
                    if( $summ > 0 )
                    {
                        $this->jpgs[$i]->add_jpg('add', $summ);
                    }
                }
            }
            if( $payJack > 0 )
            {
                $payJack = sprintf('%01.2f', $payJack);
                $this->Jackpots['jackPay'] = $payJack;
            }
        }
        public function GetBank($slotState = '')
        {
            $game = $this->game;

    if( $this->isBonusStart || $slotState == 'bonus' || 
    
    $slotState == 'freespin' || $slotState == 'respin' ) 
            {
                // $slotState = 'bonus';
                 $this->Bank = $game['bonusBank'];
            }
            else
            {
                 $this->Bank = $game['slotBank'];
            }
            // $this->Bank = $game->get_gamebank($slotState);
            Log::info(' Bank: ' . $this->Bank);
            Log::info(' CurrentDenom: ' . $this->CurrentDenom);

            return $this->Bank / $this->CurrentDenom;
        }
     
        public function GetPercent()
        {
            return $this->Percent;
        }
        public function GetCountBalanceUser()
        {
            return is_array($this->user) ? $this->user['count_balance'] : $this->user->count_balance;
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
                if (is_array($game)) {
                    $game['bonusBank'] += $bankBonusSum;
                } else {
                    $game->bonusBank += $bankBonusSum;
                }
            }
            if( $sum == 0 && $slotEvent == 'bet' && isset($this->betRemains) ) 
            {
                $sum = $this->betRemains;
            }
            if( $slotState == 'bonus' )
            {
                if (is_array($game)) {
                    $game['bonusBank'] += $sum;
                } else {
                    $game->bonusBank += $sum;
                }
            }
            else
            {
                if (is_array($game)) {
                    $game['slotBank'] += $sum;
                } else {
                    $game->slotBank += $sum;
                }
            }
            if (!is_array($game)) {
                $game->save();
            }
            return $game;
        }
        public function InternalError($errcode)
        {
            $strLog = '';
            $strLog .= "\n";
            $strLog .= ('{"responseEvent":"error","responseType":"' . $errcode . '","serverResponse":"InternalError","request":' . json_encode($_REQUEST) . ',"requestRaw":' . file_get_contents('php://input') . '}');
            $strLog .= "\n";
            $strLog .= ' ############################################### ';
            $strLog .= "\n";
            $slg = '';
            if( file_exists(storage_path('logs/') . $this->slotId . 'Internal.log') )
            {
                $slg = file_get_contents(storage_path('logs/') . $this->slotId . 'Internal.log');
            }
            file_put_contents(storage_path('logs/') . $this->slotId . 'Internal.log', $slg . $strLog);
            exit( '' );
        }
        public function InternalErrorSilent($errcode)
        {
            $strLog = '';
            $strLog .= "\n";
            $strLog .= ('{"responseEvent":"error","responseType":"' . $errcode . '","serverResponse":"InternalError","request":' . json_encode($_REQUEST) . ',"requestRaw":' . file_get_contents('php://input') . '}');
            $strLog .= "\n";
            $strLog .= ' ############################################### ';
            $strLog .= "\n";
            $slg = '';
            if( file_exists(storage_path('logs/') . $this->slotId . 'Internal.log') )
            {
                $slg = file_get_contents(storage_path('logs/') . $this->slotId . 'Internal.log');
            }
            file_put_contents(storage_path('logs/') . $this->slotId . 'Internal.log', $slg . $strLog);
        }

        public function SetBalance($sum, $slotEvent = '')
        {
          $user = $this->user;
            if( $this->GetBalance() + $sum < 0 )
            {
                $this->InternalError('Balance_   ' . $sum);
            }
            $sum = $sum * $this->CurrentDenom;
            if( $sum < 0 && $slotEvent == 'bet' )
            {
                $user = $this->user;
                $user_count_balance = is_array($user) ? $user['count_balance'] : $user->count_balance;
                $user_address = is_array($user) ? $user['address'] : $user->address;

                if( $user_count_balance == 0 )
                {
                    $remains = [];
                    $this->betRemains = 0;
                    $sm = abs($sum);
                    if( $user_address < $sm && $user_address > 0 )
                    {
                        $remains[] = $sm - $user_address;
                    }
                    for( $i = 0; $i < count($remains); $i++ )
                    {
                        if( $this->betRemains < $remains[$i] )
                        {
                            $this->betRemains = $remains[$i];
                        }
                    }
                }
                if( $user_count_balance > 0 && $user_count_balance < abs($sum) )
                {
                    $remains0 = [];
                    $sm = abs($sum);
                    $tmpSum = $sm - $user_count_balance;
                    $this->betRemains0 = $tmpSum;
                    if( $user_address > 0 )
                    {
                        $this->betRemains0 = 0;
                        if( $user_address < $tmpSum && $user_address > 0 )
                        {
                            $remains0[] = $tmpSum - $user_address;
                        }
                        for( $i = 0; $i < count($remains0); $i++ )
                        {
                            if( $this->betRemains0 < $remains0[$i] )
                            {
                                $this->betRemains0 = $remains0[$i];
                            }
                        }
                    }
                }
                $sum0 = abs($sum);
                if( $user_count_balance == 0 )
                {
                    $sm = abs($sum);
                    if( $user_address < $sm && $user_address > 0 )
                    {
                        if (!is_array($user)) {
                            $user->address = 0;
                        }
                    }
                    else if( $user_address > 0 )
                    {
                        if (!is_array($user)) {
                            $user->address -= $sm;
                        }
                    }
                }
                else if( $user_count_balance > 0 && $user_count_balance < $sum0 )
                {
                    $sm = $sum0 - $user_count_balance;
                    if( $user_address < $sm && $user_address > 0 )
                    {
                        if (!is_array($user)) {
                            $user->address = 0;
                        }
                    }
                    else if( $user_address > 0 )
                    {
                        if (!is_array($user)) {
                            $user->address -= $sm;
                        }
                    }
                }

                if (!is_array($user)) {
                    $user->count_balance += $sum;
                    $user->count_balance = $this->FormatFloat($user->count_balance);
                }
            }

            if (!is_array($user)) {
                $user->balance += $sum;
                $user->balance = $this->FormatFloat($user->balance);
                return $user;
            }
            return $this->user;
        }
        public function GetBalance()
        {
            $user = $this->user;
            $user_balance = is_array($user) ? $user['balance'] : $user->balance;
            $this->Balance = $user_balance / $this->CurrentDenom;
            return $this->Balance;
        }

    }
}