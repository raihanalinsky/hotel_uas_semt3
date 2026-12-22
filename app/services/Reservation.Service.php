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
        if (empty($data_payment["payment_method"]) || empty($data_payment["amount"])) {
            return ["status" => "error", "message" => "Semua kolom data Pembayaran wajib diisi!"];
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

            $insert_reservation = $this->reservationModel->addReservation($guest["guest_id"], $data_user["user_id"], $data_room["room_id"], $data_reservation["guest_count"], $data_reservation["price_per_night"], $data_reservation["check_in"], $data_reservation["check_out"], $reservation_status);

            if (!$insert_reservation) {
                throw new Exception("Gagal menambahkan data reservasi");
            }

            $insert_payment = $this->paymentModel->addPayment($insert_reservation, $data_user["user_id"], $data_payment["amount"], $data_payment["payment_method"]);
            if (!$insert_payment) {
                throw new Exception("Gagal menyimpan pembayaran");
            }

            $this->connect->commit();
            $transactionStarted = false;

            return ["status" => "success", "message" => "Berhasil menambahkan data reservasi!"];
        } catch (Throwable $e) {
            if ($transactionStarted) {
                $this->connect->rollback();
            }

            return ["status" => "error", "message" => $e->getMessage()];
        }
    }

    public function getAllReservation(){
        return $this->reservationModel->getAllReservation() ?? [];
    }
}
