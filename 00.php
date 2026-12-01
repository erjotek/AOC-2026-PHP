<?php

function input($input)
{
    $input = <<<TEST
TEST;

    $lines = explode("\n", $input);
//    $lines = array_map(fn($l) => str_split($l), $lines);

    return $lines;
}

function part1($input)
{
}

function part2($input)
{
}

include __DIR__ . '/template.php';
