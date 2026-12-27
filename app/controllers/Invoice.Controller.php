<?php

class InvoiceController
{
    public function __construct(private ReservationService $reservationService) {}

    public function index()
    {
        if (isset($_GET["reservation_id"])) {
            $res_id = $_GET["reservation_id"];
            $cek = $this->reservationService->findReservationById($res_id);

            if ($cek['status'] !== "success"){
                header("Location: index.php?page=reservation");
                exit;
            }
            $data_invoice = $cek["data"];
            $paid = $_SESSION["paid"];
            require_once "../app/views/invoice/index.php";
            exit;
        }
        header("Location: index.php?page=reservation");
    }
}
