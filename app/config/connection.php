<?php

$connect = new mysqli("sql107.infinityfree.com", "if0_43789415", "Raihanalinsky", "if0_43789415_db_mercure_hotel");
new mysqli();

if ($connect->connect_error){
    error_log($connect->connect_error);
    die("Gagal Terhubung Ke Database");
}
$connect->set_charset("utf8mb4");
