<?php
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = trim($_POST['number']);

    // Validate input: check if it’s a non-negative integer
    if (!ctype_digit($input)) {
        $result = "Please enter a valid non-negative integer.";
    } else {
        $num = intval($input);
        $factorial = 1;
        for ($i = 1; $i <= $num; $i++) {
            $factorial *= $i;
        }
        $result = "Factorial of $num is $factorial.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Factorial Calculator (Text Input)</title>
</head>
<body>
    <h1>Factorial Calculator</h1>
    <form method="post" action="">
        <input type="text" name="number"  value="<?php echo isset($_POST['number']) ? htmlspecialchars($_POST['number']) : ''; ?>" />
        <button type="submit">Calculate</button>
    </form>

    <?php if ($result): ?>
        <p><strong><?php echo $result; ?></strong></p>
    <?php endif; ?>
</body>
</html>
