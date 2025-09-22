const fetch = require("node-fetch");
const games = [
    "CreatureFromTheBlackLagoonNET",
    "DazzleMeNET",
    "FortuneRangersNET",
    "FlowersNET",
];

import fs from "fs";

async function testHandleInit(gameName) {
    const url = `http://localhost:8000/api/game/${gameName}/server`;

    // Mock game state data based on the Server.php expectations
    const gameStateData = {
        action: "init",
        sessionId: "123abc",
        postData: {
            action: "init",
            bet_betlevel: 1,
            bet_denomination: 5,
            slotEvent: "init",
            wantsfreerounds: true,
            freeroundmode: false,
            wantsreels: true,
        },
        gameState: {},
        user: {
            id: 1,
            name: "TestUser",
            count_balance: 100,
            balance: 100,
            address: 0,
            status: "",
            is_blocked: 0,
            shop: {
                currency: "USD",
            },
        },
        game: {
            id: 1,
            name: gameName,
            denominations: [0.01, 0.05, 0.1, 1],
            denomination: 1,
            bet: "1,2,3,4,5,6,7,8,9,10",
            slotViewState: "Normal",
            jp_1: 0,
            jp_1_percent: 0,
            jp_2: 0,
            jp_2_percent: 0,
            jp_3: 0,
            jp_3_percent: 0,
            jp_4: 0,
            jp_4_percent: 0,
            slotBank: 1000,
            bonusBank: 1000,
            rezerv: 0,
            stat_in: 0,
            view: 1,
            stat_out: 0,
            get_gamebank: () => 1000,
            lines_percent_config_spin:
                '{"line1":{"74_80":"15","82_88":"9","90_96":"7"},"line3":{"74_80":"15","82_88":"9","90_96":"7"},"line5":{"74_80":"12","82_88":"8","90_96":"6"},"line7":{"74_80":"12","82_88":"8","90_96":"6"},"line9":{"74_80":"10","82_88":"7","90_96":"5"},"line10":{"74_80":"10","82_88":"7","90_96":"5"}}',
            lines_percent_config_spin_bonus:
                '{"line1_bonus":{"74_80":"15","82_88":"9","90_96":"7"},"line3_bonus":{"74_80":"15","82_88":"9","90_96":"7"},"line5_bonus":{"74_80":"12","82_88":"8","90_96":"6"},"line7_bonus":{"74_80":"12","82_88":"8","90_96":"6"},"line9_bonus":{"74_80":"10","82_88":"7","90_96":"5"},"line10_bonus":{"74_80":"10","82_88":"7","90_96":"5"}}',
            lines_percent_config_bonus:
                '{"line1":{"74_80":"100","82_88":"50","90_96":"40"},"line3":{"74_80":"100","82_88":"50","90_96":"40"},"line5":{"74_80":"100","82_88":"50","90_96":"40"},"line7":{"74_80":"50","82_88":"40","90_96":"30"},"line9":{"74_80":"50","82_88":"40","90_96":"30"},"line10":{"74_80":"50","82_88":"40","90_96":"30"}}',
            lines_percent_config_bonus_bonus:
                '{"line1_bonus":{"74_80":"100","82_88":"50","90_96":"40"},"line3_bonus":{"74_80":"100","82_88":"50","90_96":"40"},"line5_bonus":{"74_80":"100","82_88":"50","90_96":"40"},"line7_bonus":{"74_80":"50","82_88":"40","90_96":"30"},"line9_bonus":{"74_80":"50","82_88":"40","90_96":"30"},"line10_bonus":{"74_80":"50","82_88":"40","90_96":"30"}}',
        },
        shop: {
            id: 1,
            is_blocked: 0,
            currency: "USD",
            percent: 95,
            max_win: 1000,
            balance: 9999,
            lines_percent_config_spin:
                '{"line1":{"74_80":"15","82_88":"9","90_96":"7"},"line3":{"74_80":"15","82_88":"9","90_96":"7"},"line5":{"74_80":"12","82_88":"8","90_96":"6"},"line7":{"74_80":"12","82_88":"8","90_96":"6"},"line9":{"74_80":"10","82_88":"7","90_96":"5"},"line10":{"74_80":"10","82_88":"7","90_96":"5"}}',
            lines_percent_config_spin_bonus:
                '{"line1_bonus":{"74_80":"15","82_88":"9","90_96":"7"},"line3_bonus":{"74_80":"15","82_88":"9","90_96":"7"},"line5_bonus":{"74_80":"12","82_88":"8","90_96":"6"},"line7_bonus":{"74_80":"12","82_88":"8","90_96":"6"},"line9_bonus":{"74_80":"10","82_88":"7","90_96":"5"},"line10_bonus":{"74_80":"10","82_88":"7","90_96":"5"}}',
            lines_percent_config_bonus:
                '{"line1":{"74_80":"100","82_88":"50","90_96":"40"},"line3":{"74_80":"100","82_88":"50","90_96":"40"},"line5":{"74_80":"100","82_88":"50","90_96":"40"},"line7":{"74_80":"50","82_88":"40","90_96":"30"},"line9":{"74_80":"50","82_88":"40","90_96":"30"},"line10":{"74_80":"50","82_88":"40","90_96":"30"}}',
            lines_percent_config_bonus_bonus:
                '{"line1_bonus":{"74_80":"100","82_88":"50","90_96":"40"},"line3_bonus":{"74_80":"100","82_88":"50","90_96":"40"},"line5_bonus":{"74_80":"100","82_88":"50","90_96":"40"},"line7_bonus":{"74_80":"50","82_88":"40","90_96":"30"},"line9_bonus":{"74_80":"50","82_88":"40","90_96":"30"},"line10_bonus":{"74_80":"50","82_88":"40","90_96":"30"}}',
        },
        sid: "test_session_id",
        playerId: "test_player_id",
    };

    try {
        console.log("firing");

        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-API-KEY":
                    "6S7tVxlDEgmf19AcPuUt0cDh4vCq6hoXV3jhWoDGfq1byrur5cAfd1VUkWtMaDhq",
            },
            body: JSON.stringify(gameStateData),
        });
        console.log("Response status:", response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.text();
        console.log("Init result:", result.substring(0, 50));
    } catch (error) {
        console.error("Error during test:", error);
    }
}
async function testHandleSpin(gameName) {
    const url = `http://localhost:8000/api/game/${gameName}/server`;

    // Mock game state data based on the Server.php expectations

    const spinStateData = {
        action: "spin",
        sessionId: "123abc",
        postData: {
            action: "spin",
            gameId: "blacklagoon_mobile_html",
            "bet.betlevel": 1,
            "bet.denomination": 5,
            "bet.betlines": "0-19",
            slotEvent: "bet",
            wantsfreerounds: true,
            freeroundmode: false,
            wantsreels: true,
        },
        gameState: {},
        user: {
            id: 1,
            name: "TestUser",
            count_balance: 100,
            balance: 100,
            address: 0,
            status: "",
            is_blocked: 0,
            shop: {
                currency: "USD",
            },
        },
        game: {
            id: 1,
            name: gameName,
            denominations: [0.01, 0.05, 0.1, 1],
            denomination: 1,
            bet: "1,2,3,4,5,6,7,8,9,10",
            slotViewState: "Normal",
            jp_1: 0,
            jp_1_percent: 0,
            jp_2: 0,
            jp_2_percent: 0,
            jp_3: 0,
            jp_3_percent: 0,
            jp_4: 0,
            jp_4_percent: 0,
            rezerv: 0,
            slotBank: 1000,
            bonusBank: 1000,
            stat_in: 0,
            view: 1,
            stat_out: 0,
            get_gamebank: () => 1000,
            lines_percent_config_spin:
                '{"line1":{"74_80":"15","82_88":"9","90_96":"7"},"line3":{"74_80":"15","82_88":"9","90_96":"7"},"line5":{"74_80":"12","82_88":"8","90_96":"6"},"line7":{"74_80":"12","82_88":"8","90_96":"6"},"line9":{"74_80":"10","82_88":"7","90_96":"5"},"line10":{"74_80":"10","82_88":"7","90_96":"5"}}',
            lines_percent_config_spin_bonus:
                '{"line1_bonus":{"74_80":"15","82_88":"9","90_96":"7"},"line3_bonus":{"74_80":"15","82_88":"9","90_96":"7"},"line5_bonus":{"74_80":"12","82_88":"8","90_96":"6"},"line7_bonus":{"74_80":"12","82_88":"8","90_96":"6"},"line9_bonus":{"74_80":"10","82_88":"7","90_96":"5"},"line10_bonus":{"74_80":"10","82_88":"7","90_96":"5"}}',
            lines_percent_config_bonus:
                '{"line1":{"74_80":"100","82_88":"50","90_96":"40"},"line3":{"74_80":"100","82_88":"50","90_96":"40"},"line5":{"74_80":"100","82_88":"50","90_96":"40"},"line7":{"74_80":"50","82_88":"40","90_96":"30"},"line9":{"74_80":"50","82_88":"40","90_96":"30"},"line10":{"74_80":"50","82_88":"40","90_96":"30"}}',
            lines_percent_config_bonus_bonus:
                '{"line1_bonus":{"74_80":"100","82_88":"50","90_96":"40"},"line3_bonus":{"74_80":"100","82_88":"50","90_96":"40"},"line5_bonus":{"74_80":"100","82_88":"50","90_96":"40"},"line7_bonus":{"74_80":"50","82_88":"40","90_96":"30"},"line9_bonus":{"74_80":"50","82_88":"40","90_96":"30"},"line10_bonus":{"74_80":"50","82_88":"40","90_96":"30"}}', // Mock function,
        },
        shop: {
            id: 1,
            is_blocked: 0,
            currency: "USD",
            percent: 95,
            max_win: 1000,
            balance: 9999,
        },
        sid: "test_session_id",
        playerId: "test_player_id",
    };

    try {
        console.log("firing");

        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-API-KEY":
                    "6S7tVxlDEgmf19AcPuUt0cDh4vCq6hoXV3jhWoDGfq1byrur5cAfd1VUkWtMaDhq",
            },
            body: JSON.stringify(spinStateData),
        });
        console.log("Response status:", response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.text();
        console.log("Spin result:", result.substring(0, 50));
    } catch (error) {
        console.error("Error during test:", error);
    }
}
async function run() {
    for (var gameName of games) {
        const filePath = `./storage/logs/laravel.log`;
        fs.writeFile(filePath, "", (err) => {
            if (err) {
                console.error("Error wiping file contents:", err);
            } else {
                console.log("File contents wiped successfully.");
            }
        });
        const filePath1 = `./storage/logs/GameInternal.log`;
        fs.writeFile(filePath1, "", (err) => {
            if (err) {
                console.error("Error wiping file contents:", err);
            } else {
                console.log("File contents wiped successfully.");
            }
        });
        const filePath2 = `./storage/logs/1Internal.log`;
        fs.writeFile(filePath2, "", (err) => {
            if (err) {
                console.error("Error wiping file contents:", err);
            } else {
                console.log("File contents wiped successfully.");
            }
        });
        await testHandleInit(gameName);
        await testHandleSpin(gameName);
    }
}
run();
