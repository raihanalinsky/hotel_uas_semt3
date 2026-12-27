<?php


class PaymentController
{
    public function __construct(private PaymentService $paymentService) {}

    public function index()
    {
        $data_payment = $this->paymentService->getAllPayment();
        require_once "../app/views/payment/index.php";
    }

    public function addPayment()
    {
        $reservation_data = $this->paymentService->getAllReservation() ?? [];
        require_once "../app/views/payment/create.php";
    }

    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            header("Location: index.php?page=405");
        }

        $reservation_id = $_POST["reservation_id"] ?? 0;
        $user_id = $_SESSION["user_id"] ?? 0;
        $amount = $_POST["amount"] ?? 0;
        $payment_method = $_POST["payment_method"] ?? "";

        $result = $this->paymentService->addPayment($reservation_id, $user_id, $amount, $payment_method);
        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];
        header("Location: index.php?page=payment");
        exit;
    }
}
