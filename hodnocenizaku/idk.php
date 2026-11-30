<?php

$points = [18, 24, 12, 30, 27, 9, 21, 15];

// ČÁST A 

echo "<h2>Část A – Základní údaje</h2>";

$points[] = 24;

echo "Celkový počet žáků: " . count($points) . "<br>";
echo "První výsledek: " . $points[0] . " bodů<br>";
echo "Poslední výsledek: " . $points[count($points) - 1] . " bodů<br>";

// ČÁST B 

echo "<h2>Část B – Seznam výsledků</h2>";

echo "<ol>";

foreach ($points as $point) {
    echo "<li>" . $point . " bodů</li>";
}

echo "</ol>";


// ČÁST C 

echo "<h2>Část C – Součet a průměr</h2>";

$sum = 0;

foreach ($points as $point) {
    $sum += $point;
}

$average = $sum / count($points);

echo "Celkový součet bodů: " . $sum . "<br>";
echo "Průměr bodů: " . round($average, 2);


// ČÁST D 

echo "<h2>Část D – Úspěšnost žáků</h2>";

$passed = 0;
$failed = 0;

foreach ($points as $point) {
    if ($point >= 15) {
        $passed++;
    } else {
        $failed++;
    }
}

echo "Počet žáků, kteří splnili test: " . $passed . "<br>";
echo "Počet žáků, kteří nesplnili test: " . $failed;


// ČÁST E 

echo "<h2>Část E – Výborní a maximum</h2>";

$excellent = 0;
$max = $points[0];

foreach ($points as $point) {

    
    if ($point >= 25) {
        $excellent++;
    }

    
    if ($point > $max) {
        $max = $point;
    }
}

echo "Počet žáků s alespoň 25 body: " . $excellent . "<br>";
echo "Nejvyšší dosažený počet bodů: " . $max;

?>
