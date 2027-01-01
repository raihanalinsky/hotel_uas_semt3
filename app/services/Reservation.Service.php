<?php

class ReservationService
{
    public function __construct(private mysqli $connect, private PaymentModel $paymentModel, private RoomModel $roomModel,  private GuestModel $guestModel, private ReservationModel $reservationModel) {}

    public function createReservation(array $data)
    {
        $required = ["guest", "room", "reservation", "payment", "user"];
        foreach ($required as $key) {
            if (!isset($data[$key]) || !is_array($data[$key]) || empty($data[$key])) {
                return ["status" => "error", "message" => "$key wajib diisi!"];
            }
        }

        $data_guest = $data["guest"];
        $data_room = $data["room"];
        $data_reservation = $data["reservation"];
        $data_payment = $data["payment"];
        $data_user = $data["user"];

        if (empty($data_guest["full_name"]) || empty($data_guest["identity_type"]) || empty($data_guest["identity_number"]) || empty($data_guest["email"]) || empty($data_guest["phone"]) || empty($data_guest["address"])) {
            return ["status" => "error", "message" => "Semua kolom data tamu wajib diisi!"];
        }
        if (empty($data_room["room_id"])) {
            return ["status" => "error", "message" => "Semua kolom data kamar wajib diisi!"];
        }
        if (empty($data_reservation["guest_count"]) || empty($data_reservation["price_per_night"]) || empty($data_reservation["check_in"]) || empty($data_reservation["check_out"])) {
            return ["status" => "error", "message" => "Semua kolom data Informasi Booking wajib diisi!"];
        }

        if (empty($data_user["user_id"]) || empty($data_user["full_name"])) {
            return ["status" => "error", "message" => "error"];
        }
        if ($data_reservation["check_in"] < date("Y-m-d") || $data_reservation["check_in"] >= $data_reservation["check_out"]) {
            return ["status" => "error", "message" => "Tanggal reservasi tidak valid!"];
        }

        $transactionStarted = false;

        try {
            $this->connect->begin_transaction();
            $transactionStarted = true;


            $check_duplicate_guest = $this->guestModel->checkDuplicateGuestByIdentity($data_guest["identity_type"], $data_guest["identity_number"]);

            if (!$check_duplicate_guest) {
                $insert_guest = $this->guestModel->addGuest($data_guest["full_name"], $data_guest["identity_type"], $data_guest["identity_number"], $data_guest["email"], $data_guest["phone"], $data_guest["address"]);

                if (!$insert_guest) {
                    throw new Exception("Gagal menyimpan tamu");
                }
            }

            $guest = $this->guestModel->findGuestByIdentityNumber($data_guest["identity_type"], $data_guest["identity_number"]);

            $reservation_status = "BOOKED";

            $date_in = new DateTime($data_reservation["check_in"]);
            $date_out = new DateTime($data_reservation["check_out"]);
            $total_nights = $date_in->diff($date_out)->days;

            $total_cost = $total_nights * $data_reservation["price_per_night"];


            $insert_reservation = $this->reservationModel->addReservation($guest["guest_id"], $data_user["user_id"], $data_room["room_id"], $data_reservation["guest_count"], $data_reservation["price_per_night"], $data_reservation["check_in"], $data_reservation["check_out"], $reservation_status);

            if (!$insert_reservation) {
                throw new Exception("Gagal menambahkan data reservasi");
            }

            if ($data_payment["amount"] >= 1) {
                if ($total_cost <= $data_payment["amount"]) {
                    $amount = $total_cost;
                } else {
                    $amount = $data_payment["amount"];
                }

                $insert_payment = $this->paymentModel->addPayment($insert_reservation, $data_user["user_id"], $amount, $data_payment["payment_method"]);
                if (!$insert_payment) {
                    throw new Exception("Gagal menyimpan pembayaran");
                }
            }

            $this->connect->commit();
            $transactionStarted = false;
            return ["status" => "success", "message" => "Berhasil menambahkan data reservasi!", "reservation_id" => $insert_reservation, "paid" => $data_payment["amount"]];
        } catch (Throwable $e) {
            if ($transactionStarted) {
                $this->connect->rollback();
            }

            return ["status" => "error", "message" => $e->getMessage()];
        }
    }

    public function getAllReservation()
    {

        $reservation_data = $this->reservationModel->getAllReservation() ?? [];
        $payment_status = "";
        $badge = "";
        $data = [];


        foreach ($reservation_data as $row) {
            if ($row['total_paid'] >= $row['total_bill'] && $row['total_bill'] > 0):
                $payment_status = "Lunas";
                $badge = "success";
            elseif ($row['total_paid'] > 0):
                $payment_status = "DP Kurang Rp" . $row['total_bill'] - $row['total_paid'];
                $badge = "warning";
            else:
                $payment_status = "Belum Bayar";
                $badge = "danger";
            endif;

            if ($row['reservation_status'] == "checked_in"):
                $badge_status = "primary";
            elseif ($row['reservation_status'] == "checked_out"):
                $badge_status = "success";
            elseif ($row['reservation_status'] == "booked"):
                $badge_status = "info";
            else:
                $badge_status = "danger";
            endif;

            $data[] = [
                "reservation_id" => $row["reservation_id"],
                "room_id" => $row["room_id"],
                "identity_number" => $row["identity_number"],
                "full_name" => $row["full_name"],
                "email" => $row["email"],
                "phone" => $row["phone"],
                "address" => $row["address"],
                "nama_admin" => $row["nama_admin"],
                "room_number" => $row["room_number"],
                "guest_count" => $row["guest_count"],
                "price_per_night" => $row["price_per_night"],
                "booking_date" => $row["booking_date"],
                "check_in" => $row["check_in"],
                "check_out" => $row["check_out"],
                "reservation_status" => $row["reservation_status"],
                "total_bill" => $row["total_bill"],
                "total_paid" => $row["total_paid"],
                "payment_status" => $payment_status,
                "badge" => $badge,
                "badge_status" => $badge_status
            ];
        }

        return $data;
    }

    public function findReservationById(int $id)
    {
        if ($id < 0 || !isset($id) || empty($id)) {
            return ["status" => "error", "message" => "ID harus ada!"];
        }

        $cek = $this->reservationModel->findReservationById($id);

        if (!$cek) {
            return ["status" => "error", "message" => "Reservasi tidak ditemukan!", "data" => []];
        }

        return ["status" => "success", "message" => "Berhasil menemukan reservasi", "data" => $cek];
    }

    public function updateReservation(int $reservation_id, int $room_id, int $guest_count, int $price_per_night, string $check_in, string $check_out)
    {
        if (empty($reservation_id) || empty($room_id) || empty($guest_count) || empty($price_per_night) || empty($check_in) || empty($check_out)) {
            return ["status" => "error", "message" => "Semua Kolom wajib diisi!"];
        }
        $result = $this->reservationModel->updateReservation($reservation_id, $room_id, $guest_count, $price_per_night, $check_in, $check_out);

        if ($result) {
            return ["status" => "success", "message" => "Berhasil update reservasi"];
        }
        return ["status" => "error", "message" => "Gagal update reservasi"];
    }

    public function deleteReservationById(int $id)
    {
        if (empty($id)) {
            return ["status" => "error", "message" => "ID harus diisi!"];
        }
        try {

            $cek = $this->reservationModel->deleteReservationById($id);
            if ($cek) {
                return ["status" => "success", "message" => "Berhasil menghapus data reservasi!"];
            }
            return ["status" => "error", "message" => "Gagal menghapus data reservasi!"];
        } catch (Throwable $e) {
            return ["status" => "error", "message" => "Gagal menghapus data reservasi karena sedang digunakan oleh data lain!"];
        }
    }

    public function updateReservaationStatusById(int $id, string $status)
    {
        if ($id <= 0 || empty($status)) {
            return ["status" => "error", "message" => "ID dan status harus diisi!"];
        }

        $allowed_values = ["booked", "checked_in", "checked_out", "cancelled"];

        if (!in_array($status, $allowed_values, true)) {
            return [
                "status" => "error",
                "message" => "Status tidak valid!"
            ];
        }

        if ($status === "checked_in") {

            $check_in = $this->reservationModel->findReservationById($id);
            $now = date("Y-m-d");

            if ($now != $check_in["check_in"]) {
                return ["status" => "error", "message" => "Belum saatnya check in, tunggu sesuai jadwal!"];
            }

            $check_payment = $this->paymentModel->findPaymentByReservationId($id);

            if (!$check_payment) {
                return [
                    "status" => "error",
                    "message" => "ID tidak ditemukan!"
                ];
            }

            if ($check_payment["total_paid"] < $check_payment["total_bill"]) {
                return ["status" => "error_payment", "message" => "Pemabayaran belum lunas"];
            }
        }

        if ($status == "booked") {
            $room_status = "booked";
            $query = null;
        } elseif ($status == "checked_in") {
            $room_status = "occupied";
            $query = "check_in_at";
        } elseif ($status == "checked_out") {
            $room_status = "dirty";
            $query = "check_out_at";
        } else {
            $room_status = "maintenance";
            $query = null;
        }

        $change_room_status = $this->roomModel->updateStatusRoomByReservationId($id, $room_status);
        if (!$change_room_status) {
            return ["status" => "error", "message" => "Gagal mengubah status kamar"];
        }

        $result = $this->reservationModel->updateReservationStatusById($id, $status, $query);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil mengubah status"];
        }
        return ["status" => "error", "message" => "Gagal mengubah status"];
    }
}
