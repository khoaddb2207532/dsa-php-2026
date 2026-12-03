<?php
function bubbleSort(array $arr): array {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        $swapped = false;
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {
                [$arr[$j], $arr[$j + 1]] = [$arr[$j + 1], $arr[$j]];
                $swapped = true;
            }
        }
        if (!$swapped) break;
    }
    return $arr;
}

$data = [64, 34, 25, 12, 22, 11, 90];
echo "Truoc: " . implode(", ", $data) . PHP_EOL;
echo "Sau:   " . implode(", ", bubbleSort($data)) . PHP_EOL;