<?php

declare(strict_types=1);

namespace App\Battle\Character;

class Enemy
{
    private int $max_hp;
    public function __construct(
        private int $hp,
        private string $name,
    ) {
        $this->max_hp = $this->hp;
    }
    // getter
    public function getHp(): int
    {
        return $this->hp;
    }
    public function getMaxHp(): int
    {
        return $this->max_hp;
    }
    public function getName(): string
    {
        return $this->name;
    }

    // ダメージ処理
    public function damage(int $damage): void
    {
        $this->hp -= $damage;
    }
    // 死亡判定
    public function isDead(): bool
    {
        return $this->hp <= 0;
    }
}