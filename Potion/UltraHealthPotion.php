<?php
class UltraHealthPotion extends Potion
{
    public function __construct()
    {
        parent::__construct("Ultra Health Potion", 100, 50.0); // restores 100 health points and costs 50.0
    }
}
