<?php

ini_set('memory_limit', '4G');

function _display(int $part): void
{
    global $argv;
    $day = substr(basename($argv[0]), 0, 2);

    memory_reset_peak_usage();

    $input =
    $startTs = hrtime(true);
    $func = 'part' . $part;

    echo "== Day $day part $part ==" . PHP_EOL;
    echo 'Result: ' . $func(input(rtrim(file_get_contents(__DIR__ . "/inputs/$day.txt")))) . PHP_EOL;
    $totaltime = (hrtime(true) - $startTs);
    echo 'Time  : ' . sprintf('%.6f', $totaltime / 1e+9) . ' s (' . formatHrtime($totaltime) . ')' . PHP_EOL;
    echo 'Memory: ' . sprintf('%.5f', (memory_get_peak_usage() / 1024 ** 2)) . ' MB' . PHP_EOL;
    echo PHP_EOL;
}

function formatHrtime(int $hrtimeDiff) {
    
        // Convert to seconds for calculation
        $seconds = $hrtimeDiff / 1e9;
        
        $units = ['s', 'ms', 'μs', 'ns'];
        
        // Handle zero or negative values
        if ($seconds <= 0) {
            return '0.00 ns';
        }

        // Check for minutes first (special case)
        if ($seconds >= 60) {
            $minutes = $seconds / 60;
            return number_format($minutes, 2) . ' min';
        }
        
        // Use logarithm to determine the appropriate unit
        $magnitude = floor(log10($seconds) / 3);
        
        // Convert to index in our units array (0=s, 1=ms, 2=μs, 3=ns)
        $index = min(max(0, -$magnitude), 3);
        
        // Calculate the divisor based on the unit index
        $divisor = pow(10, -3 * $index);
        
        // Apply the divisor to convert to the appropriate unit
        $value = $seconds / $divisor;
        
        return number_format($value, 2) . ' ' . $units[$index];
}


/** @uses part1 */
_display(1);
/** @uses part2 */
_display(2);

