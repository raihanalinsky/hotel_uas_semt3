<?php

class GuestService
{
    public function __construct(private GuestModel $guestModel) {}

    public function getGuestById(int $id)
    {
        if ($id == "" || empty($id)) {
            return ["status" => "error", "message" => "ID Tamu tidak boleh kosong", "data" => []];
        }

        $data = $this->guestModel->findGuestByGuestId($id);
        if ($data == null) {
            return ["status" => "error", "message" => "ID Tamu Tidak Ditemukan", "data" => []];
        }
        return ["status" => "success", "message" => "ID Tamu Berhasil Ditemukan", "data" => $data];
    }

    public function getGuestByIdentityNumber(string $type, string $num)
    {
        if (empty($type) || empty($num)) {
            return ["status" => "error", "message" => "Tipe dan Nomor identitas tidak boleh kosong!", "data" => ""];
        }

        $cek = $this->guestModel->findGuestByIdentityNumber($type, $num);

        if ($cek != null) {
            return ["status" => "success", "message" => "Berhasil Menemukan data!", "data" => $cek];
        }
        return ["status" => "error", "message" => "Gagal Menemukan data!", "data" => $cek];
    }

    public function getAllGuests()
    {
        return $this->guestModel->allGuests() ?? [];
    }

    public function addNewGuest(string $full_name, string $identity_type, string $identity_number, string $email, string $phone, string $address)
    {
        if (empty($full_name) || empty($identity_type) || empty($identity_number) || empty($email) || empty($phone) || empty($address)) {
            return ["status" => "error", "message" => "Semua data wajib diisi!"];
        }

        if (!preg_match('/^[a-zA-Z0-9]+$/', $identity_number)) {
            return ["status" => "error", "message" => "Tidak boleh ada simbol di nomor identitas"];
        }

        if (!ctype_digit($phone)) {
            return ["status" => "error", "message" => "Nomor telepon harus berupa angka!"];
        }

        $guest = $this->guestModel->findDuplicateGuestByIdentityNumber($identity_type, $identity_number);

        if (!empty($guest)) {
            return ["status" => "error", "message" => "Nomor Identitas Sudah ada!"];
        }

        $result = $this->guestModel->addGuest($full_name, $identity_type, $identity_number, $email, $phone, $address);
        if ($result === true) {
            return ["status" => "success", "message" => "Berhasil Menambahkan data Tamu"];
        }
        return ["status" => "error", "message" => "Gagal Menambahkan data Tamu!"];
    }

    public function deleteGuestById(int $id)
    {
        if ($id == "" || empty($id)) {
            return ["status" => "error", "message" => "ID Tamu tidak boleh kosong"];
        }

        $data = $this->guestModel->deleteGuestById($id);
        if ($data) {
            return ["status" => "success", "message" => "Data Tamu berhasil Dihapus"];
        }
        return ["status" => "error", "message" => "ID Tamu Tidak Ditemukan"];
    }

    public function updateGuestByGuestId(string $full_name, string $identity_type, string $identity_number_new, string $phone, string $email, string $address, int $guest_id)
    {
        if (empty($full_name) || empty($identity_type) || empty($identity_number_new) || empty($email) || empty($address) || empty($guest_id)) {
            return ["status" => "error", "message" => "Semua data wajib diisi!"];
        }

        $cek = $this->guestModel->findDuplicateGuestByIdentityNumber($identity_type, $identity_number_new, $guest_id);

        if ($cek) {
            return ["status" => "error", "message" => "Nomor Identitas Sudah ada!"];
        }


        $result = $this->guestModel->updateGuestByIdentityNumber($full_name, $identity_type, $identity_number_new, $phone, $email, $address, $guest_id);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil Mengubah Data Tamu!"];
        }
        return ["status" => "error", "message" => "Gagal Mengubah Data Tamu!"];
    }
}
