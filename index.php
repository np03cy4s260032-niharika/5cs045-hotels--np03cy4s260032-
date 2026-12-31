<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $hotel_name= trim($_POST['hotel_name']);
    $price= (int) $_POST['price'];

    $sql ="INSERT INTO exam_hotels (hotel_id, hotel_name, price, city_id)
            VALUES (:hotel_id, :hotel_name, :price, :city_id)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':hotel_name' => $hotel_name,
        ':hotel_id' => $hotel_id,
        ':price' => $price,
        ':city_id' => $city_id
    ]);

    header('Location: index.php');
    exit;
}

// Read all hotel
$sql = "SELECT * FROM exam_hotels";
$stmt = $pdo->query($sql);

$hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>hotels</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>hotels</h1>

    <form method="POST">

        <label>hotels:</label>
        <input type="text" name="title" required>

        <label>price:</label>
        <input type="number" name="price" required>

        <label>city_id:</label>
        <input type="number" name="city_id" required>
        <button type="submit">Add hotel</button>

    </form>

    <div class="hotels-container">

        <?php foreach ($hotels as $hotel): ?>

            <div class="card">

                <p>
                    hotel ID:
                    <?php echo htmlspecialchars($hotel['hotel_ID']); ?>
                </p>

                <p>
                    price:
                    <?php echo htmlspecialchars($hotel['price']); ?>
                </p>
                <p>
                    city_id:
                    <?php echo htmlspecialchars($hotel['city_id']); ?>
                </p>


            </div>

        <?php endforeach; ?>

    </div>

</body>
</html>