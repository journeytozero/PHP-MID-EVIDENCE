<?php

// Show all errors helpful for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define a class named 'Result'
class Result
{
	// Class variables
	public $id;
	public $batch;

	// Constructor function - runs automatically when object is created
	public function __construct($id, $batch)
	{
		// Assign the values to object properties
		$this->id = $id;
		$this->batch = $batch;

		// Call the function to display the result
		$this->showResult();
	}

	// Function to read and display result from the file
	public function showResult()
	{
		// Open the file 'result.txt' in read mode
		$file = fopen('result.txt', 'r');

		// Variable to track if result is found
		$found = false;

		// Read file line by line until end of file
		while (!feof($file)) {
			// Read a single line
			$data = fgets($file);
			$marks = explode("=", trim($data));

			// Check if the line has at least 3 parts and ID matches
			if (count($marks) >= 3 && $this->id == $marks[0]) {
				echo "<strong>Name: </strong>{$marks[1]} <br><strong> ID: </strong>{$this->id}<br> <strong> Batch:</strong> {$this->batch}<br> {$marks[1]} has got {$marks[2]} marks.<br>";
				$found = true;
				break; 
			}
		}

		// Close the file
		fclose($file);

		
		if (!$found) {
			echo "Result not found for ID: {$this->id}";
		}
	}
}
?>

<!DOCTYPE html>
<html>

<head>
	<title>Student Result</title>
</head>

<body>

	
	<form method="post" action="">
		Enter ID: <input type="text" name="id"><br><br>
		<input type="submit" name="submit" value="Show Result">
	</form>

	<?php
	// This  runs when form is submitted 
	if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['id'])) {
		// Get the ID entered by user
		$id = trim($_POST['id']);

		// Assign batch number (can be made dynamic if needed)
		$batch = 64;

		// Create an object of the Result class
		$result = new Result($id, $batch);
	}
	?>

</body>

</html>