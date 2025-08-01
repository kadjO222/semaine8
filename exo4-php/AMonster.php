<?php
require_once __DIR__ . '/IUnit.php';

abstract class AMonster implements IUnit
{
    protected string $name;
    protected int $hp = 0;
    protected int $ap = 0;
    protected int $damage = 0;
    protected int $apcost = 0;

    public function __construct(string $name, int $hp = 0, int $ap = 0, int $damage = 0, int $apcost = 0)
    {
        $this->name = $name;
        $this->hp = $hp;
        $this->ap = $ap;
        $this->damage = $damage;
        $this->apcost = $apcost;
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
    public function getDamage(): int
    {
        return $this->damage;
    }

    public function equip($param)
    {
        echo "Monsters are proud and fight with their own bodies.\n";
    }

    public function attack($unit)
    {
        if (!($unit instanceof IUnit)) {
            return;
        }
        if ($this->ap < $this->apcost) {
            echo "{$this->name} does not have enough AP to attack.\n";
            return;
        }
        $unit->receiveDamage($this->damage);
        $this->ap -= $this->apcost;
    }

    public function receiveDamage($damage)
    {
        $damage = max(0, (int)$damage);
        $this->hp -= $damage;
        if ($this->hp <= 0) $this->hp = 0;
    }

    public function moveCloseTo($unit)
    {
        echo "{$this->name} moves closer to {$unit->getName()}.\n";
    }

    public function recoverAP()
    {
        $this->ap += 7;
        if ($this->ap > 50) $this->ap = 50;
    }
}
