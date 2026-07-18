<?php
class Warrior extends Hero
{

    public function __construct()
    {
        parent::__construct("Warrior", 120, 20.0, 8, 2);
    }
    public function getCard(): string
    {
        $warriorCards = [
            "+-------------------+
            | HP: {$this->health}     DMG: {$this->attack}     |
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
