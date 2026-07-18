<?php
spl_autoload_register(function (string $class): void {
    $directories = [__DIR__, __DIR__ . '/hero', __DIR__ . '/Monster', __DIR__ . '/Potion'];
    foreach ($directories as $directory) {
        $file = $directory . '/' . $class . '.php';
        if (is_file($file)) {
            require_once($file);
            return;
        }
    }
});

$game = new GameEngine;
$game->showMenu();
