<?php

class PaymentModel
{
    public function __construct(private mysqli $connect) {}

    public function addPayment(int $reservation_id, int $user_id, int $amount, string $payment_method){
        $stmt = $this->connect->prepare("INSERT INTO payments(reservation_id, user_id, payment_date, amount, payment_method) VALUES (?,?, curdate(),?,?);");
        $stmt->bind_param("iiis", $reservation_id, $user_id, $amount, $payment_method);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
