<?php
class Skeleton extends Monster
{
    private float $dmg; // TODO: убрать
    private int $hp;
    public function __construct()
    {
        parent::__construct("Skeleton", 60, 12.0, 3, 18, 9);
        $this->hp = 60;
        $this->dmg = 12.0;
    }
    public function getCard(int $hp, int $dmg): string
    {
        $skeletonCards = [
            "+-------------------+
            | HP: {$hp}     DMG: {$dmg}     |
            |                   |
            |       _---_       |
            |      /     \      |
            |     |  O_O  |     |
            |      \  -  /      |
            |       |||||       |
            |                   |
            |  -=[ SKELETON ]=- |
            +-------------------+"
        ];
        return $skeletonCards[0];
    }
}
