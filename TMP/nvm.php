//3. Úkol A

<?php
$movies = ["Avatar", "Titanic", "Shrek", "Gladiátor"];

// Výpis prvního a posledního filmu
echo "První film: " . $movies[0] . "<br>";
echo "Poslední film: " . $movies[3] . "<br>";

// Přidání pátého filmu
$movies[] = "Harry Potter";

// Počet filmů
echo "Celkový počet filmů: " . count($movies);
?>


// Úkol B
<?php
echo "<ol>";

foreach ($movies as $movie) {
    echo "<li>" . $movie . "</li>";
}

echo "</ol>";
?>


//Úkol C
<?php
$grades = [1, 2, 1, 3, 2, 1, 4];

$sum = 0;

// Výpočet součtu známek
foreach ($grades as $grade) {
    $sum += $grade;
}

// Výpočet průměru
$average = $sum / count($grades);

// Zaokrouhlení na 2 desetinná místa
echo "Průměr známek: " . round($average, 2);
?>


//Úkol D
