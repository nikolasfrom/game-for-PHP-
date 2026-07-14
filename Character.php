<?php

class Character // TODO: сделать абстрактным классом
{
    protected string $name;
    protected int $health;
    protected int $maxHealth;
    protected float $attack;
    protected int  $defense; // TODO: защиту тоже можно сделать float
    protected int $hunger; // ситось персонажа 0 сити 100 помер (((
    protected int $sanity; // 0 адекват 100 = помер (((
    protected array $bodyParts = [ // TODO: убрать полностью логику с частями тела
        'head' => ['hp' => 30, 'broken' => false],
        'torso' => ['hp' => 50, 'broken' => false],
        'left_arm' => ['hp' => 20, 'broken' => false, 'amputed' => false],
        'right_arm' => ['hp' => 20, 'broken' => false, 'amputed' => false],
        'left_leg' => ['hp' => 30, 'broken' => false, 'amputed' => false],
        'right_leg' => ['hp' => 30, 'broken' => false, 'amputed' => false],
    ]; // масив частин тіла нет ручек нет конфетки 

    public function __construct(string $name, int $health, float $attack, int $defense)
    {
        $this->name = $name;
        $this->health = $health;
        $this->maxHealth = $health;
        $this->attack = $attack;
        $this->defense = $defense;
        $this->hunger = 0; // ситось персонажа 0 сити 100 помер (((
        $this->sanity = 0; // 0 адекват 100 = помер (((
    }
    protected function getInfo(): string
    {
        return "Name: $this->name, Health: $this->health/$this->maxHealth, Attack: $this->attack, Defense: $this->defense";
    }
    protected function takeDamage(string $part, int $damage): void 
    {
        if ($damage < $this->defense) {
            $damage = 1;
            $this->health -= $damage;
        } else {
            $this->health -= ($damage - $this->defense);
        }
        if ($this->health < 0) {
            $this->health = 0;
        }
    }
    protected function attack(Character $target): void // TODO: сделать public
    {
        $target->takeDamage($this->attack); // TODO: здесь ошибка, пропадет когда уберешь part из takeDamage
    }
    protected function isAlive(): bool // TODO: сделать public
    {
        return $this->health > 0;
    }
}
