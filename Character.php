<?php

abstract class Character
{
    protected string $name;
    protected int $health;
    protected int $maxHealth;
    protected float $attack;
    protected float  $defense;
    protected int $hunger; // ситось персонажа 0 сити 100 помер (((
    protected int $sanity; // 0 адекват 100 = помер ((( 

    public function __construct(string $name, int $health, float $attack, float $defense)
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
    protected function takeDamage(int $damage): float
    {
        $dmg = 0;
        if ($damage < $this->defense) {
            $damage = 1;
            $this->health -= $damage;
            $dmg = $damage;
        } else {
            $this->health -= ($damage - $this->defense);
            $dmg = $damage - $this->defense;
        }
        if ($this->health < 0) {
            $this->health = 0;
        }
        return $dmg;
    }
    public function attack(Character $target): float
    {
        return  $target->takeDamage($this->attack);
    }
    public function isAlive(): bool
    {
        return $this->health > 0;
    }
    abstract public function getCard(): string;
}
