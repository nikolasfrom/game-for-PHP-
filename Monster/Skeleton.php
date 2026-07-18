<?php
class Skeleton extends Monster
{

    public function __construct()
    {
        parent::__construct("Skeleton", 60, 12.0, 3, 18, 9);
    }
    public function getCard(): string
    {
        $skeletonCards = [
            "+-------------------+
            | HP: {$this->health}     DMG: {$this->attack}     |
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
