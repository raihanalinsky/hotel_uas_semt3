<?php


class UserController
{
    public function __construct(private UserService $userService) {}

    public function index()
    {
        $data_users = $this->userService->getAllUsers() ?? [];
        require_once "../app/views/users/index.php";
    }

    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            header("Location: index.php?page=405");
        }
        $full_name = $_POST["full_name"] ?? "";
        $username = $_POST["username"] ?? "";
        $password = $_POST["password"] ?? "";
        $role = $_POST["role"] ?? "";

        $result = $this->userService->addUser($full_name, $username, $password, $role);
        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];
        header("Location: index.php?page=users");
        exit;
    }

    public function addUser()
    {
        require_once "../app/views/users/create.php";
    }

    public function updateUserView()
    {
        if (isset($_GET["user_id"])) {
            $user_id = $_GET["user_id"] ?? "";
            $result = $this->userService->findUserById($user_id);
            if ($result['status'] != "success") {
                $_SESSION["status"] = $result["status"];
                $_SESSION["message"] = $result["message"];
                header("Location: index.php?page=users");
                exit;
            }

            $_SESSION["data"] = $result['data'];
            header("Location: index.php?page=edit-user");
            exit;
        }

        if (!isset($_SESSION['data'])) {
            header("Location: index.php?page=users");
            exit;
        }

        $data_user = $_SESSION['data'] ?? [];
        require_once "../app/views/users/update.php";
    }

    public function updateUser()
    {
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            header("Location: index.php?page=405");
        }
        $user_id = (int) ($_POST["user_id"]) ?? 0;
        $full_name = $_POST["full_name"] ?? "";
        $username = $_POST["username"] ?? "";
        $password = $_POST["password"] ?? "";
        $role = $_POST["role"] ?? "";

        $result = $this->userService->updateUser($full_name, $username, $password, $role, $user_id);
        if ($_SESSION["user_id"] == $user_id) {
            unset($_SESSION["full_name"], $_SESSION["username"], $_SESSION["user_id"], $_SESSION["role"]);
        }
        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];
        header("Location: index.php?page=users");
        exit;
    }

    public function deleteUser()
    {
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            header("Location: index.php?page=405");
        }
        $user_id = (int) ($_POST["user_id"]) ?? 0;
        $result = $this->userService->deleteUserById($user_id);

        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];

        header("Location: index.php?page=users");
        exit;
    }



    //profile


    public function myProfile()
    {
        $username = $_SESSION["username"] ?? "";
        $result = $this->userService->findUserByUsername($username);
        $data = $result['data'] ?? [];
        require_once "../app/views/profile/index.php";
    }

    public function updateProfileView()
    {
        if (isset($_GET["username"])) {
            unset($_SESSION["data_user"]);
            $username = $_GET["username"];
            $result = $this->userService->findUserByUsername($username);
            if ($result['status'] != "success") {
                $_SESSION["status"] = $result['status'];
                $_SESSION["message"] = $result['message'];
                header("Location: index.php?page=my-profile");
                exit;
            }
            $_SESSION["data_user"] = $result['data'] ?? [];
            header("Location: index.php?page=edit-profile");
            exit;
        }
        $data_user = $_SESSION["data_user"] ?? [];
        require_once "../app/views/profile/update.php";
    }
}
