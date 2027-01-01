<?php


class PaymentController
{
    public function __construct(private PaymentService $paymentService) {}

    public function index()
    {
        $data_payment = $this->paymentService->getAllPayment() ?? [];
        require_once "../app/views/payment/index.php";
    }

    public function addPayment()
    {
        $reservation_data = $this->paymentService->getAllReservation() ?? [];
        require_once "../app/views/payment/create.php";
    }

    public function updatePayment()
    {
        if (isset($_GET["payment_id"])) {
            $payment_id = $_GET["payment_id"] ?? 0;
            $result = $this->paymentService->findPaymentById($payment_id);
            if ($result['status'] != "success") {
                $_SESSION["status"] = $result["status"];
                $_SESSION["message"] = $result["message"];
                header("Location: index.php?page=payment");
                exit;
            }
            unset($_SESSION["data"], $_SESSION["remaining_payment"]);
            $_SESSION["data"] = $result["data"];
            $_SESSION["remaining_payment"] = $result["remaining_payment"];
            header("Location: index.php?page=edit-payment");
            exit;
        }

        $data_payment = $_SESSION["data"] ?? [];
        $remaining_payment = $_SESSION["remaining_payment"] ?? 0;
        require_once "../app/views/payment/update.php";
    }

    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            header("Location: index.php?page=405");
        }

        $reservation_id = (int) ($_POST["reservation_id"]) ?? 0;
        $user_id = (int) ($_SESSION["user_id"]) ?? 0;
        $amount = (int) ($_POST["amount"]) ?? 0;
        $payment_method = $_POST["payment_method"] ?? "";

        $result = $this->paymentService->addPayment($reservation_id, $user_id, $amount, $payment_method);
        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];
        header("Location: index.php?page=payment");
        exit;
    }

    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            header("Location: index.php?page=405");
        }

        $id = $_POST["payment_id"] ?? 0;
        $result = $this->paymentService->deletePaymentById($id);
        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];
        header("Location: index.php?page=payment");
        exit;
    }

    public function report()
    {
        $data_payment = $this->paymentService->getAllPayment() ?? [];

        require_once "../app/views/payment/report.php";
    }
}
