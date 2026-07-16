<?php
class Goblin extends Monster
{
    private float $dmg; // TODO: убрать
    private int $hp;
    public function __construct()
    {
        parent::__construct("Goblin", 50, 10.0, 2, 15, 8);
        $this->hp = 50;
        $this->dmg = 10.0;
    }
    public function getCard(int $hp, int $dmg): string
    {
        $goblinCards = [
            "+-------------------+
             | HP: {$hp}    DMG: {$dmg}  |
             |                   |
             |     /\____/\      |
             |    /  o  o  \     |
             |   (    --    )    |
             |    \  vvvv  /     |
             |     \______/      |
             |                   |
             |  -=[ GOBLIN ]=-   |
             +-------------------+"
        ];
        return $goblinCards[0];
    }
}
