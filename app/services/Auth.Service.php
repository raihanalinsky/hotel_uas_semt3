<?php


class AuthService
{
    public function __construct(private UsersModel $usersModel) {}

    public function login(string $username, string $password)
    {
        $user = $this->usersModel->findByUsername($username);

        if ($user === null or $username !== $user["username"]) {
            return null;
        }

        if (password_verify($password, $user["password"])) {
            unset($user["password"]);
            return $user;
        }
    }
}
