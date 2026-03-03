<?php
require 'database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item = $_POST['item'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];


    if ($price < 0 || $qty < 0) {
        die("Error: Price and Quantity must not be negative.");
    }

    $total = $price * $qty;

    $sql = "UPDATE transactions
            SET item = :item,
                price = :price,
                qty = :qty,
                total = :total
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item' => $item,
        ':price' => $price,
        ':qty' => $qty,
        ':total' => $total,
        ':id' => $id
    ]);

    header("Location: read.php");
    exit();
}
?>

<h2>Update Transaction</h2>

<form method="post">
    Item: <input type="text" name="item" value="<?= $data['item'] ?>" required><br><br>
    Price: <input type="number" name="price" step="0.01" value="<?= $data['price'] ?>" required><br><br>
    Quantity: <input type="number" name="qty" value="<?= $data['qty'] ?>" required><br><br>
    <button type="submit">Update</button>
</form>