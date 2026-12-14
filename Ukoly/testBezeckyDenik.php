<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Běžecký deník – Varianta A</title>
</head>
<body>
<?php
$minutes = [25, 50, 19, 65, 40, 20, 75];

$minutes[] = 35; // Přidání osmého prvku do pole
<p>(count())
</p>
echo // Základní údaje
echo "<h2>Základní údaje</h2>"
echo "<p>První trénink: " . count($minutes) . "</p>";
echo "<p>Poslední trénink: " . $minutes[count($minutes) - 1] . "</p>";
echo "<p>Celkový počet tréninků: " . count($minutes) . "</p>";

echo // tabulka tréninků
echo "<h2>Tabulka tréninků</h2>";
echo "<table>";
echo "<tr><th>Datum</th><th>Trvání (min)</th></tr>";

for ($i = 0; $i < count($minutes); $i++) {
    echo "<tr><td>" . ($i + 1) . "</td><td>" . $minutes[$i] . "</td></tr>";
}

echo "</table>";
echo "Border1px solid black; border-collapse: collapse; padding: 5px;";

echo // Statistika tréninků
echo "<h2>Statistika treninků</h2>";
Statistika tréninků: <br>";
foreach ($minutes as $training) {
    echo "Trénink: " . $training . " minut<br>";
}
Plnění maxima (<progress value="..." max="75"></progress>)
<ul>echo "<h2>Zpětný výpis tréninků</h2>";</ul>
<ul>echo "<p>Celkový počet tréninků: " . count($minutes) . "</p>";</ul>
<ul>echo "<p>Nejdelší trénink: "</p>"; for ($i = 0; $i < count($minutes); $i++) {</ul>
    if ($minutes[$i] == max($minutes)) {
        echo "<p>Nejdelší trénink: " . $minutes[$i] . " minut</p>";
        break;
    }
}
echo "<p>Nejkratší trénink: "</p>"; for ($i = 0; $i < count($minutes); $i++) {
    if ($minutes[$i] == min($minutes)) {
        echo "<p>Nejkratší trénink: " . $minutes[$i] . " minut</p>";
        break;
    }
}
echo "<p>Průměrná délka tréninku: "</p>"
for ($i = 0; $i < count($minutes); $i++) {
    $sum += $minutes[$i];
}
?>

echo // Zpětný výpis tréninků
echo "<h2>Zpětný výpis tréninků</h2>";
while ($minutes) {
    $lastTraining = array_pop($minutes);
    echo "<p>Trénink: /" . $lastTraining . " minut</p>";

}






</body>
</html>

<table>
<thead><tr><th>
<tbody><tr><td>
<tfoot>echo "<tr><td colspan='4'>";