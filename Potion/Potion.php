<?php
abstract class Potion // DO: добавить стоимость
{
    private string $name;
    private int $healthRestore;
    private float $price;
    public function __construct(string $name, int $healthRestore, float $price)
    {
        $this->name = $name;
        $this->healthRestore = $healthRestore;
        $this->price = $price;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getHealthRestore(): int
    {
        return $this->healthRestore;
    }

    public function getPrice(): float
    {
        return $this->price;
    }
}
