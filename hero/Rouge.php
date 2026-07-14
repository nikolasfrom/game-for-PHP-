<?php

class Rouge extends Hero
{
    private int $criticalHitChance; // chance to deal double damage
    private int $criticalHitMultiplier; // multiplier for critical hit damage

    public function __construct(string $name, int $health, float $attack, int $defense, int $potions)
    {
        parent::__construct($name, $health, $attack, $defense, $potions); // TODO: мы знаем заранее все данные поэтому можем их тут прямо прописать
        $this->criticalHitChance = 25; // 25% chance to deal double damage
        $this->criticalHitMultiplier = 2; // double damage
    }
    #[Override]
    protected function attack(Character $target): void
    {
        $chance = rand(1, 100);
        if ($chance <= $this->criticalHitChance) { // 25% chance to deal double damage
            $target->takeDamage($this->attack * $this->criticalHitMultiplier);
        } else {
            parent::attack($target);
        }
    }
}
