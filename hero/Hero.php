<?php

class Hero extends Character
{
    private int $level;
    private int $experience;
    private int $experienceToLevelUp; // TODO: переменная не нужна - убрать
    private int $gold;
    private int $potions;

    public function __construct(string $name, int $health, float $attack, int $defense, int $potions,)
    {
        parent::__construct($name, $health, $attack, $defense);
        $this->potions = $potions;
        $this->gold = 0;
        $this->level = 1;
        $this->experience = 0;
        $this->experienceToLevelUp = 100;
    }

    public function gainExperience(int $amount): void
    {
        $this->experience += $amount;
        if ($this->experience >= $this->experienceToLevelUp) {
            $this->levelUp();
        }
    }

    private function levelUp(): void // TODO: если experience >= level * 100 - исправить
    {
        $this->level++;
        $this->experience -= $this->experienceToLevelUp;
        $this->experienceToLevelUp = (int)($this->experienceToLevelUp * 1.5);
        // Increase stats on level up
        $this->maxHealth += 20;
        $this->health = $this->maxHealth; // Restore health on level up
        $this->attack += 5;
        $this->defense++; // defense += 2
    }

    public function getInfo(): string
    {
        return parent::getInfo() . ", Level: {$this->level}, Experience: {$this->experience}/{$this->experienceToLevelUp}"; // $this->level * 100
    }
    
    public function usePotion(): void
    {
        if ($this->potions > 0) {
            $this->potions--;
            $this->health += 50; // Example: restore 50 health
        }
    }
    
    private function addGold(int $amount): void
    {
        $this->gold += $amount;
    }
}
