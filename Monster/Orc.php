<?php
class Orc extends Monster
{
    private float $dmg; // TODO: убрать
    private int $hp;
    public function __construct()
    {
        parent::__construct("Orc", 80, 15.0, 5, 20, 10);
        $this->hp = 80;
        $this->dmg = 15.0;
    }
    public function getCard(int $hp, int $dmg): string
    {
        $orcCards = [
            "+-------------------+
            | HP: {$hp}   DMG: {$dmg} |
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
