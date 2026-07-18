<?php

abstract class Hero extends Character
{
    private int $level;
    private int $experience;
    // DO: переменная не нужна - убрать
    private int $gold;
    private array $inventory;

    public function __construct(string $name, int $health, float $attack, int $defense, int $potions,)
    {
        parent::__construct($name, $health, $attack, $defense);
        $this->gold = 0;
        $this->level = 1;
        $this->experience = 0;
        $this->inventory = ["Health Potion" => $potions, "Ultra Health Potion" => 0];
    }

    public function gainExperience(int $amount): void
    {
        $this->experience += $amount;
        if ($this->experience >= $this->getExperienceToLevelUp()) {
            $this->levelUp();
        }
    }

    private function levelUp(): void // DO: если experience >= level * 100 - исправить
    {
        $this->level++;
        $this->experience -= $this->getExperienceToLevelUp();


        $this->maxHealth += 20;
        $this->health = $this->maxHealth; // Restore health on level up
        $this->attack += 5;
        $this->defense += 2; // defense += 2
    }

    public function getInfo(): string
    {
        return parent::getInfo() . ", Level: {$this->level}, Experience: {$this->experience}/{$this->getExperienceToLevelUp()}"; // $this->level * 100
    }

    public function usePotion(): void // DO: прописать логику по использованию инвентаря
    {
        echo "Using a potion...\n";
        foreach ($this->inventory as $potionName => $quantity) {
            echo "{$potionName}: {$quantity}\n";
        }
        $potionChoice = (int)readline("Enter the number of the potion you want to use: ");
        if ($potionChoice === 1 && $this->inventory["Health Potion"] > 0) {
            $this->inventory["Health Potion"]--;
            $potion = new HealthPotion();
            $this->health += $potion->getHealthRestore();
        } elseif ($potionChoice === 2 && $this->inventory["Ultra Health Potion"] > 0) {
            $this->inventory["Ultra Health Potion"]--;
            $potion = new UltraHealthPotion();
            $this->health += $potion->getHealthRestore();
        }
    }
    public function buy()
    {
        $shop = new Shop();
        $shop->displayPotions();
        echo "Enter the number of the potion you want to buy: ";
        $choice = (int)trim(fgets(STDIN)) - 1;
        $potion = $shop->getPotion($choice);
        if ($potion && $this->gold >= $potion->getPrice()) {
            $this->gold -= $potion->getPrice();
            if ($choice == 0) {
                $this->inventory["Health Potion"]++;
            } elseif ($choice == 1) {
                $this->inventory["Ultra Health Potion"]++;
            }
            foreach ($this->inventory as $potionName => $quantity) {
                echo "{$potionName}: {$quantity}\n";
            }
        } else {
            echo "Invalid choice or not enough gold.\n";
        }
    }

    public function addGold(int $amount): void
    {
        $this->gold += $amount;
    }

    public function getExperienceToLevelUp(): int
    {
        return $this->level * 100;
    }
    public function getescape(): bool // DO: перенести в класс Game
    {
        $escapeChance = 50; // 50% chance to escape
        $randomNumber = rand(1, 100);
        if ($randomNumber <= $escapeChance) {
            return true;
        }
        return false;
    }
    abstract public function getCard(): string;
}
