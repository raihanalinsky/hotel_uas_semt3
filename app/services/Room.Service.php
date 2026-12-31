<?php

class RoomService
{
    public function __construct(private RoomModel $roomModel) {}

    public function getAllRooms()
    {
        return $this->roomModel->allRooms() ?? [];
    }

    public function getAllRoomsByStatus(string $status)
    {
        return $this->roomModel->getAllRoomsByStatus($status) ?? [];
    }

    public function addRoom(int $room_type_id, string $room_number, string $floor_number, string $room_status)
    {
        if (empty($room_type_id) || empty($room_number) || empty($floor_number) || empty($room_status)) {
            return ["status" => "error", "message" => "Semua kolom wajib diisi!"];
        }

        $cek = $this->roomModel->checkDuplicateRoomNumber($room_number);

        if ($cek) {
            return ["status" => "error", "message" => "Nomor Kamar Sudah ada, gunakan nomor yang lain"];
        }

        $result = $this->roomModel->addRoom($room_type_id, $room_number, $floor_number, $room_status);

        if ($result) {
            return ["status" => "success", "message" => "Berhasil menambahkan kamar"];
        }
        return ["status" => "error", "message" => "Gagal menambahkan kamar"];
    }

    public function updateRoom(int $room_id, int $room_type_id, string $room_number, string $floor_number, string $room_status)
    {
        if (empty($room_id) || empty($room_type_id) || empty($room_number) || empty($floor_number) || empty($room_status)) {
            return ["status" => "error", "message" => "Semua kolom wajib diisi"];
        }

        $cek = $this->roomModel->checkDuplicateRoomNumber($room_number, $room_id);

        if ($cek) {
            return ["status" => "error", "message" => "Nomor kamar sudah ada, gunakan nomor yang lain!"];
        }

        $result = $this->roomModel->updateRoom($room_id, $room_type_id, $room_number, $floor_number, $room_status);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil mengubah data kamar"];
        }
        return ["status" => "error", "message" => "Gagal mengubah data kamar"];
    }

    public function deleteRoomById(int $id)
    {
        if (empty($id)) {
            return ["status" => "error", "message" => "ID Kamar Tidak boleh kosong"];
        }
        try {
            $result = $this->roomModel->deleteRoomById($id);
            if ($result) {
                return ["status" => "success", "message" => "Berhasil Menghapus kamar"];
            }
            return ["status" => "error", "message" => "Gagal Menghapus kamar"];
        } catch (Throwable $e) {
            return ["status" => "error", "message" => "Gagal Menghapus kamar karena sedang digunakan oleh data lain"];
        }
    }

    public function getRoomById(int $id)
    {
        if (empty($id)) {
            return ["status" => "error", "message" => "ID tidak boleh kosong!", "data" => []];
        }
        $cek = $this->roomModel->findRoomByRoomId($id);
        if ($cek !== null) {
            return ["status" => "success", "message" => "Berhasil menemukan data", "data" => $cek];
        }
        return ["status" => "error", "message" => "Data tidak ditemukan!", "data" => []];
    }

    public function getRoomByTypeAndStatus(int $id, string $checkin, string $checkout, int $guest_count)
    {
        if (empty($id) || empty($checkin) || empty($checkout) || empty($guest_count)) {
            return ["status" => "error", "message" => "Semua Kolom jumlah tamu, tanggal checkin & checkout, dan tipe kamar wajib diisi!", "data" => []];
        }
        $cek =  $this->roomModel->getAvailableRooms($id, $checkin, $checkout, $guest_count);
        if ($cek != null) {
            return ["status" => "success", "message" => "Berhasil Menemukan data!", "data" => $cek];
        }
        return ["status" => "error", "message" => "Gagal Menemukan data!", "data" => []];
    }
}
