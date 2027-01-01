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
        if ($reservation_id <= 0 || $user_id <= 0 || $amount <= 0 || empty($payment_method)) {
            return ["status" => "error", "message" => "Semua kolom pembayaran wajib diisi!"];
        }

        $reservation_data = $this->reservationModel->findReservationById($reservation_id);
        if (!$reservation_data) {
            return ["status" => "error", "message" => "Data Reservasi tidak ditemukan!"];
        }

        $total_bill = (int) ($reservation_data)["total_bill"];
        $total_paid = (int) ($reservation_data)["total_paid"] ?? 0;

        $remaining_payment = $total_bill - $total_paid;

        if ($remaining_payment <= 0) {
            return ["status" => "error", "message" => "Pembayaran Reservasi sudah lunas!"];
        }

        $new_amount = min($amount, $remaining_payment);

        $result = $this->paymentModel->addPayment($reservation_id, $user_id, $new_amount, $payment_method);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil Menambahkan Pembayaran"];
        }
        return ["status" => "error", "message" => "Gagal Menambahkan Pembayaran"];
    }

    public function deletePaymentById(int $id)
    {
        if (empty($id)) {
            return ["status" => "error", "message" => "ID harus diisi!"];
        }

        $result = $this->paymentModel->deletePaymentById($id);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil menghapus pembayaran!"];
        }
        return ["status" => "error", "message" => "Gagal menghapus pembayaran!"];
    }

    public function findPaymentById(int $id)
    {
        if (empty($id)) {
            return ["status" => "error", "message" => "ID harus diisi!", "data" => null];
        }

        $result = $this->paymentModel->findPaymentById($id);
        if ($result) {
            $remaining_payment = $result["total_bill"] - $result["total_paid"];
            return ["status" => "success", "message" => "Berhasil Menemukan data payment", "data" => $result, "remaining_payment" => $remaining_payment];
        }
        return ["status" => "error", "message" => "Gagal Menemukan data payment", "data" => null];
    }

    public function getRevenueByPeriod(string $period)
    {
        if (empty($period)) {
            return ["status" => "error", "message", "Periode harus diisi!", "data" => null];
        }

        $result = $this->paymentModel->getRevenueByPeriod($period);
        if ($result) {
            return ["status" => "success", "message" => "Berhasil menemukan data!", "data" => $result];
        }
        return ["status" => "error", "message" => "Gagal menemukan data!", "data" => null];
    }
}
