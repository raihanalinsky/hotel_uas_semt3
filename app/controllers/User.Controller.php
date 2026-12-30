<?php


class UserController
{
    public function __construct(private UserService $userService) {}

    public function index()
    {
        $data_users = $this->userService->getAllUsers() ?? [];
        require_once "../app/views/users/index.php";
    }

    public function updateProfile()
    {
        $data = $this->userService->getUserByUsername($_SESSION["username"]);

        require_once "../app/views/profile/update.php";
    }
    public function myProfile()
    {
        $data = $this->userService->getUserByUsername($_SESSION["username"]);
        require_once "../app/views/profile/index.php";
    }
}
