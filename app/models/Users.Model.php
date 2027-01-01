<?php

class UsersModel
{
    public function __construct(private mysqli $connect)
    {
        $this->connect = $connect;
    }

    public function findByUsername(string $username, ?int $user_id = null)
    {
        if ($user_id != null) {
            $stmt = $this->connect->prepare("SELECT user_id, full_name, username, password, role, date(created_at) as created_at FROM users WHERE username = ? and user_id != ?;");

            $stmt->bind_param("si", $username, $user_id);
        } else {
            $stmt = $this->connect->prepare("SELECT user_id, full_name, username, password, role, date(created_at) as created_at FROM users WHERE username = ?;");

            $stmt->bind_param("s", $username);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }
    public function findById(int $id)
    {

        $stmt = $this->connect->prepare("SELECT user_id, full_name, username, password, role, date(created_at) as created_at FROM users WHERE user_id = ?;");

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function getAllUsers()
    {
        $result = $this->connect->query("SELECT * FROM users;");

        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function addUser(string $full_name, string $username, string $password, string $role)
    {
        $stmt = $this->connect->prepare("INSERT INTO users (full_name, username, password, role) VALUES (?,?,?,?;");

        $stmt->bind_param("ssss", $full_name, $username, $password, $role);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    public function updateUser(string $full_name, string $username, ?string $password = null, string $role, int $user_id)
    {
        if ($password != null) {

            $stmt = $this->connect->prepare("UPDATE users SET full_name = ?, username = ?, password = ?, role = ? WHERE user_id = ?;");

            $stmt->bind_param("ssssi", $full_name, $username, $password, $role, $user_id);
        } else {

            $stmt = $this->connect->prepare("UPDATE users SET full_name = ?, username = ?, role = ? WHERE user_id = ?;");

            $stmt->bind_param("sssi", $full_name, $username, $role, $user_id);
        }
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function deleteUserById(int $user_id)
    {
        $stmt = $this->connect->prepare("DELETE FROM users WHERE user_id = ?");

        $stmt->bind_param("i", $user_id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
