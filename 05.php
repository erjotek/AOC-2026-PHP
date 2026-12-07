<?php

function input($input)
{
    $lines = explode(" ", str_replace(['[', ']'], '', $input));

    return $lines;
}

function part1($input)
{
    return click($input);  //22644
}

function part2($input)
{
    return click($input, true); // 39659180
}

function click($input, $part2 = false)
{
    $visited = [0];
    $numbers = [0];

    $i = 0;
    while (true) {
        $i++;
        $newNumbers = [];
        foreach ($numbers as $number => $count) {
            foreach ($input as $button) {
                $new = button($button, $number);

//                if (!isset($visited[$new]) && $new < 10_000) {
                if (!isset($visited[$new]) && $new < 10_000) {
                    $visited[$new] = 1;
                    $newNumbers[$new] = 1;
                }
            }
        }

        if (empty($newNumbers) || (!$part2 && $i >= 3)) {
            break;
        }

        $numbers = $newNumbers;
    }

    return array_sum(array_keys($visited));
}

function button($war, $number)
{
    if ($war == 'bksp') {
        $number = intdiv($number, 10);
        return (int)$number;
    }

    if ($war == 'oct') {
        $number = decoct($number);
        return (int)$number;
    }

    if (is_numeric($war)) {
        $number .= $war;
        return (int)$number;
    }

    if ($war[0] == '*') {
        $number *= substr($war, 1);
        return (int)$number;
    }

    if ($war[0] == '/') {
        $number = floor($number / substr($war, 1));
        return (int)$number;
    }

    if (str_contains($war, '->')) {
        $war = explode('->', $war);
        $number = str_replace($war[0], $war[1], $number);
        return (int)$number;
    }

    return (int)$number;
}


include __DIR__ . '/template.php';
