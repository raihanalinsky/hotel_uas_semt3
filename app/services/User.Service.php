<?php

class UserService
{
    public function __construct(private UsersModel $userModel) {}

    public function findUserByUsername(string $username)
    {
        if (empty($username)) {
            return ["status" => "error", "message" => "Username harus diisi!", "data" => null];
        }
        $result = $this->userModel->findByUsername($username);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil menemukan user", "data" => $result];
        }
        return ["status" => "error", "message" => "Tidak menemukan user", "data" => null];
    }
    public function findUserById(int $id)
    {
        if (empty($id)) {
            return ["status" => "error", "message" => "ID harus diisi!", "data" => null];
        }
        $result = $this->userModel->findById($id);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil menemukan user", "data" => $result];
        }
        return ["status" => "error", "message" => "Tidak menemukan user", "data" => null];
    }

    public function getAllUsers()
    {
        return $this->userModel->getAllUsers() ?? [];
    }

    public function addUser(string $full_name, string $username, string $password, string $role)
    {
        if (empty($full_name) || empty($username) || empty($password) || empty($role)) {
            return ["status" => "error", "message" => "Semua kolom wajib diisi!"];
        }

        if (preg_match('/\s/', $username)) {
            return ["status" => "error", "message" => "Username tidak boleh mengandung spasi / tab / enter!"];
        }

        if (preg_match('/\s/', $password)) {
            return ["status" => "error", "message" => "Password tidak boleh mengandung spasi / tab / enter!"];
        }

        if (strlen($password) <= 5) {
            return ["status" => "error", "message" => "Password minimal lebih dari 6 huruf!"];
        }

        $cek = $this->userModel->findByUsername($username);
        if ($cek) {
            return ["status" => "error", "message" => "Username sudah digunakan!"];
        }

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $result = $this->userModel->addUser($full_name, $username, $password_hash, $role);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil menambahkan akun user!"];
        }
        return ["status" => "error", "message" => "Gagal menambahkan akun user!"];
    }

    public function updateUser(string $full_name, string $username, ?string $password = null, string $role, int $user_id)
    {
        if (empty($full_name) || empty($username) || empty($role) || $user_id <= 0 || empty($user_id)) {
            return ["status" => "error", "message" => "Semua kolom wajib diisi!"];
        }

        if (preg_match('/\s/', $username)) {
            return ["status" => "error", "message" => "Username tidak boleh mengandung spasi / tab / enter!"];
        }

        if ($password != null || $password != "") {
            if (preg_match('/\s/', $password)) {
                return ["status" => "error", "message" => "Password tidak boleh mengandung spasi / tab / enter!"];
            }

            if (strlen($password) < 6) {
                return ["status" => "error", "message" => "Password minimal lebih dari 6 huruf!"];
            }
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
        } else {
            $password_hash = null;
        }

        $cek = $this->userModel->findByUsername($username, $user_id);
        if ($cek) {
            return ["status" => "error", "message" => "Username sudah digunakan silahkan gunakan yang lain!"];
        }


        $result = $this->userModel->updateUser($full_name, $username, $password_hash, $role, $user_id);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil edit akun user!"];
        }
        return ["status" => "error", "message" => "Gagal edit akun user!"];
    }

    public function deleteUserById(int $user_id)
    {
        if (empty($user_id) || $user_id <= 0) {
            return ["status" => "error", "message" => "User id tidak valid!"];
        }
        $result = $this->userModel->deleteUserById($user_id);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil menghapus akun user!"];
        }
        return ["status" => "success", "message" => "Gagal menghapus akun user!"];
    }
}
