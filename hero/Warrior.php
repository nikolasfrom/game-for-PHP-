<?php
class Warrior extends Hero
{
    private float $dmg;
    private int $hp;
    public function __construct()
    {
        parent::__construct("Warrior", 120, 20.0, 8, 2);
        $this->hp = 120;
        $this->dmg = 20.0;
    }
    public function getCard(int $hp, int $dmg): string
    {
        $warriorCards = [
            "+-------------------+
            | HP: {$hp}     DMG: {$dmg}     |
            |                   |
            |        _|_        |
            |       | | |       |
            |     (=========)   |
            |      \  |  /      |
            |       \ v /       |
            |                   |
            |  -=[ WARRIOR ]=-  |
            +-------------------+"
        ];
        return $warriorCards[0];
    }
}
