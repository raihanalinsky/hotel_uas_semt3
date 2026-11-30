<?php

session_start();

if (!empty($_SESSION["username"])){
    header("Location: pages/login.php");
    exit;
} else{
    header("Location: pages/dashboard.php");
    exit;
}