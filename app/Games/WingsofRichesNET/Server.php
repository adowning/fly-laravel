<?php
namespace App\Games\WingsofRichesNET
{
    use Illuminate\Support\Facades\Log;

    class Server
    {
        public function handle($action, $userId, $user, $game, $shop, $postData, $gameStateData = [])
        {
            try {
                $sid = $shop['id'];
                $playerId = $userId;

                if (!$user || !$game || !$shop) {
                    $response = '{"responseEvent":"error","responseType":"","serverResponse":"Missing required user, game, or shop data"}';
                    exit($response);
                }
                if (empty($sid) || empty($playerId)) {
                    $response = '{"responseEvent":"error","responseType":"","serverResponse":"Missing required sid or playerId"}';
                    exit($response);
                }

                $slotSettings = new SlotSettings($sid, $playerId, $user, $game, $shop, $gameStateData);
                if (!$slotSettings->is_active()) {
                    $response = '{"responseEvent":"error","responseType":"","serverResponse":"Game is disabled"}';
                    exit($response);
                }
                $balanceInCents = round($slotSettings->GetBalance() * $slotSettings->CurrentDenom * 100);
                $result_tmp = [];
                $aid = '';
                $postData['slotEvent'] = 'bet';
                if ($postData['action'] == 'freespin') {
                    $postData['slotEvent'] = 'freespin';
                    $postData['action'] = 'spin';
                }
                if ($postData['action'] == 'init' || $postData['action'] == 'reloadbalance') {
                    $postData['action'] = 'init';
                    $postData['slotEvent'] = 'init';
                }
                if ($postData['action'] == 'paytable') {
                    $postData['slotEvent'] = 'paytable';
                }
                if ($postData['action'] == 'initfreespin') {
                    $postData['slotEvent'] = 'initfreespin';
                }
                if (isset($postData['bet.denomination']) && $postData['bet.denomination'] >= 1) {
                    $postData['bet.denomination'] = $postData['bet.denomination'] / 100;
                    $slotSettings->CurrentDenom = $postData['bet.denomination'];
                    $slotSettings->CurrentDenomination = $postData['bet.denomination'];
                    $slotSettings->SetGameData($slotSettings->slotId . 'GameDenom', $postData['bet.denomination']);
                } else if ($slotSettings->HasGameData($slotSettings->slotId . 'GameDenom')) {
                    $postData['bet.denomination'] = $slotSettings->GetGameData($slotSettings->slotId . 'GameDenom');
                    $slotSettings->CurrentDenom = $postData['bet.denomination'];
                    $slotSettings->CurrentDenomination = $postData['bet.denomination'];
                }
                $balanceInCents = round($slotSettings->GetBalance() * $slotSettings->CurrentDenom * 100);
                if ($postData['slotEvent'] == 'bet') {
                    $lines = 20;
                    $betline = $postData['bet.betlevel'];
                    if ($lines <= 0 || $betline <= 0.0001) {
                        $response = '{"responseEvent":"error","responseType":"' . $postData['slotEvent'] . '","serverResponse":"invalid bet state"}';
                        exit($response);
                    }
                    if ($slotSettings->GetBalance() < ($lines * $betline)) {
                        $response = '{"responseEvent":"error","responseType":"' . $postData['slotEvent'] . '","serverResponse":"invalid balance"}';
                        exit($response);
                    }
                }
                if ($slotSettings->GetGameData($slotSettings->slotId . 'FreeGames') < $slotSettings->GetGameData($slotSettings->slotId . 'CurrentFreeGame') && $postData['slotEvent'] == 'freespin') {
                    $response = '{"responseEvent":"error","responseType":"' . $postData['slotEvent'] . '","serverResponse":"invalid bonus state"}';
                    exit($response);
                }
                $aid = (string) $postData['action'];
                switch ($aid) {
                    case 'init':
                        $gameBets = $slotSettings->Bet;
                        $lastEvent = $slotSettings->GetHistory();
                        $slotSettings->SetGameData($slotSettings->slotId . 'BonusWin', 0);
                        $slotSettings->SetGameData($slotSettings->slotId . 'FreeGames', 0);
                        $slotSettings->SetGameData($slotSettings->slotId . 'CurrentFreeGame', 0);
                        $slotSettings->SetGameData($slotSettings->slotId . 'TotalWin', 0);
                        $slotSettings->SetGameData($slotSettings->slotId . 'FreeBalance', 0);
                        $freeState = '';
                        if ($lastEvent != 'NULL') {
                            $slotSettings->SetGameData($slotSettings->slotId . 'BonusWin', $lastEvent->serverResponse->bonusWin);
                            $slotSettings->SetGameData($slotSettings->slotId . 'FreeGames', $lastEvent->serverResponse->totalFreeGames);
                            $slotSettings->SetGameData($slotSettings->slotId . 'CurrentFreeGame', $lastEvent->serverResponse->currentFreeGames);
                            $slotSettings->SetGameData($slotSettings->slotId . 'TotalWin', $lastEvent->serverResponse->bonusWin);
                            $slotSettings->SetGameData($slotSettings->slotId . 'FreeBalance', $lastEvent->serverResponse->Balance);
                            $slotSettings->SetGameData($slotSettings->slotId . 'Mpl', $lastEvent->serverResponse->Mpl);
                            $freeState = $lastEvent->serverResponse->freeState;
                            $reels = $lastEvent->serverResponse->reelsSymbols;
                            $curReels = '&rs.i0.r.i0.syms=SYM' . $reels->reel1[0] . '%2CSYM' . $reels->reel1[1] . '%2CSYM' . $reels->reel1[2] . '';
                            $curReels .= ('&rs.i0.r.i1.syms=SYM' . $reels->reel2[0] . '%2CSYM' . $reels->reel2[1] . '%2CSYM' . $reels->reel2[2] . '');
                            $curReels .= ('&rs.i0.r.i2.syms=SYM' . $reels->reel3[0] . '%2CSYM' . $reels->reel3[1] . '%2CSYM' . $reels->reel3[2] . '');
                            $curReels .= ('&rs.i0.r.i3.syms=SYM' . $reels->reel4[0] . '%2CSYM' . $reels->reel4[1] . '%2CSYM' . $reels->reel4[2] . '');
                            $curReels .= ('&rs.i0.r.i4.syms=SYM' . $reels->reel5[0] . '%2CSYM' . $reels->reel5[1] . '%2CSYM' . $reels->reel5[2] . '');
                            $curReels .= ('&rs.i1.r.i0.syms=SYM' . $reels->reel1[0] . '%2CSYM' . $reels->reel1[1] . '%2CSYM' . $reels->reel1[2] . '');
                            $curReels .= ('&rs.i1.r.i1.syms=SYM' . $reels->reel2[0] . '%2CSYM' . $reels->reel2[1] . '%2CSYM' . $reels->reel2[2] . '');
                            $curReels .= ('&rs.i1.r.i2.syms=SYM' . $reels->reel3[0] . '%2CSYM' . $reels->reel3[1] . '%2CSYM' . $reels->reel3[2] . '');
                            $curReels .= ('&rs.i1.r.i3.syms=SYM' . $reels->reel4[0] . '%2CSYM' . $reels->reel4[1] . '%2CSYM' . $reels->reel4[2] . '');
                            $curReels .= ('&rs.i1.r.i4.syms=SYM' . $reels->reel5[0] . '%2CSYM' . $reels->reel5[1] . '%2CSYM' . $reels->reel5[2] . '');
                            $curReels .= ('&rs.i0.r.i0.pos=' . $reels->rp[0]);
                            $curReels .= ('&rs.i0.r.i1.pos=' . $reels->rp[0]);
                            $curReels .= ('&rs.i0.r.i2.pos=' . $reels->rp[0]);
                            $curReels .= ('&rs.i0.r.i3.pos=' . $reels->rp[0]);
                            $curReels .= ('&rs.i0.r.i4.pos=' . $reels->rp[0]);
                            $curReels .= ('&rs.i1.r.i0.pos=' . $reels->rp[0]);
                            $curReels .= ('&rs.i1.r.i1.pos=' . $reels->rp[0]);
                            $curReels .= ('&rs.i1.r.i2.pos=' . $reels->rp[0]);
                            $curReels .= ('&rs.i1.r.i3.pos=' . $reels->rp[0]);
                            $curReels .= ('&rs.i1.r.i4.pos=' . $reels->rp[0]);
                        } else {
                            $curReels = '&rs.i0.r.i0.syms=SYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '';
                            $curReels .= ('&rs.i0.r.i1.syms=SYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '');
                            $curReels .= ('&rs.i0.r.i2.syms=SYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '');
                            $curReels .= ('&rs.i0.r.i3.syms=SYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '');
                            $curReels .= ('&rs.i0.r.i4.syms=SYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '%2CSYM' . rand(1, 7) . '');
                            $curReels .= ('&rs.i0.r.i0.pos=' . rand(1, 10));
                            $curReels .= ('&rs.i0.r.i1.pos=' . rand(1, 10));
                            $curReels .= ('&rs.i0.r.i2.pos=' . rand(1, 10));
                            $curReels .= ('&rs.i0.r.i3.pos=' . rand(1, 10));
                            $curReels .= ('&rs.i0.r.i4.pos=' . rand(1, 10));
                            $curReels .= ('&rs.i1.r.i0.pos=' . rand(1, 10));
                            $curReels .= ('&rs.i1.r.i1.pos=' . rand(1, 10));
                            $curReels .= ('&rs.i1.r.i2.pos=' . rand(1, 10));
                            $curReels .= ('&rs.i1.r.i3.pos=' . rand(1, 10));
                            $curReels .= ('&rs.i1.r.i4.pos=' . rand(1, 10));
                        }
                        for ($d = 0; $d < count($slotSettings->Denominations); $d++) {
                            $slotSettings->Denominations[$d] = $slotSettings->Denominations[$d] * 100;
                        }
                        if ($slotSettings->GetGameData($slotSettings->slotId . 'CurrentFreeGame') < $slotSettings->GetGameData($slotSettings->slotId . 'FreeGames') && $slotSettings->GetGameData($slotSettings->slotId . 'FreeGames') > 0) {
                        }
                        $result_tmp[] = '';
                        break;
                    case 'paytable':
                        $result_tmp[] = '';
                        break;
                    case 'initfreespin':
                        $result_tmp[] = '';
                        break;
                    case 'spin':
                        $linesId = [[2, 2, 2, 2, 2], [1, 1, 1, 1, 1], [3, 3, 3, 3, 3], [1, 2, 3, 2, 1], [3, 2, 1, 2, 3], [1, 1, 2, 1, 1], [3, 3, 2, 3, 3], [2, 3, 3, 3, 2], [2, 1, 1, 1, 2], [2, 1, 2, 1, 2], [2, 3, 2, 3, 2], [1, 2, 1, 2, 1], [3, 2, 3, 2, 3], [2, 2, 1, 2, 2], [2, 2, 3, 2, 2], [1, 2, 2, 2, 1], [3, 2, 2, 2, 3], [1, 3, 1, 3, 1], [3, 1, 3, 1, 3], [1, 3, 3, 3, 1]];
                        $lines = 20;
                        $slotSettings->CurrentDenom = $postData['bet.denomination'];
                        $slotSettings->CurrentDenomination = $postData['bet.denomination'];
                        if ($postData['slotEvent'] != 'freespin') {
                            $betline = $postData['bet.betlevel'];
                            $allbet = $betline * $lines;
                            $slotSettings->UpdateJackpots($allbet);
                            if (!isset($postData['slotEvent'])) {
                                $postData['slotEvent'] = 'bet';
                            }
                            $slotSettings->SetBalance(-1 * $allbet, $postData['slotEvent']);
                            $bankSum = $allbet / 100 * $slotSettings->GetPercent();
                            $slotSettings->SetBank($bankSum, (isset($postData['slotEvent']) ? $postData['slotEvent'] : ''), $postData['slotEvent']);
                            $slotSettings->UpdateJackpots($allbet);
                            $slotSettings->SetGameData($slotSettings->slotId . 'Mpl', 1);
                            $slotSettings->SetGameData($slotSettings->slotId . 'BonusWin', 0);
                            $slotSettings->SetGameData($slotSettings->slotId . 'FreeGames', 0);
                            $slotSettings->SetGameData($slotSettings->slotId . 'CurrentFreeGame', 0);
                            $slotSettings->SetGameData($slotSettings->slotId . 'TotalWin', 0);
                            $slotSettings->SetGameData($slotSettings->slotId . 'Bet', $betline);
                            $slotSettings->SetGameData($slotSettings->slotId . 'Denom', $postData['bet.denomination']);
                            $slotSettings->SetGameData($slotSettings->slotId . 'FreeBalance', sprintf('%01.2f', $slotSettings->GetBalance()) * 100);
                            $bonusMpl = 1;
                        } else {
                            $postData['bet.denomination'] = $slotSettings->GetGameData($slotSettings->slotId . 'Denom');
                            $slotSettings->CurrentDenom = $postData['bet.denomination'];
                            $slotSettings->CurrentDenomination = $postData['bet.denomination'];
                            $betline = $slotSettings->GetGameData($slotSettings->slotId . 'Bet');
                            $allbet = $betline * $lines;
                            $slotSettings->SetGameData($slotSettings->slotId . 'CurrentFreeGame', $slotSettings->GetGameData($slotSettings->slotId . 'CurrentFreeGame') + 1);
                            $bonusMpl = $slotSettings->GetGameData($slotSettings->slotId . 'Mpl');
                        }
                        $winTypeTmp = $slotSettings->GetSpinSettings($postData['slotEvent'], $allbet, $lines);
                        $winType = $winTypeTmp[0];
                        $spinWinLimit = $winTypeTmp[1];
                        $balanceInCents = round($slotSettings->GetBalance() * $slotSettings->CurrentDenom * 100);
                        if ($winType == 'bonus' && $postData['slotEvent'] == 'freespin') {
                            $winType = 'win';
                        }
                        $jackRandom = rand(1, 500);
                        $mainSymAnim = '';
                        for ($i = 0; $i <= 2000; $i++) {
                            $totalWin = 0;
                            $lineWins = [];
                            $cWins = array_fill(0, 80, 0);
                            $wild = ['1'];
                            $scatter = '0';
                            $reels = $slotSettings->GetReelStrips($winType, $postData['slotEvent']);
                            $isMplInc = false;
                            if (rand(1, 5) == 1 && $postData['slotEvent'] == 'freespin') {
                                $reels['reel5'][rand(0, 2)] = 2;
                                $isMplInc = true;
                            }
                            $tmpReels = $reels;
                            $isSpread = false;
                            $startSpeadngSym = [];
                            for ($r = 1; $r <= 5; $r++) {
                                if ($reels['reel' . $r][0] == 1 || $reels['reel' . $r][1] == 1 || $reels['reel' . $r][2] == 1) {
                                    if ($reels['reel' . $r][0] == 1) {
                                        $startSpeadngSym = [$r, 0];
                                        $spreadingWildsArr = [[$r, 1], [$r + 1, 0], [$r - 1, 0], [$r + 1, 1], [$r - 1, 1]];
                                    }
                                    if ($reels['reel' . $r][1] == 1) {
                                        $startSpeadngSym = [$r, 1];
                                        $spreadingWildsArr = [[$r, 0], [$r, 2], [$r + 1, 0], [$r - 1, 0], [$r + 1, 2], [$r - 1, 2]];
                                    }
                                    if ($reels['reel' . $r][2] == 1) {
                                        $startSpeadngSym = [$r, 2];
                                        $spreadingWildsArr = [[$r, 1], [$r + 1, 2], [$r - 1, 2], [$r + 1, 1], [$r - 1, 1]];
                                    }
                                    $isSpread = true;
                                    $spreadCnt = rand(2, 2);
                                    shuffle($spreadingWildsArr);
                                    $cntW = 0;
                                    foreach ($spreadingWildsArr as $spSym) {
                                        if ($startSpeadngSym[0] == $spSym[0] && $startSpeadngSym[1] == $spSym[0]) {
                                            continue;
                                        }
                                        $cntW++;
                                        $reels['reel' . $spSym[0]][$spSym[1]] = 1;
                                        if ($spreadCnt <= $cntW) {
                                            break;
                                        }
                                    }
                                    break;
                                }
                            }
                            $spreadingWilds = [];
                            if ($isSpread) {
                                for ($r = 1; $r <= 5; $r++) {
                                    $pc = 0;
                                    for ($p = 0; $p <= 2; $p++) {
                                        if ($startSpeadngSym[0] == $r && $startSpeadngSym[1] == $p) {
                                        } else if ($reels['reel' . $r][$p] == 1) {
                                            $spreadingWilds[] = '&rs.i0.r.i' . ($r - 1) . '.overlay.i' . $pc . '.type=spreading_wild_%28' . ($startSpeadngSym[0] - 1) . '%2C' . $startSpeadngSym[1] . '%29&rs.i0.r.i' . ($r - 1) . '.overlay.i' . $pc . '.row=' . $p . '&rs.i0.r.i' . ($r - 1) . '.overlay.i' . $pc . '.with=SYM1&rs.i0.r.i' . ($r - 1) . '.overlay.i' . $pc . '.pos=49';
                                            $pc++;
                                        }
                                    }
                                }
                            }
                            $winLineCount = 0;
                            for ($k = 0; $k < $lines; $k++) {
                                $tmpStringWin = '';
                                for ($j = 0; $j < count($slotSettings->SymbolGame); $j++) {
                                    $csym = (string) $slotSettings->SymbolGame[$j];
                                    if ($csym == $scatter || !isset($slotSettings->Paytable['SYM_' . $csym])) {
                                    } else {
                                        $s = [];
                                        $s[0] = $reels['reel1'][$linesId[$k][0] - 1];
                                        $s[1] = $reels['reel2'][$linesId[$k][1] - 1];
                                        $s[2] = $reels['reel3'][$linesId[$k][2] - 1];
                                        $s[3] = $reels['reel4'][$linesId[$k][3] - 1];
                                        $s[4] = $reels['reel5'][$linesId[$k][4] - 1];
                                        if (($s[0] == $csym || in_array($s[0], $wild)) && ($s[1] == $csym || in_array($s[1], $wild)) && ($s[2] == $csym || in_array($s[2], $wild))) {
                                            $mpl = 1;
                                            if (in_array($s[0], $wild) && in_array($s[1], $wild) && in_array($s[2], $wild)) {
                                                $mpl = 1;
                                            } else if (in_array($s[0], $wild) || in_array($s[1], $wild) || in_array($s[2], $wild)) {
                                                $mpl = $slotSettings->slotWildMpl;
                                            }
                                            $tmpWin = $slotSettings->Paytable['SYM_' . $csym][3] * $betline * $mpl * $bonusMpl;
                                            if ($cWins[$k] < $tmpWin) {
                                                $cWins[$k] = $tmpWin;
                                                $tmpStringWin = '&ws.i' . $winLineCount . '.reelset=basic&ws.i' . $winLineCount . '.types.i0.coins=' . $tmpWin . '&ws.i' . $winLineCount . '.pos.i0=0%2C' . ($linesId[$k][0] - 1) . '&ws.i' . $winLineCount . '.pos.i1=1%2C' . ($linesId[$k][1] - 1) . '&ws.i' . $winLineCount . '.pos.i2=2%2C' . ($linesId[$k][2] - 1) . '&ws.i' . $winLineCount . '.types.i0.wintype=coins&ws.i' . $winLineCount . '.betline=' . $k . '&ws.i' . $winLineCount . '.sym=SYM' . $csym . '&ws.i' . $winLineCount . '.direction=left_to_right&ws.i' . $winLineCount . '.types.i0.cents=' . ($tmpWin * $slotSettings->CurrentDenomination * 100) . '';
                                                $mainSymAnim = $csym;
                                            }
                                        }
                                        if (($s[0] == $csym || in_array($s[0], $wild)) && ($s[1] == $csym || in_array($s[1], $wild)) && ($s[2] == $csym || in_array($s[2], $wild)) && ($s[3] == $csym || in_array($s[3], $wild))) {
                                            $mpl = 1;
                                            if (in_array($s[0], $wild) && in_array($s[1], $wild) && in_array($s[2], $wild) && in_array($s[3], $wild)) {
                                                $mpl = 1;
                                            } else if (in_array($s[0], $wild) || in_array($s[1], $wild) || in_array($s[2], $wild) || in_array($s[3], $wild)) {
                                                $mpl = $slotSettings->slotWildMpl;
                                            }
                                            $tmpWin = $slotSettings->Paytable['SYM_' . $csym][4] * $betline * $mpl * $bonusMpl;
                                            if ($cWins[$k] < $tmpWin) {
                                                $cWins[$k] = $tmpWin;
                                                $tmpStringWin = '&ws.i' . $winLineCount . '.reelset=basic&ws.i' . $winLineCount . '.types.i0.coins=' . $tmpWin . '&ws.i' . $winLineCount . '.pos.i0=0%2C' . ($linesId[$k][0] - 1) . '&ws.i' . $winLineCount . '.pos.i1=1%2C' . ($linesId[$k][1] - 1) . '&ws.i' . $winLineCount . '.pos.i2=2%2C' . ($linesId[$k][2] - 1) . '&ws.i' . $winLineCount . '.pos.i3=3%2C' . ($linesId[$k][3] - 1) . '&ws.i' . $winLineCount . '.types.i0.wintype=coins&ws.i' . $winLineCount . '.betline=' . $k . '&ws.i' . $winLineCount . '.sym=SYM' . $csym . '&ws.i' . $winLineCount . '.direction=left_to_right&ws.i' . $winLineCount . '.types.i0.cents=' . ($tmpWin * $slotSettings->CurrentDenomination * 100) . '';
                                                $mainSymAnim = $csym;
                                            }
                                        }
                                        if (($s[0] == $csym || in_array($s[0], $wild)) && ($s[1] == $csym || in_array($s[1], $wild)) && ($s[2] == $csym || in_array($s[2], $wild)) && ($s[3] == $csym || in_array($s[3], $wild)) && ($s[4] == $csym || in_array($s[4], $wild))) {
                                            $mpl = 1;
                                            if (in_array($s[0], $wild) && in_array($s[1], $wild) && in_array($s[2], $wild) && in_array($s[3], $wild) && in_array($s[4], $wild)) {
                                                $mpl = 1;
                                            } else if (in_array($s[0], $wild) || in_array($s[1], $wild) || in_array($s[2], $wild) || in_array($s[3], $wild) || in_array($s[4], $wild)) {
                                                $mpl = $slotSettings->slotWildMpl;
                                            }
                                            $tmpWin = $slotSettings->Paytable['SYM_' . $csym][5] * $betline * $mpl * $bonusMpl;
                                            if ($cWins[$k] < $tmpWin) {
                                                $cWins[$k] = $tmpWin;
                                                $tmpStringWin = '&ws.i' . $winLineCount . '.reelset=basic&ws.i' . $winLineCount . '.types.i0.coins=' . $tmpWin . '&ws.i' . $winLineCount . '.pos.i0=0%2C' . ($linesId[$k][0] - 1) . '&ws.i' . $winLineCount . '.pos.i1=1%2C' . ($linesId[$k][1] - 1) . '&ws.i' . $winLineCount . '.pos.i2=2%2C' . ($linesId[$k][2] - 1) . '&ws.i' . $winLineCount . '.pos.i3=3%2C' . ($linesId[$k][3] - 1) . '&ws.i' . $winLineCount . '.pos.i4=4%2C' . ($linesId[$k][4] - 1) . '&ws.i' . $winLineCount . '.types.i0.wintype=coins&ws.i' . $winLineCount . '.betline=' . $k . '&ws.i' . $winLineCount . '.sym=SYM' . $csym . '&ws.i' . $winLineCount . '.direction=left_to_right&ws.i' . $winLineCount . '.types.i0.cents=' . ($tmpWin * $slotSettings->CurrentDenomination * 100) . '';
                                                $mainSymAnim = $csym;
                                            }
                                        }
                                    }
                                }
                                if ($cWins[$k] > 0 && $tmpStringWin != '') {
                                    array_push($lineWins, $tmpStringWin);
                                    $totalWin += $cWins[$k];
                                    $winLineCount++;
                                }
                            }
                            $scattersWin = 0;
                            $scattersStr = '';
                            $scattersCount = 0;
                            $scPos = [];
                            for ($r = 1; $r <= 5; $r++) {
                                for ($p = 0; $p <= 2; $p++) {
                                    if ($reels['reel' . $r][$p] == $scatter) {
                                        $scattersCount++;
                                        $scPos[] = '&ws.i0.pos.i' . ($r - 1) . '=' . ($r - 1) . '%2C' . $p . '';
                                    }
                                }
                            }
                            if ($scattersCount >= 3) {
                                $scattersStr = '&ws.i0.types.i0.freespins=' . $slotSettings->slotFreeCount[$scattersCount] . '&ws.i0.reelset=basic&ws.i0.betline=null&ws.i0.types.i0.wintype=freespins&ws.i0.direction=none' . implode('', $scPos);
                            }
                            $totalWin += $scattersWin;
                            if ($i > 1000) {
                                $winType = 'none';
                            }
                            if ($i > 1500) {
                                $response = '{"responseEvent":"error","responseType":"' . $postData['slotEvent'] . '","serverResponse":"Bad Reel Strip"}';
                                exit($response);
                            }
                            if ($slotSettings->MaxWin < ($totalWin * $slotSettings->CurrentDenom)) {
                            } else {
                                $minWin = $slotSettings->GetRandomPay();
                                if ($i > 700) {
                                    $minWin = 0;
                                }
                                if ($slotSettings->increaseRTP && $winType == 'win' && $totalWin < ($minWin * $allbet)) {
                                } else if ($scattersCount >= 3 && $winType != 'bonus') {
                                } else if ($totalWin <= $spinWinLimit && $winType == 'bonus') {
                                    $cBank = $slotSettings->GetBank((isset($postData['slotEvent']) ? $postData['slotEvent'] : ''));
                                    if ($cBank < $spinWinLimit) {
                                        $spinWinLimit = $cBank;
                                    } else {
                                        break;
                                    }
                                } else if ($totalWin > 0 && $totalWin <= $spinWinLimit && $winType == 'win') {
                                    $cBank = $slotSettings->GetBank((isset($postData['slotEvent']) ? $postData['slotEvent'] : ''));
                                    if ($cBank < $spinWinLimit) {
                                        $spinWinLimit = $cBank;
                                    } else {
                                        break;
                                    }
                                } else if ($totalWin == 0 && $winType == 'none') {
                                    break;
                                }
                            }
                        }
                        $freeState = '';
                        if ($totalWin > 0) {
                            $slotSettings->SetBank(-1 * $totalWin, (isset($postData['slotEvent']) ? $postData['slotEvent'] : ''));
                            $slotSettings->SetBalance($totalWin);
                        }
                        $reels = $tmpReels;
                        $reportWin = $totalWin;
                        $curReels = '&rs.i0.r.i0.syms=SYM' . $reels['reel1'][0] . '%2CSYM' . $reels['reel1'][1] . '%2CSYM' . $reels['reel1'][2] . '';
                        $curReels .= ('&rs.i0.r.i1.syms=SYM' . $reels['reel2'][0] . '%2CSYM' . $reels['reel2'][1] . '%2CSYM' . $reels['reel2'][2] . '');
                        $curReels .= ('&rs.i0.r.i2.syms=SYM' . $reels['reel3'][0] . '%2CSYM' . $reels['reel3'][1] . '%2CSYM' . $reels['reel3'][2] . '');
                        $curReels .= ('&rs.i0.r.i3.syms=SYM' . $reels['reel4'][0] . '%2CSYM' . $reels['reel4'][1] . '%2CSYM' . $reels['reel4'][2] . '');
                        $curReels .= ('&rs.i0.r.i4.syms=SYM' . $reels['reel5'][0] . '%2CSYM' . $reels['reel5'][1] . '%2CSYM' . $reels['reel5'][2] . '');
                        if ($postData['slotEvent'] == 'freespin') {
                            $slotSettings->SetGameData($slotSettings->slotId . 'BonusWin', $slotSettings->GetGameData($slotSettings->slotId . 'BonusWin') + $totalWin);
                            $slotSettings->SetGameData($slotSettings->slotId . 'TotalWin', $slotSettings->GetGameData($slotSettings->slotId . 'TotalWin') + $totalWin);
                        } else {
                            $slotSettings->SetGameData($slotSettings->slotId . 'TotalWin', $totalWin);
                        }
                        $fs = 0;
                        if ($scattersCount >= 3) {
                            $slotSettings->SetGameData($slotSettings->slotId . 'FreeStartWin', $totalWin);
                            $slotSettings->SetGameData($slotSettings->slotId . 'BonusWin', $totalWin);
                            $slotSettings->SetGameData($slotSettings->slotId . 'FreeGames', $slotSettings->slotFreeCount[$scattersCount]);
                            $fs = $slotSettings->GetGameData($slotSettings->slotId . 'FreeGames');
                            $freeState = '&freespins.multiplier=' . $slotSettings->GetGameData($slotSettings->slotId . 'Mpl') . '&freespins.betlines=0%2C1%2C2%2C3%2C4%2C5%2C6%2C7%2C8%2C9%2C10%2C11%2C12%2C13%2C14%2C15%2C16%2C17%2C18%2C19&freespins.totalwin.cents=0&nextaction=freespin&freespins.left=' . $fs . '&freespins.wavecount=1&gamestate.stack=basic%2Cfreespin&freespins.totalwin.coins=0&freespins.total=' . $fs . '&freespins.win.cents=0&gamestate.current=freespin&freespins.initial=' . $fs . '&freespins.win.coins=0&freespins.betlevel=' . $slotSettings->GetGameData($slotSettings->slotId . 'Bet') . '&totalwin.coins=' . $totalWin . '&credit=' . $balanceInCents . '&totalwin.cents=' . ($totalWin * $slotSettings->CurrentDenomination * 100) . '&game.win.amount=' . ($totalWin / $slotSettings->CurrentDenomination) . '';
                            $curReels .= $freeState;
                        }
                        $attStr = '';
                        $nearwin = [];
                        $nearwinCnt = 0;
                        if ($scattersCount >= 2) {
                            for ($r = 1; $r <= 5; $r++) {
                                for ($p = 0; $p <= 2; $p++) {
                                    if ($nearwinCnt >= 2 && $p == 0) {
                                        $nearwin[] = $r - 1;
                                    }
                                    if ($reels['reel' . $r][$p] == '0') {
                                        $attStr .= ('&rs.i0.r.i' . ($r - 1) . '.attention.i0=' . $p . '');
                                        $nearwinCnt++;
                                    }
                                }
                            }
                            $attStr .= ('&rs.i0.nearwin=' . implode('%2C', $nearwin));
                        }
                        $winString = implode('', $lineWins);
                        $jsSpin = '' . json_encode($reels) . '';
                        $jsJack = '' . json_encode($slotSettings->Jackpots) . '';
                        $winstring = '';
                        $slotSettings->SetGameData($slotSettings->slotId . 'GambleStep', 5);
                        $hist = $slotSettings->GetGameData($slotSettings->slotId . 'Cards');
                        $isJack = 'false';
                        if ($totalWin > 0) {
                            $state = 'gamble';
                            $gameover = 'false';
                            $nextaction = 'spin';
                            $gameover = 'true';
                        } else {
                            $state = 'idle';
                            $gameover = 'true';
                            $nextaction = 'spin';
                        }
                        $gameover = 'true';
                        if ($postData['slotEvent'] == 'freespin') {
                            $totalWin = $slotSettings->GetGameData($slotSettings->slotId . 'BonusWin');
                            if ($isMplInc) {
                                $slotSettings->SetGameData($slotSettings->slotId . 'Mpl', $slotSettings->GetGameData($slotSettings->slotId . 'Mpl') + 1);
                            }
                            if ($slotSettings->GetGameData($slotSettings->slotId . 'FreeGames') <= $slotSettings->GetGameData($slotSettings->slotId . 'CurrentFreeGame') && $slotSettings->GetGameData($slotSettings->slotId . 'BonusWin') > 0) {
                                $nextaction = 'spin';
                                $stack = 'basic';
                                $gamestate = 'basic';
                            } else {
                                $gamestate = 'freespin';
                                $nextaction = 'freespin';
                                $stack = 'basic%2Cfreespin';
                            }
                            $fs = $slotSettings->GetGameData($slotSettings->slotId . 'FreeGames');
                            $fsl = $slotSettings->GetGameData($slotSettings->slotId . 'FreeGames') - $slotSettings->GetGameData($slotSettings->slotId . 'CurrentFreeGame');
                            $freeState = '&freespins.multiplier=' . $slotSettings->GetGameData($slotSettings->slotId . 'Mpl') . '&freespins.betlines=0%2C1%2C2%2C3%2C4%2C5%2C6%2C7%2C8%2C9%2C10%2C11%2C12%2C13%2C14%2C15%2C16%2C17%2C18%2C19&freespins.totalwin.cents=0&nextaction=' . $nextaction . '&freespins.left=' . $fsl . '&freespins.wavecount=1&gamestate.stack=' . $stack . '&freespins.totalwin.coins=' . $totalWin . '&freespins.total=' . $fs . '&freespins.win.cents=' . ($totalWin / $slotSettings->CurrentDenomination * 100) . '&gamestate.current=' . $gamestate . '&freespins.initial=' . $fs . '&freespins.win.coins=' . $totalWin . '&freespins.betlevel=' . $slotSettings->GetGameData($slotSettings->slotId . 'Bet') . '&totalwin.coins=' . $totalWin . '&credit=' . $balanceInCents . '&totalwin.cents=' . ($totalWin * $slotSettings->CurrentDenomination * 100) . '&game.win.amount=' . ($totalWin / $slotSettings->CurrentDenomination) . '';
                            $curReels .= $freeState;
                        }
                        $response = '{"responseEvent":"spin","responseType":"' . $postData['slotEvent'] . '","serverResponse":{"Mpl":' . $slotSettings->GetGameData($slotSettings->slotId . 'Mpl') . ',"freeState":"' . $freeState . '","slotLines":' . $lines . ',"slotBet":' . $betline . ',"totalFreeGames":' . $slotSettings->GetGameData($slotSettings->slotId . 'FreeGames') . ',"currentFreeGames":' . $slotSettings->GetGameData($slotSettings->slotId . 'CurrentFreeGame') . ',"Balance":' . $balanceInCents . ',"afterBalance":' . $balanceInCents . ',"bonusWin":' . $slotSettings->GetGameData($slotSettings->slotId . 'BonusWin') . ',"totalWin":' . $totalWin . ',"winLines":[],"Jackpots":' . $jsJack . ',"reelsSymbols":' . $jsSpin . '}}';
                        $slotSettings->SaveLogReport($response, $allbet, $lines, $reportWin, $postData['slotEvent']);
                        $balanceInCents = round($slotSettings->GetBalance() * $slotSettings->CurrentDenom * 100);
                        $result_tmp[] = 'rs.i0.r.i1.pos=27&gameServerVersion=1.3.0&g4mode=false&game.win.coins=' . $totalWin . '&playercurrency=%26%23x20AC%3B&playercurrencyiso=' . $slotSettings->slotCurrency . '&historybutton=false&rs.i0.r.i1.hold=false&rs.i0.r.i4.hold=false&next.rs=basic&gamestate.history=basic&playforfun=false&jackpotcurrencyiso=' . $slotSettings->slotCurrency . '&clientaction=spin&rs.i0.r.i1.syms=SYM9%2CSYM5%2CSYM7&rs.i0.r.i2.hold=false&rs.i0.r.i4.syms=SYM12%2CSYM11%2CSYM9&game.win.cents=' . ($totalWin * $slotSettings->CurrentDenomination * 100) . '&rs.i0.r.i2.pos=3&rs.i0.id=basic&totalwin.coins=' . $totalWin . '&credit=' . $balanceInCents . '&totalwin.cents=' . ($totalWin * $slotSettings->CurrentDenomination * 100) . '&gameover=true&gamestate.current=basic&rs.i0.r.i0.hold=false&jackpotcurrency=%26%23x20AC%3B&multiplier=' . $slotSettings->GetGameData($slotSettings->slotId . 'Mpl') . '&freespins.betlines=0%2C1%2C2%2C3%2C4%2C5%2C6%2C7%2C8%2C9%2C10%2C11%2C12%2C13%2C14%2C15%2C16%2C17%2C18%2C19&freespins.totalwin.cents=0&nextaction=freespin&freespins.left=' . $fs . '&rs.i0.r.i3.pos=55&rs.i0.r.i4.pos=33&rs.i0.r.i0.syms=SYM10%2CSYM5%2CSYM12&rs.i0.r.i3.syms=SYM10%2CSYM12%2CSYM9&isJackpotWin=false&gamestate.stack=basic&nextaction=spin&rs.i0.r.i0.pos=12&wavecount=1&gamesoundurl=&rs.i0.r.i2.syms=SYM3%2CSYM7%2CSYM9&rs.i0.r.i3.hold=false&game.win.amount=' . ($totalWin / $slotSettings->CurrentDenomination) . '' . $curReels . $winString . implode('', $spreadingWilds) . $attStr;
                        break;
                }
                if (isset($result_tmp[0])) {
                    $response = $result_tmp[0];
                } else {
                    $response = '{"responseEvent":"error","responseType":"unknown","serverResponse":"No response generated"}';
                }
                $slotSettings->SaveGameData();
                $slotSettings->SaveGameDataStatic();
                echo $response;
            } catch (\Exception $e) {
                $strLog = '{"responseEvent":"error","responseType":"' . $e->getMessage() . '","serverResponse":"InternalError","request":' . json_encode($gameStateData) . ',"requestRaw":' . file_get_contents('php://input') . '}';
                if (isset($slotSettings)) {
                } else {
                    Log::info($e);
                    $strLog .= "\n";
                    $strLog .= ' ############################################### ';
                    $strLog .= "\n";
                    $slg = '';
                    Log::info($strLog);
                }
                exit($strLog);
            }
        }
    }
}
