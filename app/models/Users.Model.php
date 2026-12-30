<?php

class UsersModel
{
    public function __construct(private mysqli $connect)
    {
        $this->connect = $connect;
    }

    public function findByUsername(string $username)
    {

        $stmt = $this->connect->prepare("SELECT user_id, full_name, username, password, role, date(created_at) as created_at FROM users WHERE username = ?;");

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function getAllUsers()
    {
        $result = $this->connect->query("SELECT * FROM users;");

        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
