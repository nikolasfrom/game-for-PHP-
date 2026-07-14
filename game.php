<?php

class Game
{
    private Hero $Warrior;
    private Hero $Mage;
    private Hero $Rogue;
    private Monster $Goblin;
    private Monster $Orc;
    private Monster $Skeleton;
    private array $heroes;
    private array $monsters;
    private function __construct()
    {
        $this->Warrior = new Hero("Warrior", 120, 20.0, 8, 2); // TODO: сделать отдельный класс для Warrior
        $this->Mage = new Mage("Mage", 75, 30.0, 2, 4);
        $this->Rogue = new Rouge("Rogue", 90, 25.0, 4, 3);

        $this->Goblin = new Monster("Goblin", 50, 10.0, 2, 1, 20, 10);
        $this->Orc = new Monster("Orc", 80, 12.0, 3, 2, 40, 20);
        $this->Skeleton = new Monster("Skeleton", 60, 11.0, 2, 1, 30, 15);

        $this->heroes = [$this->Warrior, $this->Mage, $this->Rogue];
        $this->monsters = [$this->Goblin, $this->Orc, $this->Skeleton];
    }
    private function getRandomMonster(): Monster
    {
        return $this->monsters[array_rand($this->monsters)];
    }
    public function start(): void
    {
        echo "Welcome to the game!\n";
        echo "Choose your hero:\n";
        foreach ($this->heroes as $index => $hero) {
            echo ($index + 1) . ". " . $hero->getInfo() . "\n";
        }
        $heroChoice = (int)readline("Enter the number of your choice: ") - 1;
        if (!isset($this->heroes[$heroChoice])) {
            echo "Invalid choice. Exiting game.\n";
            return;
        }
        $selectedHero = $this->heroes[$heroChoice];
        echo "You have chosen: " . $selectedHero->getInfo() . "\n";

        while (true) {
            $monster = $this->getRandomMonster();
            echo "A wild " . $monster->getInfo() . " appears!\n";

            while ($selectedHero->isAlive() && $monster->isAlive()) {
                echo "Your turn! Choose an action:\n";
                echo "1. Attack\n";
                echo "2. Use Potion\n"; // TODO: добавить пункт с монеткой
                $actionChoice = (int)readline("Enter the number of your action: ");

                switch ($actionChoice) {
                    case 1:
                        $selectedHero->attack($monster);
                        break;
                    case 2:
                        $selectedHero->usePotion(); // TODO: добавить разные виды зелья с разным эффектом (3 штуки)
                        break;
                    default:
                        echo "Invalid action. You lose your turn.\n";
                        break;
                }

                if ($monster->isAlive()) {
                    $monster->attack($selectedHero);
                }

                // TODO: добавить вывод информации о текущем состоянии героя и монстра после каждого хода
            }

            if ($selectedHero->isAlive()) {
                echo "You defeated the " . $monster->getInfo() . "!\n";
                $selectedHero->gainExperience($monster->getExperienceReward());
                $selectedHero->addGold($monster->getGoldReward());
            } else {
                echo "You were defeated by the " . $monster->getInfo() . ". Game over.\n";
                break;
            }
        }
    }

    // TODO: showMenu() - сделать функцию с меню

    // TODO: generagateMonster(): Monster - сделать функцию генерации монстра с рандомными параметрами
    // TODO: getHero(Hero::class)
}
