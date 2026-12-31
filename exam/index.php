
<?php
require 'db.php';

$sql = "SELECT * FROM `exam_hotels`;";
$stmt = $conn->query($sql);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exam</title>
</head>
<body>

    <h1>Hotel</h1>

    <form action="insert.php" method="POST">

    	  <label>Hotel_ID:</label>
        <input type="number" name="Hotel_ID"required>

        <label>Hotel_Name:</label>
        <input type="text" name="Hotel_Name"required>

        <lable>Price</label>
        <input type="number" name="price"required>

        <label>City_id:</label>
        <input type="number" name="City_id"required>

        <button type="submit">Submit</button>

</form>
    
</body>
</html>
