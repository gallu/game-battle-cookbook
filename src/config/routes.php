<?php

declare(strict_types=1);

use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Controller\HomeController;
use App\Controller\BattleController;

return function (App $app) {
    // index
    $app->get('/', HomeController::class . ':index')->setName('index');

    /* 戦闘処理 */
    $app->group('/battle', function (RouteCollectorProxy $app) {
        // 戦闘開始
        $app->post('/start', BattleController::class . ':start')->setName('battle.start');
        // 戦闘メイン
        $app->get('/main', BattleController::class . ':main')->setName('battle.main');
        // 戦闘コマンド入力
        $app->post('/command', BattleController::class . ':command')->setName('battle.command');
    });

    /* デバッグコマンド */
    $app->group('/debug', function (RouteCollectorProxy $app) {
        // 戦闘リセット（開発用）
        $app->post('/battle/reset', BattleController::class . ':reset')->setName('debug.battle.reset');
    });
};
