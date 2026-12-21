<?php

class UserService
{
    public function __construct(private UsersModel $userModel) {}

    public function getUserByUsername(string $username){
        return $this->userModel->findByUsername($username);
    }

    public function getAllUsers(){
        return $this->userModel->getAllUsers();
    }
}
