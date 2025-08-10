<?php
// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = $_POST['number'];

    $values = preg_split("/[\s,]+/", trim($input));
    $filtered_values = array_filter($values, function($v) {
        return is_numeric($v);
    });
    $numbers = array_map('intval', $filtered_values);

    if (count($numbers) === 0) {
        $result = "Please enter valid numbers.";
    } else {
        // Manually find largest number without using max()
        $largest = null;
        foreach ($numbers as $num) {
            if ($largest === null || $num > $largest) {
                $largest = $num;
            }
        }
        $result = "The largest number is: $largest";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Find the Largest Number</title>
</head>
<body>
    <h1>Enter Your Numbers</h1>
    <form method="post" action="">
        <input type="text" name="number" required />
        <input type="submit" name="button" value="Submit" />
    </form>

    <?php if (isset($result)) : ?>
        <p><strong><?php echo $result; ?></strong></p>
    <?php endif; ?>
</body>
</html>
