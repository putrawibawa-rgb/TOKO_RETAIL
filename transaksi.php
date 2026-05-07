<?php
require_once 'config.php';
require_once 'Product.php';

$productObj = new Product($conn);
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['product_id'];
    $qty = $_POST['quantity'];
    $message = $productObj->reduceStock($id, $qty);
}

$products = $productObj->getAllProducts();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Transaksi</title>
</head>
<body>
    <h2>Form Transaksi (Pengurangan Stok)</h2>
    <a href="index.php">Kembali ke Dashboard</a>
    <br><br>
    
    <?php if($message) echo "<b>Status: $message</b><br><br>"; ?>

    <form method="POST">
        <label>Pilih Produk:</label><br>
        <select name="product_id" required>
            <option value="">-- Pilih Barang --</option>
            <?php while($row = $products->fetch_assoc()): ?>
                <option value="<?= $row['id']; ?>">
                    <?= $row['name']; ?> (Stok: <?= $row['stock']; ?>)
                </option>
            <?php endwhile; ?>
        </select>
        <br><br>

        <label>Jumlah Terjual:</label><br>
        <input type="number" name="quantity" required>
        <br><br>

        <button type="submit">Simpan Transaksi</button>
    </form>
</body>
</html>