<?php
require_once __DIR__ . '/IUnit.php';

abstract class ASpaceMarine implements IUnit
{
    protected string $name;
    protected int $hp = 0;
    protected int $ap = 0;
    protected ?AWeapon $weapon = null;

    public function __construct(string $name, int $hp = 100, int $ap = 40)
    {
        $this->name = $name;
        $this->hp = $hp;
        $this->ap = $ap;
        $this->weapon = null;
    }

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
        return $this->weapon;
    }

    public function equip($weapon)
    {
        if ($weapon instanceof AWeapon) {
            $this->weapon = $weapon;
        }
    }

    public function attack($unit)
    {
        if (!($unit instanceof IUnit)) return;

        if ($this->weapon === null) {
            echo "{$this->name} has no weapon equipped.\n";
            return;
        }

        $apCost = $this->weapon->getApcost();
        if ($this->ap < $apCost) {
            echo "{$this->name} does not have enough AP to attack.\n";
            return;
        }

        $this->ap -= $apCost;

        $this->weapon->attack();
        $unit->receiveDamage($this->weapon->getDamage());
    }

    public function receiveDamage($damage)
    {
        $damage = max(0, (int)$damage);
        $this->hp -= $damage;
        if ($this->hp <= 0) {
            $this->hp = 0;
            echo "{$this->name} has fallen!\n";
        }
    }

    public function moveCloseTo($unit)
    {
        echo "{$this->name} moves closer to {$unit->getName()}.\n";
    }

    public function recoverAP()
    {
        $this->ap += 10;
        if ($this->ap > 50) $this->ap = 50;
    }
}
