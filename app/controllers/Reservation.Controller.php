<?php


class ReservationController
{
    public function __construct(private ReservationService $reservationService, private GuestService $guestService, private RoomService $roomService) {}

    public function addViewReservation()
    {
        if (isset($_GET["reset"])){
            unset($_SESSION["data_guest"], $_SESSION["message_reservation"], $_SESSION["status"]);
            header("Location: index.php?page=add-reservation");
            exit;
        }

        if (isset($_GET["identity_type"]) && isset($_GET["idetity_number"])) {
            $identity_type = $_GET["identity_type"];
            $identity_number = $_GET["identity_number"];

            $data = $this->guestService->getGuestByIdentityNumber($identity_number, $identity_type);


            if (!empty($data)) {
                $_SESSION["status"] = "success";
                $_SESSION["message_reservation"] = "Berhasil menemukan data!";
                $_SESSION["data_guest"] = $data;
            } else {
                $_SESSION["status"] = "error";
                $_SESSION["message_reservation"] = "Data Tidak Ditemukan!";
                unset($_SESSION["data_guest"]);

            }

            header("Location: index.php?page=add-reservation");
            exit;
        }

        $data_guest = $_SESSION["data_guest"] ?? [];
        require_once "../app/views/reservation/create.php";
    }

    public function addViewReservationGet() {}
}
