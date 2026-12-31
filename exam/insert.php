
<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hotel_name = $_POST['name'];
    $hotel_id = $_POST['hotel_id'];
    $price = $_POST['price'];
    $city_id= $_POST['city_id'];

    $sql = "INSERT INTO exam_hotels (hotel_name, hotel_id, price, city_id)
            VALUES (:name, :id, :price, :id)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':hotel_name' => $hotel_name,
        ':hotel_id' => $hotel_id,
        ':price' => $price,
        ':city_id' => $id
    ]);

    header("Location: index.php");
    exit();
}
?>
