<?php
class Shop
{
    private array $potions;

    public function __construct()
    {
        $this->potions = [
            new HealthPotion(),
            new UltraHealthPotion()
        ];
    }

    public function displayPotions(): void
    {
        echo "Welcome to the Potion Shop! Here are the available potions:\n";
        foreach ($this->potions as $index => $potion) {
            echo ($index + 1) . ". " . $potion->getName() . " - Restores " . $potion->getHealthRestore() . " HP\n" . $potion->getPrice() . " gold\n";
        }
    }

    public function getPotion(int $index): ?Potion
    {
        if (isset($this->potions[$index])) {
            return $this->potions[$index];
        }
        return null;
    }
}
