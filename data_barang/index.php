<?php
include_once __DIR__ . "/controller/BarangController.php";
$controller = new BarangController();

if(isset($_GET['hapus'])) {
    $controller->model->delete($_GET['hapus']);
    header("Location: index.php");
}

include_once "views/list.php";
?>