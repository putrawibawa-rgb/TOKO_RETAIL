<?php
class Product {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getAllProducts() {
        $query = "SELECT * FROM products";
        return $this->db->query($query);
    }

    public function createProduct($name, $category, $stock, $price) {
        $name = $this->db->real_escape_string($name);
        
        $sql = "INSERT INTO products (name, category, stock, price) 
                VALUES ('$name', '$category', '$stock', '$price')";
        
        return $this->db->query($sql);
    }

    public function reduceStock($id, $qty) {
        if ($qty <= 0) {
            return "Gagal: Jumlah harus lebih dari nol!";
        }

        $result = $this->db->query("SELECT stock FROM products WHERE id = $id");
        $check = $result->fetch_assoc();

        if ($check['stock'] < $qty) {
            return "Gagal: Stok tidak mencukupi!";
        } 

        $newStock = $check['stock'] - $qty;

        $updateStok = $this->db->query("UPDATE products SET stock = $newStock WHERE id = $id");
        
        $insertTransaksi = $this->db->query("INSERT INTO transactions (product_id, quantity) VALUES ($id, $qty)");
        
        if ($updateStok && $insertTransaksi) {
            return "Berhasil: Transaksi tercatat dan stok diperbarui!";
        } else {
            return "Gagal: Terjadi kesalahan pada sistem database.";
        }
    }

    public function checkLowStock($stock) {
        if ($stock < 5) {
            return "Stok Menipis";
        }
        return "Aman";
    }
}
?>