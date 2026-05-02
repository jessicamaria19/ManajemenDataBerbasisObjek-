<?php

echo __DIR__; 

include_once __DIR__ . "/../config/Database.php";
include_once __DIR__ . "/../models/Barang.php";

class BarangController {

    public $model;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();

        $this->model = new Barang($db);
    }
}
?>