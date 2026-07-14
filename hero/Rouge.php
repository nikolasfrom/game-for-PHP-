<?php

class Rouge extends Hero
{
    public function __construct(string $name, int $health, float $attack, int $defense, int $potions)
    {
        parent::__construct($name, $health, $attack, $defense, $potions);
    }
    #[Override]
    protected function attack(Character $target): void
    {
        $chance = rand(1, 100);
        if ($chance <= 25) { // 25% chance to deal double damage
            $target->takeDamage($this->attack * 2);
        } else {
            parent::attack($target);
        }
    }
}
