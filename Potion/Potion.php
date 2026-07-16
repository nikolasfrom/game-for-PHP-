<?php
abstract class Potion // TODO: добавить стоимость
{
    private string $name;
    private int $healthRestore;

    public function __construct(string $name, int $healthRestore)
    {
        $this->name = $name;
        $this->healthRestore = $healthRestore;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getHealthRestore(): int
    {
        return $this->healthRestore;
    }
}
