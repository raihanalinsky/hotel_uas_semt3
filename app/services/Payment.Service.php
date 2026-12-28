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
