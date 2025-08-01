<?php
require_once 'IUnit.php';

abstract class ASpaceMarine implements IUnit
{
    protected string $name;
    protected int $hp = 0;
    protected int $ap = 0;
    protected AWeapon $weapon;

    public function getName(): string
    {
        return $this->name;
    }

    public function getHp(): int
    {
        return $this->hp;
    }

    public function getAp(): int
    {
        return $this->ap;
    }

    public function getWeapon(): ?AWeapon
    {
        return $this->weapon ?? null;
    }

    public function equip($weapon)
    {
        if ($weapon instanceof AWeapon) {
            $this->weapon = $weapon;
        }
    }

    public function attack($unit) {}

    public function receiveDamage($damage)
    {
        $damage = max(0, (int)$damage);
        $this->hp -= $damage;
        if ($this->hp < 0) {
            $this->hp = 0;
        }
    }

    public function moveCloseTo($unit)
    {
        echo "{$this->name} moves closer to {$unit->getName()}.\n";
    }

    public function recoverAP() {}
}
