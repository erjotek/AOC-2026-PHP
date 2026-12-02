<?php

function input($input)
{
    return str_split($input);
}

function steps($input): mixed
{
    $colors = str_split('roygbv');
    $l = count($colors);
    $colors = array_flip($colors);

    $pos = 0;
    $steps = 0;

    foreach ($input as $next) {
        $nextpos = $colors[$next];

        if ($pos == $nextpos) {
            $steps += $l;
        }

        if ($nextpos > $pos) {
            $steps += $nextpos - $pos;
            $pos = $nextpos;
        }

        if ($nextpos < $pos) {
            $steps += $nextpos + $l - $pos;
            $pos = $nextpos;
        }

    }
    return $steps;
}

function part1($input)
{
    $steps = steps($input);

    return $steps; // 3681
}


function part2($input)
{

    $reps = array_count_values($input);

    $newinput = '';
    foreach (['r', 'v', 'b', 'g', 'y', 'o'] as $x) {
        if (isset($reps[$x])) {
            $newinput .= str_repeat($x, $reps[$x]);
        }
    }

    return steps(str_split($newinput)); // 5935
}

include __DIR__ . '/template.php';
