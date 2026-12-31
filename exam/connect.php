<?php
require __DIR__ . '/config.php';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log($e->getMessage()); // the real error, kept private
    exit('Something went wrong. Please try again.'); // a safe message
}

<!DOCTYPE html>
<html>
<head>

</head>
<body>

    <div>
        <h1>Hotels</h1>
    </div>

    <form action="submit" method="post">
hotel_name: <input type="text" name="name"required>
price: <input type="number" name="price"required>
city_id:<input type="number" name="city_id"required>
<input type="submit">
</form>

?>

</table>

</body>
</html>
