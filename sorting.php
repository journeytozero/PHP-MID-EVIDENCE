<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numbers = $_POST['numbers'];

    // Split and convert to integers
    $numArray = array_map('trim', explode(',', $numbers));
    $numArray = array_map('intval', $numArray);

    // Bubble sort (ascending)
    $n = count($numArray);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($numArray[$j] > $numArray[$j + 1]) {
                // Swap
                $temp = $numArray[$j];
                $numArray[$j] = $numArray[$j + 1];
                $numArray[$j + 1] = $temp;
            }
        }
    }

    echo "<h3>Sorted Numbers (Ascending):</h3>";
    echo implode(', ', $numArray);
}
?>

<!-- HTML Form -->
<form method="post">
    <label>Enter number:</label><br>
    <input type="text" name="numbers" placeholder="" required>
    <br><br>
    <input type="submit" value="Sort">
</form>
