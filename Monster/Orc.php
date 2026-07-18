<?php
class Orc extends Monster
{

    public function __construct()
    {
        parent::__construct("Orc", 80, 15.0, 5, 20, 10);
    }
    public function getCard(): string
    {
        $orcCards = [
            "+-------------------+
            | HP: {$this->health}   DMG: {$this->attack} |
            |                   |
            |      /\_/\        |
            |    =( @ @ )=  ~   |
            |      \ _ /   ~~   |
            |      /   \  ~~~   |
            |     /     \       |
            |                   |
            |  -=[   ORC  ]=-   |
            +-------------------+"
        ];
        return $orcCards[0];
    }
}
