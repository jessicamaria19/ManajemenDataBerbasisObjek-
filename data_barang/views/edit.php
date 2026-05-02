<?php
include_once "../controller/BarangController.php";
$controller = new BarangController();

$id = $_GET['id'];
$data = $controller->model->getById($id);
$row = $data->fetch_assoc();

if(isset($_POST['update'])) {
    $controller->model->update(
        $id,
        $_POST['nama'],
        $_POST['harga'],
        $_POST['stok']
    );
    header("Location: ../index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            margin: 0;
        }

        .container {
            width: 400px;
            margin: 80px auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
        }

        input:focus {
            border-color: #4facfe;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #4facfe;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #007bff;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            color: #555;
        }

        .back:hover {
            color: #000;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>✏️ Edit Barang</h2>

        <form method="POST">
            <label>Nama Barang</label>
            <input type="text" name="nama" value="<?= $row['nama_barang']; ?>" required>

            <label>Harga</label>
            <input type="number" name="harga" value="<?= $row['harga']; ?>" required>

            <label>Stok</label>
            <input type="number" name="stok" value="<?= $row['stok']; ?>" required>

            <button type="submit" name="update">Update</button>
        </form>

        <a href="../index.php" class="back">← Kembali</a>
    </div>
</div>

</body>
</html>