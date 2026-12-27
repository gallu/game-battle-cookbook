<?php

declare(strict_types=1);

namespace App\Controller;

use App\Battle\Character\Pc;
use App\Battle\Character\Enemy;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

class BattleController extends BaseController
{
    // 戦闘処理(メイン)
    public function index(Request $request, Response $response, mixed $args): Response
    {
        // PCの生成
        $pc = new Pc(random_int(2, 10), '勇者');
        // Enemyの生成
        $enemy = new Enemy(random_int(2, 10), 'スライム');

        // 戦闘処理
        $logs = [];
        while( !$pc->isDead() && !$enemy->isDead() ) {
            // PCの攻撃
            $damage = random_int(1, 3);
            $enemy->damage($damage);
            $logs[] = sprintf('%sの攻撃！%sに%dのダメージ！(%d/%d)'
                , $pc->getName(), $enemy->getName(), $damage
                , $enemy->getHp(), $enemy->getMaxHp());

            // 敵の攻撃
            $damage = random_int(1, 3);
            $pc->damage($damage);
            $logs[] = sprintf('%sの攻撃！%sに%dのダメージ！(%d/%d)'
                , $enemy->getName(), $pc->getName()
                , $damage, $pc->getHp(), $pc->getMaxHp());
        }

        //
        $context = [
            'logs' => $logs,
            'pcName' => $pc->getName(),
            'pcMaxHp' => $pc->getMaxHp(),
            'isPcDead' => $pc->isDead(),
            'enemyName' => $enemy->getName(),
            'enemyMaxHp' => $enemy->getMaxHp(),
            'isEnemyDead' => $enemy->isDead(),
        ];
        // 出力
        return $this->write($response, 'battle.twig', $context);
    }
}
