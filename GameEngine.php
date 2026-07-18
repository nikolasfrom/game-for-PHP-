<?php

class GameEngine
{
    private Shop $shop;

    public function __construct()
    {
        $this->shop = new Shop;
    }





    public function getHero(int $heroChoice): ?Hero
    {

        return match ($heroChoice) { // DO: сделать вот так
            1 => new Warrior(),
            2 => new Mage(),
            3 => new Rogue(),
            default => null,
        };
    }
    // DO: showMenu() - сделать функцию с меню






    public function getChoice(): int
    {
        echo "Welcome to the game!\n";
        echo "Choose your hero:\n";
        echo "1. Warrior\n";
        echo "2. Mage\n";
        echo "3. Rogue\n";
        $heroChoice = (int)readline("Enter the number of your choice: ");

        return $heroChoice;
    }

    public function showMenu(): void // DO: переписать нормально
    {
        $heroChoice = $this->getChoice();

        $hero = $this->getHero($heroChoice);


        echo "You have chosen: " . $hero->getCard() . "\n";

        while (true) {
            $monster = $this->generagateMonster();
            echo "A wild " . $monster->getCard() . " appears!\n";

            while ($hero->isAlive() && $monster->isAlive()) {
                echo "Your turn! Choose an action:\n";
                echo "1. Attack\n";
                echo "2. Use Potion\n";
                echo "3. Use escape\n";
                echo "4. Go to Shop\n"; // DO: добавить пункт с монеткой
                $actionChoice = (int)readline("Enter the number of your action: ");

                switch ($actionChoice) {
                    case 1:
                        echo 'hero' . $hero->attack($monster) . '\n';
                        break;
                    case 2:
                        $hero->usePotion(); // DO: добавить разные виды зелья с разным эффектом (3 штуки)
                        break;
                    case 3:
                        echo "You have chosen to escape.\n";
                        if ($hero->getescape()) {
                            echo "You successfully escaped!\n";
                            break;
                        } else {
                            echo "You failed to escape!\n";
                        }
                    case 4:
                        $this->shop->displayPotions();
                        $hero->buy();
                        break;


                    default:
                        echo "Invalid action. You lose your turn.\n";
                        break;
                }

                if ($monster->isAlive()) {
                    echo "Monster:" . $monster->attack($hero) . "\n";
                }
                if ($hero->isAlive() == true && $monster->isAlive() == false) {
                    $hero->addGold($monster->getGoldReward());
                    $hero->gainExperience($monster->getExperienceReward());
                    echo "your win !!!";
                    $monster->getInfo();
                } elseif ($hero->isAlive() == false && $monster->isAlive() == true) {
                    echo "Your Lose ";
                }
            }


            echo "1. game exit";
            echo "2. contiuno\n";
            $gameSession = (int)readline('number :');
            if ($gameSession == 1) {
                break;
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
