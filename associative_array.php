<?php
// Associative array: country => capital
$countries = [
    "Bangladesh" => "Dhaka",
    "Pakistan" => "Islamabad",
    "India" => "Delhi",
    "Iran" => "Teheran",
    "Baharain" => "Manwama"
];
?>

<style>
  
  th, td {
    border: none
    
  }
</style>

<h2>Countries and their Capitals</h2>

<table>
  <thead>
    <tr>
      <th>Country Name</th>
      <th>Capital</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($countries as $country => $capital): ?>
      <tr>
        <td><?php echo htmlspecialchars($country); ?></td>
        <td><?php echo htmlspecialchars($capital); ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
