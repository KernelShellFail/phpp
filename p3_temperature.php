<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fahrenheit = $_POST["fahrenheit"];
    $celsius = ($fahrenheit - 32) * 5 / 9;
    echo "<h3>Temperature Conversion</h3>";
    echo "Fahrenheit: $fahrenheit °F<br>";
    echo "Celsius: " . round($celsius, 2) . " °C";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fahrenheit to Celsius</title>
</head>
<body>
    <h2>Fahrenheit to Celsius Converter</h2>
    <form method="POST" action="">
        <label>Enter Fahrenheit Temperature:</label>
        <input type="number" name="fahrenheit" required>
        <button type="submit">Convert</button>
    </form>
</body>
</html>