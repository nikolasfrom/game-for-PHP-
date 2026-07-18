<?php

class Rogue extends Hero
{

    private int $criticalHitChance; // chance to deal double damage
    private int $criticalHitMultiplier; // multiplier for critical hit damage

    public function __construct()
    {
        parent::__construct("Rogue", 90, 25.0, 4, 3); // DO: мы знаем заранее все данные поэтому можем их тут прямо прописать
        $this->criticalHitChance = 25; // 25% chance to deal double damage
        $this->criticalHitMultiplier = 2; // double damage
    }
    #[Override]
    public function attack(Character $target): float
    {
        $chance = rand(1, 100);
        if ($chance <= $this->criticalHitChance) { // 25% chance to deal double damage
            return $target->takeDamage($this->attack * $this->criticalHitMultiplier);
        } else {
            return parent::attack($target);
        }
    }
    public function getCard(): string
    {
        $rogueCards = [
            "+-------------------+
            | HP: {$this->health}     DMG: {$this->attack}     |
            |                   |
            |       /\\_/\\     |
            |      ( o.o )      |
            |       > ^ <       |
            |                   |
            |  -=[  ROGUE ]=-   |
            +-------------------+"
        ];
        return $rogueCards[0];
    }
}
