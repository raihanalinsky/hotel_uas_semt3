<?php


class UserController
{
    public function __construct(private UserService $userService) {}

    public function index()
    {
        $data = $this->userService->getUserByUsername($_SESSION["username"]);
        require_once "../app/views/users/index.php";
    }

    public function updateProfile()
    {
        $data = $this->userService->getUserByUsername($_SESSION["username"]);

        require_once "../app/views/users/update.php";
    }
}
