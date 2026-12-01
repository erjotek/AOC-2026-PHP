<?php

function input($input)
{
    $lines = explode("\n", $input);

    $count = array_count_values($lines);
    asort($count);

    return $count;
}

function part1($input)
{
    return array_product(array_keys(array_slice($input, -3, null, true))); // 392977760
}

function part2($input)
{
    return array_product(array_keys(array_slice($input, 0, 3, true))); // 93999312
}

include __DIR__ . '/template.php';
