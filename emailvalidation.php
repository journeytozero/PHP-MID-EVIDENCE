<?php
// Initialize a variable to hold error or success messages
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the email value from form submission
    $email = $_POST['email'];

    // Check if email is valid and has a valid format
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Extract the part before '@' symbol
        $localPart = explode('@', $email)[0];

        // Check if the local part of the email has between 4 and 8 characters
        if (strlen($localPart) >= 4 && strlen($localPart) <= 8) {
            $message = "<p style='color: green;'>Email is valid and submitted successfully!</p>";
        } else {
            $message = "<p style='color: red;'>The part before '@' should be between 4 to 8 characters long.</p>";
        }
    } else {
        $message = "<p style='color: red;'>Please enter a valid email address.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Validation Form</title>
</head>
<body>
    <h2>Email Validation Form</h2>

    <!-- Display validation message if any -->
    <?php echo $message; ?>

    <form method="POST" action="">
        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" required>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
