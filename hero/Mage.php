<?php
class Mage extends Hero
{

    private int $attackController;
    public function __construct()
    {
        parent::__construct("Mage", 75, 30.0, 2, 4); // DO: мы знаем заранее все данные поэтому можем их тут прямо прописать
        $this->attackController = 0;
    }

    #[Override]
    public function attack(Character $target): float
    {
        $this->attackController++;
        if ($this->attackController === 3) {
            $this->attackController = 0;
            return  $target->takeDamage($this->attack * 2);
        } else {
            return  parent::attack($target);
        }
    }
    public function getCard(): string
    {
        $mageCards = [
            "+-------------------+
            | HP: {$this->health}     DMG: {$this->attack}     |
            |                   |
            |       ( * )       |
            |       _|_|_       |
            |      [#_#_#]      |
            |      |/|\|/|      |
            |      `-----'      |
            |                   |
            |  -=[ A.MAGE ]=-   |
            +-------------------+"
        ];
        return $mageCards[0];
    }
}
