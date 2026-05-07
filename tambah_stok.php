<?php

require_once 'config.php';
require_once 'Product.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nama     = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $stok     = $_POST['stok'];
    $harga    = $_POST['harga'];

    if ($stok < 0) {
        $message = "Error: Stok tidak boleh negatif!";
    } else {
        
        $productObj = new Product($conn);
        $result = $productObj->createProduct($nama, $kategori, $stok, $harga);
        
        if ($result) {
            $message = "Sukses: Produk berhasil ditambah!";
        } else {
            $message = "Gagal: Ada kesalahan sistem.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>

    <h2>Tambah Produk Baru</h2>

    <?php if ($message != ""): ?>
        <p><strong>Status: <?php echo $message; ?></strong></p>
    <?php endif; ?>

    <form action="" method="POST">
        <p>
            Nama Produk: <br>
            <input type="text" name="nama_produk" required>
        </p>

        <p>
            Kategori: <br>
            <select name="kategori">
                <option value="Laptop">Laptop</option>
                <option value="Smartphone">Smartphone</option>
            </select>
        </p>

        <p>
            Stok: <br>
            <input type="number" name="stok" required>
        </p>

        <p>
            Harga: <br>
            <input type="number" name="harga" required>
        </p>

        <button type="submit">Simpan ke Database</button>
    </form>

    <br>
    <a href="index.php">Kembali ke Dashboard</a>

</body>
</html>