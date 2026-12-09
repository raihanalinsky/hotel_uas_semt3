<?php

class UsersModel
{
    public function __construct(private mysqli $connect)
    {
        $this->connect = $connect;
    }

    public function findByUsername(string $username): ?array {
        // $stmt = $this->connect->prepare("SELECT r.role_name, u.user_id, u.full_name, u.username, u.password, u.email, u.phone FROM users u JOIN roles r on r.role_id = u.role_id WHERE username = ?;");

        $stmt = $this->connect->prepare("SELECT user_id, full_name, username, password, role FROM users WHERE username = ?;");

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function getAllUsers(): array{
        $result = $this->connect->query("SELECT r.role_name, u.user_id, u.full_name, u.username, u.email, u.phone FROM users u JOIN roles r on r.role_id = u.role_id;");

        //mengembalikan data array dari hasil query sebelumnya
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }


}