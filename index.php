<?php

require_once 'config.php';
require_once 'Product.php';

$productObj = new Product($conn);

$products = $productObj->getAllProducts();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Inventaris Toko Retail</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .warning { color: red; font-weight: bold; }
        .safe { color: green; }
        .nav { margin-bottom: 20px; }
        .btn { padding: 8px 12px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>

    <h1>Dashboard Inventaris</h1>

    <div class="nav">
        <a href="tambah_stok.php" class="btn"> + Tambah Produk Baru</a>
        <a href="transaksi.php" class="btn" style="background: #e67e22;"> 🛒 Input Transaksi</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($products->num_rows > 0): ?>
                <?php while($row = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= $row['name']; ?></td>
                        <td><?= $row['category']; ?></td>
                        <td>Rp <?= number_format($row['price'], 0, ',', '.'); ?></td>
                        <td><?= $row['stock']; ?></td>
                        <td>
                            <?php 
                            
                            $status = $productObj->checkLowStock($row['stock']);
                            if ($status == "Stok Menipis") {
                                echo "<span class='warning'>⚠️ Stok Menipis</span>";
                            } else {
                                echo "<span class='safe'>Normal</span>";
                            }
                            ?>
                        </td>
                        <td>
                            <a href="hapus_produk.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data produk.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>