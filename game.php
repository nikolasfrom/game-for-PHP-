<?php

class Game
{
    private $shop = new Shop();






    // public function start(): void
    // {
    //     echo "Welcome to the game!\n";
    //     echo "Choose your hero:\n";
    //     foreach ($this->heroes as $index => $hero) {
    //         echo ($index + 1) . ". " . $hero->getInfo() . "\n";
    //     }
    //     $heroChoice = (int)readline("Enter the number of your choice: ") - 1;
    //     if (!isset($this->heroes[$heroChoice])) {
    //         echo "Invalid choice. Exiting game.\n";
    //         return;
    //     }
    //     $selectedHero = $this->heroes[$heroChoice];
    //     echo "You have chosen: " . $selectedHero->getInfo() . "\n";
    //
    //     while (true) {
    //         $monster = $this->getRandomMonster();
    //         echo "A wild " . $monster->getInfo() . " appears!\n";
    //
    //         while ($selectedHero->isAlive() && $monster->isAlive()) {
    //             echo "Your turn! Choose an action:\n";
    //             echo "1. Attack\n";
    //             echo "2. Use Potion\n";
    //             echo "3. Use escape\n"; // DO: добавить пункт с монеткой
    //             $actionChoice = (int)readline("Enter the number of your action: ");
    //
    //             switch ($actionChoice) {
    //                 case 1:
    //                     $selectedHero->attack($monster);
    //                     break;
    //                 case 2:
    //                     $selectedHero->usePotion(); // TODO: добавить разные виды зелья с разным эффектом (3 штуки)
    //                     break;
    //                 default:
    //                     echo "Invalid action. You lose your turn.\n";
    //                     break;
    //             }
    //
    //             if ($monster->isAlive()) {
    //                 $monster->attack($selectedHero);
    //             }
    //
    //             // TODO: добавить вывод информации о текущем состоянии героя и монстра после каждого хода
    //         }
    //
    //         if ($selectedHero->isAlive()) {
    //             echo "You defeated the " . $monster->getInfo() . "!\n";
    //             $selectedHero->gainExperience($monster->getExperienceReward());
    //             $selectedHero->addGold($monster->getGoldReward());
    //         } else {
    //             echo "You were defeated by the " . $monster->getInfo() . ". Game over.\n";
    //             break;
    //         }
    //     }
    // }
    public function getHero(string $heroChoice): ?Hero  
    {
        if ($heroChoice === '1') {
            return new Warrior();
        } elseif ($heroChoice === '2') {
            return new Mage();
        } elseif ($heroChoice === '3') {
            return new Rogue();
        } else {
            return null;
        }

        // return match($heroClass) { // TODO: сделать вот так
        //     Warrior::class => new Warrior(),
        //     Mage::class => new Mage(),
        //     Rogue::class => new Rogue(),
        //     default => null,
        // };

        // TODO: showMenu() - сделать функцию с меню



    }

    private getChoice(): int
    {
         echo "Welcome to the game!\n";
        echo "Choose your hero:\n";
        echo "1. Warrior\n";
        echo "2. Mage\n";
        echo "3. Rogue\n";
        $heroChoice = (int)readline("Enter the number of your choice: ");

        return $heroChoice;
    }

    public function showMenu(): void // TODO: переписать нормально
    {
      $heroChoice = $this->getChoice();

      $hero = $this->getHero($heroChoice);

        // switch ($heroChoice) {
        //     case 1:
        //         $selectedHero = new Warrior();
        //         break;
        //     case 2:
        //         $selectedHero = new Mage();
        //         break;
        //     case 3:
        //         $selectedHero = new Rogue();
        //         break;
        //     default:
        //         echo "Invalid choice. Exiting game.\n";
        //         return;
        // }

        echo "You have chosen: " . $selectedHero->getInfo() . "\n";

        while (true) {
            $monster = $this->generagateMonster();
            echo "A wild " . $monster->getInfo() . " appears!\n";

            while ($selectedHero->isAlive() && $monster->isAlive()) {
                echo "Your turn! Choose an action:\n";
                echo "1. Attack\n";
                echo "2. Use Potion\n";
                echo "3. Use escape\n";
                echo "4. Use Coin\n"; // DO: добавить пункт с монеткой
                $actionChoice = (int)readline("Enter the number of your action: ");

                switch ($actionChoice) {
                    case 1:
                        $selectedHero->attack($monster);
                        break;
                    case 2:
                        $selectedHero->usePotion(); // DO: добавить разные виды зелья с разным эффектом (3 штуки)
                        break;
                    case 3:
                        echo "You have chosen to escape.\n";
                        if (getescape()) {
                            echo "You successfully escaped!\n";
                            break;
                        } else {
                            echo "You failed to escape!\n";
                        }
                    case 4:
                        echo $this->shop->displayPotions() . "\n";
                    default:
                        echo "Invalid action. You lose your turn.\n";
                        break;
                }

                if ($monster->isAlive()) {
                    $monster->attack($selectedHero);
                }
            }
        }
    }
    public function generagateMonster(): Monster         // DO: generagateMonster(): Monster - сделать функцию генерации монстра с рандомными параметрами
    {
        $monsterTypes = [
            new Orc(),
            new Goblin(),
            new Skeleton(),
        ];

        return $monsterTypes[array_rand($monsterTypes)];
    }
}
