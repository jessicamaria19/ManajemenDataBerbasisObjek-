<?php
class Barang {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM barang");
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM barang WHERE id=$id");
    }

    public function create($nama, $harga, $stok) {
        return $this->conn->query(
            "INSERT INTO barang(nama_barang, harga, stok)
             VALUES('$nama','$harga','$stok')"
        );
    }

    public function update($id, $nama, $harga, $stok) {
        return $this->conn->query(
            "UPDATE barang SET 
             nama_barang='$nama',
             harga='$harga',
             stok='$stok'
             WHERE id=$id"
        );
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM barang WHERE id=$id");
    }
}
?>