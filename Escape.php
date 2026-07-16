<?php
function getescape(): bool // TODO: перенести в класс Game
{
    $escapeChance = 50; // 50% chance to escape
    $randomNumber = rand(1, 100);
    if ($randomNumber <= $escapeChance) {
        return true;
    }
    return false;
}
