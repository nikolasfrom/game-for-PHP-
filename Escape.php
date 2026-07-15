<?php
function getescape(): bool
{
    $escapeChance = 50; // 50% chance to escape
    $randomNumber = rand(1, 100);
    if ($randomNumber <= $escapeChance) {
        return true;
    }
    return false;
}
