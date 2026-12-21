<?php

use function PHPSTORM_META\type;

class ReservationModel
{
    public function __construct(private mysqli $connect)
    {
        $this->connect = $connect;
    }

    public function countAllGuestsToday($type = 'check_in')
    {
        $allowed = ['check_in', 'check_out'];

        $coloumn = in_array($type, $allowed) ? $type : 'check_in';

        $stmt = $this->connect->prepare("SELECT count(*) as Guests_today from reservations where $coloumn = curdate()");
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        return $data["Guests_today"] ?? 0;
    }

    public function sumAllPaymentsToday()
    {
        $stmt = $this->connect->query("SELECT SUM(amount) as amount FROM payments WHERE date(payment_date) = CURDATE();");
        $reslut = $stmt->fetch_assoc();

        $total = $reslut["amount"] ?? 0;

        return $total;
    }

    public function countAllReservationByStatus(?string $status = null)
    {
        if ($status !== null) {
            $stmt = $this->connect->prepare("SELECT count(*) as total FROM reservations WHERE reservation_status = ?;");

            $stmt->bind_param("s", $status);
        } else {
            $stmt = $this->connect->prepare("SELECT count(*) as total FROM reservations");
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $total = $result->fetch_assoc();

        $data = $total["total"] ?? 0;
        return $data;
    }

    public function addReservation(){
        $stmt = $this->connect->prepare("");
    }
}
