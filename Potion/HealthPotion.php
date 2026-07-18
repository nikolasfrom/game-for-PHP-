<?php
class HealthPotion extends Potion
{
    public function __construct()
    {
        parent::__construct("Health Potion", 50, 25.0); // restores 50 health points and costs 25.0
    }
}
