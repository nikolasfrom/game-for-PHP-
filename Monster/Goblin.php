<?php
class Goblin extends Monster
{
    public function __construct()
    {
        parent::__construct("Goblin", 50, 10.0, 2, 15, 8);
    }
    public function getCard(): string
    {
        $goblinCards = [
            "+-------------------+
             | HP: {$this->health}    DMG: {$this->attack}  |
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
