
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Checker</title>
</head>
<body>
    <h1>Input Your Number</h1>
    <div>
        <form action="" method="post">
            <input type="text" name="number" required>
            <input type="submit" name="submit" value="Submit">
        </form>
    </div>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = intval($_POST['number']);

    function isPrime($n) {
        if ($n <= 1) return false;
        if ($n == 2) return true;
        if ($n % 2 == 0) return false;

        for ($i = 3; $i <= sqrt($n); $i += 2) {
            if ($n % $i == 0) return false;
        }
        return true; 
    }

    if (isPrime($num)) {
        echo "<p>$num is a prime number.</p>";
    } else {
        echo "<p>$num is not a prime number.</p>";
    }
}
?>

