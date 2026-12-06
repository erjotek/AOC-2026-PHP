<?php

function input($input)
{
    $lines = explode("\n", $input);

    return $lines;
}

function part1($input)
{
    $sum = 0;
    foreach ($input as $line) {
        $sum += calcBar($line);
    }

    return $sum; // 8132
}

function part2($input)
{
    return calcBar(implode('', $input)); // 1642

}

function calcBar($a)
{
    $a = str_split($a);

    for ($i = 1; $i < count($a); $i++) {
        $x = array_chunk($a, $i);

        for ($c = 0; $c < $i; $c++) {
            $d = array_diff(array_unique(array_column($x, $c)), ['?']);

            if (count($d) > 1) {
                continue 2;
            }
        }

        return $i;
    }

    return count($a);
}

include __DIR__ . '/template.php';
