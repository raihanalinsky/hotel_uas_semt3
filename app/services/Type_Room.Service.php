<?php


class TypeRoomService
{
    public function __construct(private TypeRoomModel $typeRoomModel) {}

    public function getAllCategory()
    {
        return $this->typeRoomModel->allCategory() ?? [];
    }

    public function addCategory(string $type_name, string $description, string $price, string $capacity)
    {
        if ($type_name === "" || $price <= 0 || $capacity <= 0) {
            return ["status" => "error", "message" => "Semua Kolom wajib diisi!"];
        }

        if ($this->typeRoomModel->checkTypeName($type_name)) {
            return ["status" => "error", "message" => "Nama Tipe Kamar Sudah ada!"];
        }

        $cek = $this->typeRoomModel->addCategory($type_name, $description, $price, $capacity);

        if ($cek) {
            return ["status" => "success", "message" => "Berhasil Menambahkan Tipe Kamar!"];
        }
        return ["status" => "error", "message" => "Gagal Menambahkan Tipe Kamar!"];
    }

    public function findTypeById(string $id)
    {
        if (empty($id)) {
            return ["status" => "error", "message" => "ID Kamar Tidak Boleh Kosong!", "data" => []];
        }

        $data = $this->typeRoomModel->findTypeRoomById($id);

        if ($data == null) {
            return ["status" => "error", "message" => "ID Kamar Tidak Ditemukan!", "data" => []];
        }
        return ["status" => "success", "message" => "Berhasil Menemukan Kamar", "data" => $data];
    }

    public function updateTypeRoom(string $type_name, string $des, int $price, int $capacity, int $id)
    {
        if (empty($type_name) || empty($des) || empty($price) || empty($capacity) || empty($id)) {
            return ["status" => "error", "message" => "Semua Kolom Wajib Diisi!"];
        }
        if ($capacity <= 0 || $price <= 0) {
            return ["status" => "error", "message" => "Kapasitas atau harga harus lebih dari 0"];
        }

        $cek = $this->typeRoomModel->checkTypeName($type_name, $id);
        if ($cek) {
            return ["status" => "error", "message" => "Nama Tipe Kamar sudah ada!"];
        }
        $result = $this->typeRoomModel->updateTypeRoomById($type_name, $des, $price, $capacity, $id);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil Update Tipe Kamar"];
        }
        return ["status" => "error", "message" => "Gagal Update Tipe Kamar"];
    }

    public function deleteTypeRoom(int $id)
    {
        if (empty($id)) {
            return ["status" => "error", "message" => "ID Tipe Kamar Tidak boleh kosong"];
        }
        try {
            $result = $this->typeRoomModel->deleteTypeRoomById($id);
            if ($result) {
                return ["status" => "success", "message" => "Berhasil Menghapus tipe kamar"];
            }
            return ["status" => "error", "message" => "Gagal Menghapus tipe kamar"];
        } catch (Throwable $e) {
            return ["status" => "error", "message" => "Gagal Menghapus tipe kamar karena sedang digunakan oleh data lain"];
        }
    }
}
