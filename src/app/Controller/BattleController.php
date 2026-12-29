<?php

declare(strict_types=1);

namespace App\Controller;

use App\Battle\Battle;
use App\Battle\Character\Pc;
use App\Battle\Character\Enemy;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

class BattleController extends BaseController
{
    // 戦闘リセット（開発用）
    public function reset(Request $request, Response $response, mixed $args): Response
    {
        unset($_SESSION['battle']);
        return $this->redirect($response, $this->urlFor('index'));
    }

    // 戦闘開始
    public function start(Request $request, Response $response, mixed $args): Response
    {
        $battle = $_SESSION['battle'] ?? null;
        if ($battle === null) {
            // PCの生成
            $pc = new Pc(random_int(2, 10), '勇者');
            // Enemyの生成
            $enemy = new Enemy(random_int(2, 10), 'スライム');

            // 戦闘の生成
            $battle = new Battle($pc, $enemy);
            $_SESSION['battle'] = $battle;
        }

        // 戦闘処理へ遷移
        return $this->redirect($response, $this->urlFor('battle.main'));
    }

    // 戦闘処理(表示)
    public function main(Request $request, Response $response, mixed $args): Response
    {
        // 戦闘の取得
        $battle = $_SESSION['battle'] ?? null;
        if ($battle === null) {
            // 戦闘が存在しない場合はtopへ遷移
            return $this->redirect($response, $this->urlFor('index'));
        }

        //
        $context = [
            'logs' => $battle->getLogs()->getArrayCopy(),
            'pcName' => $battle->getPc()->getName(),
            'pcHp' => $battle->getPc()->getHp(),
            'pcMaxHp' => $battle->getPc()->getMaxHp(),
            'isPcDead' => $battle->getPc()->isDead(),
            'enemyName' => $battle->getEnemy()->getName(),
            'enemyHp' => $battle->getEnemy()->getHp(),
            'enemyMaxHp' => $battle->getEnemy()->getMaxHp(),
            'isEnemyDead' => $battle->getEnemy()->isDead(),
        ];
        // 出力
        return $this->write($response, 'battle.twig', $context);
    }

    // 戦闘コマンド入力
    public function command(Request $request, Response $response, mixed $args): Response
    {
        // 戦闘の取得
        $battle = $_SESSION['battle'] ?? null;
        if ($battle === null) {
            // 戦闘が存在しない場合はtopへ遷移
            return $this->redirect($response, $this->urlFor('index'));
        }

        // コマンドの取得
        // XXX

        // デバッグ用
        $battle->getLogs()[] = 'ダミーコマンド';

        // 戦闘処理(表示)へリダイレクト
        return $this->redirect($response, $this->urlFor('battle.main'));
    }
}
