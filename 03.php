<?php

function input($input)
{
    $lines = explode("\n", $input);
    $lines = array_filter(array_map(fn($l) => array_filter(str_split($l), fn($x) => $x == '#'), $lines));

    return $lines;
}

function part1($input)
{
    return squeres($input); // 402
}

function part2($input)
{
    return squeres($input, true); // 1929
}

function squeres($input, $part2 = false)
{
    $squeres = 0;
    $size = count($input);

    foreach ($input as $h => $lines) {
        foreach ($lines as $w => $box) {
            for ($hh = $h; $hh <= $size; $hh++) {
                if (!isset($input[$hh])) {
                    continue;
                }

                for ($ww = $w; $ww <= $size; $ww++) {
                    if (!isset($input[$hh][$ww])) {
                        continue;
                    }

                    if ($h == $hh && $w == $ww) {
                        continue;
                    }

                    $mh = abs($hh - $h);
                    $mw = abs($ww - $w);

                    if ($mw <= 0) {
                        continue;
                    }

                    if (isset($input[$hh + $mw][$ww - $mh]) && isset($input[$h + $mw][$w - $mh])) {
                        if ($part2 || $mh == 0) {
                            $squeres++;
                        }
                    }
                }
            }
        }
    }
    return $squeres;
}

include __DIR__ . '/template.php';
