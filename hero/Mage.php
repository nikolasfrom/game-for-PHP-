<?php
class Mage extends Hero
{
    private float $dmg; // TODO: убрать
    private int $hp; // TODO: убрать
    private int $attackController;
    public function __construct()
    {
        parent::__construct("Mage", 75, 30.0, 2, 4); // DO: мы знаем заранее все данные поэтому можем их тут прямо прописать
        $this->hp = 75;
        $this->dmg = 30.0;
        $this->attackController = 0;
    }

    #[Override]
    public function attack(Character $target): void
    {
        $this->attackController++;
        if ($this->attackController === 3) {
            $this->attackController = 0;
            $target->takeDamage($this->attack * 2);
        } else {
            parent::attack($target);
        }
    }
    public function getCard(int $hp, int $dmg): string
    {
        $mageCards = [
            "+-------------------+
            | HP: {$hp}     DMG: {$dmg}     |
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
