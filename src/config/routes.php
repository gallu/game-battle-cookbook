<?php

declare(strict_types=1);

use Slim\App;
use App\Controller\HomeController;
use App\Controller\BattleController;

return function (App $app) {
    // index
    $app->get('/', HomeController::class . ':index')->setName('index');
    // 戦闘処理
    $app->get('/battle', BattleController::class . ':index')->setName('battle');
};
