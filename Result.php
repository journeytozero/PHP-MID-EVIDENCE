<?php

// Show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);


class Result
{
	public $id;
	public $batch;
	public function __construct($id, $batch)
	{
		$this->id = $id;
		$this->batch = $batch;
		$this->showResult();
	}
	public function showResult()
	{
		//'result.txt' in read mode
		$file = fopen('result.txt', 'r');
		$found = false;

		// Read file line by line
		while (!feof($file)) {
			$data = fgets($file);
			$marks = explode("=", trim($data));

			// Check if the line has at least 3 parts and ID matches
			if (count($marks) >= 3 && $this->id == $marks[0]) {
				echo "<strong>Name: </strong>{$marks[1]} <br><strong> ID: </strong>{$this->id}<br> <strong> Batch:</strong> {$this->batch}<br> {$marks[1]} has got {$marks[2]} marks.<br>";
				$found = true;
				break; 
			}
		}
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
	if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['id'])) {
		$id = trim($_POST['id']);
		$batch = 64;
		$result = new Result($id, $batch);
	}
	?>

</body>


</html>
