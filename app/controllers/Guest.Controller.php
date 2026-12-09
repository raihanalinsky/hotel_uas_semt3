<?php

class GuestController
{
    public function __construct(private GuestService $guestService) {}

    public function index()
    {

        $data_guests = $this->guestService->getAllGuests();
        require_once "../app/views/guests/index.php";
    }

    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] !== 'POST') {
            http_response_code(405);
            exit("Method Not Allowed");
        }

        $full_name = $_POST["full_name"];
        $identity_type = $_POST["identity_type"];
        $identity_number = $_POST["identity_number"];
        $email = $_POST["email"];
        $address = $_POST["address"];

        $result = $this->guestService->addNewGuest($full_name, $identity_type, $identity_number, $email, $address);

        if ($result === true) {
            $_SESSION["status"] = "success";
            $_SESSION["message_guest"] = "Berhasil Menambahkan Data Tamu";

            header("Location: index.php?page=add-guest");
            exit;
        } else {
            $_SESSION["status"] = "error";
            $_SESSION["message_guest"] = "Gagal Menambahkan Data Tamu, Karena Nomor Identitas Sudah Ada!";

            header("Location: index.php?page=add-guest");
            exit;
        }
    }

    public function createGuest()
    {
        require_once "../app/views/guests/create.php";
    }

    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Method Not Allowed");
        }

        $id = $_POST["guest_id"] ?? "";

        $result = $this->guestService->deleteGuestById($id);

        if ($result === true) {
            $_SESSION["status"] = "success";
            $_SESSION["message_guest"] = "Tamu berhasil dihapus!";

            header("Location: index.php?page=guest");
            exit;
        } else {
            $_SESSION["status"] = "error";
            $_SESSION["message_guest"] = "Gagal menghapus Tamu.";

            header("Location: index.php?page=guest");
            exit;
        }
    }
}
