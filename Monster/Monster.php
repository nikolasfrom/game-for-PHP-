<?php
abstract class Monster extends Character
{

    private int $experienceReward;
    private int $goldReward;

    public function __construct(
        string $name,
        int $health,
        float $attack,
        int $defense,
        int $experienceReward,
        int $goldReward
    ) {
        parent::__construct($name, $health, $attack, $defense);
        $this->experienceReward = $experienceReward;
        $this->goldReward = $goldReward;
    }

    public function getInfo(): string
    {
        return parent::getInfo() . "Experience Reward: {$this->experienceReward}, Gold Reward: {$this->goldReward}";
    }

    public function getExperienceReward(): int
    {
        return $this->experienceReward;
    }

    public function getGoldReward(): int
    {
        return $this->goldReward;
    }
    abstract public function getCard(): string;
}
