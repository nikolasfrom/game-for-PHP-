<?php
class Mage extends Hero
{
    private int $attackController;
    public function __construct(string $name, int $health, float $attack, int $defense, int $potions)
    {
        parent::__construct($name, $health, $attack, $defense, $potions); // TODO: мы знаем заранее все данные поэтому можем их тут прямо прописать
        $this->attackController = 0;
    }

    #[Override]
    protected function attack(Character $target): void
    {
        $this->attackController++;
        if ($this->attackController === 3) {
            $this->attackController = 0;
            $target->takeDamage($this->attack * 2);
        } else {
            parent::attack($target);
        }
    }
}
