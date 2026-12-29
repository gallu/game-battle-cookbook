<?php

declare(strict_types=1);

namespace App\Battle;

use App\Battle\Character\Pc;
use App\Battle\Character\Enemy;
use ArrayObject ;

class Battle {
    /** @var ArrayObject<int, string> */
    private ArrayObject $logs; // [memo] getLogs()で返したインスタンスへの変更をそのまま反映させるために(arrayじゃなくて)ArrayObjectを使用する
    public function __construct(
        private Pc $pc,
        private Enemy $enemy,
    ) {
        $this->logs = new ArrayObject ();
    }

    /* getters */
    public function getPc(): Pc
    {
        return $this->pc;
    }
    public function getEnemy(): Enemy
    {
        return $this->enemy;
    }
    /** @return ArrayObject<int, string> */
    public function getLogs(): ArrayObject
    {
        return $this->logs;
    }
}
