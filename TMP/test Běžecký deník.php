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
echo "<h2>Základní údaje</h2>"
echo "<p>První trénink: " . count($minutes) . "</p>";
echo "<p>Poslední trénink: " . $minutes[count($minutes) - 1] . "</p>";
echo "<p>Celkový počet tréninků: " . count($minutes) . "</p>";

echo "<h2>Tabulka tréninků</h2>";
echo "<table>";
echo "<tr><th>Datum</th><th>Trvání (min)</th></tr>";

for ($i = 0; $i < count($minutes); $i++) {
    echo "<tr><td>" . ($i + 1) . "</td><td>" . $minutes[$i] . "</td></tr>";
}

echo "</table>";


echo "<h2>Statistika treninků</h2>";
Statistika tréninků: <br>";




</body>
</html>

<table>
<thead><tr><th>
<tbody><tr><td>
<tfoot><tr><td colspan='4'>