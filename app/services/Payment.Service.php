<?php

class PaymentService
{
    public function __construct(private PaymentModel $paymentModel, private ReservationModel $reservationModel) {}

    public function getAllPayment()
    {
        return $this->paymentModel->getAllPayment() ?? [];
    }

    public function getAllReservation()
    {
        return $this->reservationModel->getAllReservation() ?? [];
    }

    public function addPayment(int $reservation_id, int $user_id, int $amount, string $payment_method)
    {
        if (empty($reservation_id) || empty($user_id) || empty($amount) || empty($payment_method)) {
            return ["status" => "error", "message" => "Semua kolom pembayaran wajib diisi!"];
        }

        $result = $this->paymentModel->addPayment($reservation_id, $user_id, $amount, $payment_method);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil Menambahkan Pembayaran"];
        }
        return ["status" => "error", "message" => "Gagal Menambahkan Pembayaran"];
    }
}
