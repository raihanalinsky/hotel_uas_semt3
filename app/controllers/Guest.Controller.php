<?php

class GuestController
{
    public function __construct(private GuestService $guestService) {}

    public function index()
    {

        $data_guests = $this->guestService->getAllGuests() ?? [];
        require_once "../app/views/guests/index.php";
    }

    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] !== 'POST') {
            header("Location: index.php?page=405");
        }

        $guest_id = $_POST["guest_id"] ?? "";
        $full_name = $_POST["full_name"] ?? "";
        $identity_type = $_POST["identity_type"] ?? "";
        $identity_number = $_POST["identity_number"] ?? "";
        $email = $_POST["email"] ?? "";
        $phone = $_POST["phone"] ?? "";
        $address = $_POST["address"] ?? "";

        $result = $this->guestService->addNewGuest($full_name, $identity_type, $identity_number, $email, $phone, $address);

        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];

        header("Location: index.php?page=add-guest");
        exit;
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] !== 'POST') {
            header("Location: index.php?page=405");
        }

        $guest_id = $_POST["guest_id"] ?? "";
        $full_name = $_POST["full_name"] ?? "";
        $identity_type = $_POST["identity_type"] ?? "";
        $identity_number = $_POST["identity_number"] ?? "";
        $phone = $_POST["phone"] ?? "";
        $email = $_POST["email"] ?? "";
        $address = $_POST["address"] ?? "";

        $result = $this->guestService->updateGuestByGuestId($full_name, $identity_type, $identity_number, $phone, $email, $address, $guest_id);

        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];


        header("Location: index.php?page=guest");
        exit;
    }
    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=405");
        }

        $id = $_POST["guest_id"] ?? "";

        $result = $this->guestService->deleteGuestById($id);

        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];

        header("Location: index.php?page=guest");
        exit;
    }
    public function addGuest()
    {
        require_once "../app/views/guests/create.php";
    }

    public function updateGuest()
    {
        if (!empty($_GET["guest_id"])) {
            unset($_SESSION["data"]);
            $identity = $_GET["guest_id"];

            $cek = $this->guestService->getGuestById($identity);
            if ($cek["status"] != "success") {
                $_SESSION["status"] = $cek["status"];
                $_SESSION["message"] = $cek["message"];
                header("Location: index.php?page=guest");
                exit;
            }
            $_SESSION["data"] = $cek["data"];

            header("Location: index.php?page=edit-guest");
            exit;
        }
        $data = $_SESSION["data"] ?? [];
        require_once "../app/views/guests/update.php";
    }
    public function report()
    {

        $data_guests = $this->guestService->getAllGuests() ?? [];
        require_once "../app/views/guests/report.php";
    }
}
