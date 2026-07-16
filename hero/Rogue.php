<?php

class Rogue extends Hero
{
    private float $dmg; // TODO: убрать
    private int $hp; // TODO: убрать
    private int $criticalHitChance; // chance to deal double damage
    private int $criticalHitMultiplier; // multiplier for critical hit damage

    public function __construct()
    {
        parent::__construct("Rogue", 90, 25.0, 4, 3); // DO: мы знаем заранее все данные поэтому можем их тут прямо прописать
        $this->hp = 90;
        $this->dmg = 25.0;
        $this->criticalHitChance = 25; // 25% chance to deal double damage
        $this->criticalHitMultiplier = 2; // double damage
    }
    #[Override]
    public function attack(Character $target): void
    {
        $chance = rand(1, 100);
        if ($chance <= $this->criticalHitChance) { // 25% chance to deal double damage
            $target->takeDamage($this->attack * $this->criticalHitMultiplier);
        } else {
            parent::attack($target);
        }
    }
    public function getCard(int $hp, int $dmg): string
    {
        $rogueCards = [
            "+-------------------+
            | HP: {$hp}     DMG: {$dmg}     |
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
