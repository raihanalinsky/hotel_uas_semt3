<?php

$connect = new mysqli("localhost", "root", "", "db_mercure_tangerang");

if ($connect->connect_error){
    error_log($connect->connect_error);
    die("Gagal Terhubung Ke Database");
}
$connect->set_charset("utf8mb4");
