<?php
include_once "controller/BarangController.php";
$controller = new BarangController();
$data = $controller->model->getAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
        }
        .container {
            width: 80%;
            margin: auto;
            background: white;
            padding: 20px;
            margin-top: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        a.btn {
            padding: 8px 12px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        a.edit { color: orange; }
        a.delete { color: red; }
    </style>
</head>
<body>

<div class="container">
    <h2>📦 Data Barang</h2>

    <a href="views/tambah.php" class="btn">+ Tambah Barang</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($row = $data->fetch_assoc()) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td>Rp <?= number_format($row['harga']); ?></td>
            <td><?= $row['stok']; ?></td>
            <td>
                <a class="edit" href="views/edit.php?id=<?= $row['id']; ?>">Edit</a> |
                <a class="delete" href="index.php?hapus=<?= $row['id']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>