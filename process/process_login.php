<?php

session_start();

require "../config/connection.php";

$username = $_POST["username"];
$password = $_POST["password"];

$query = $connect->prepare("SELECT * FROM users WHERE username =?");
$query->bind_param("s", $username);
$query->execute();
$data = $query->get_result();

$login_status = '';
$message = '';
$redirect = '';

if ($data->num_rows === 1){
    $rows = $data->fetch_assoc();
    if (md5($password) === $rows['password']) {
        $_SESSION['username'] = $rows['username'];
        $_SESSION['name'] = $rows['full_name'];

        $login_status = 'success';
        $message = "Selamat Datang, ". $rows['full_name']."!";
        $redirect = '../pages/dashboard.php';
    } else {
        $login_status = 'error';
        $message = 'Password salah!';
        $redirect = '../pages/login.php';
    }
} else {
    $login_status = 'error';
    $message = 'Username tidak ditemukan!';
    $redirect = '../pages/login.php';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        Swal.fire({
            icon: '<?= $login_status ?>',
            title: '<?= $login_status === "success" ? "Login berhasil" : "Login Gagal" ?>',
            text: '<?= $message ?>',
            confirmButtonText: 'Lanjut'
        }).then(()=>{
            window.location.href='<?= $redirect ?>';
        });
    </script>
</body>

</html>