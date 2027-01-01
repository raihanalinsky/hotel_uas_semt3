<?php
class AuthController
{
    public function __construct(private AuthService $authServices) {}

    public function index()
    {
        require_once "../app/views/auth/login.php";
        exit;
    }

    public function login()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=login");
            exit;
        }


        $username = $_POST["username"];
        $password = $_POST["password"];

        $user = $this->authServices->login($username, $password);
        if (!$user) {
            $_SESSION["status"] = "error";
            $_SESSION["message"] = "Username atau Password salah!";
            header("Location: index.php?page=login");
            exit;
        }
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["status"] = "success";
        $_SESSION["message"] = "Selamat datang di Sistem Reservasi Hotel Mercure Tangerang";

        header("Location: index.php?page=dashboard");
        exit;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}
