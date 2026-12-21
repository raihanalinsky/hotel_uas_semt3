<?php


class ReservationController
{
    public function __construct(private ReservationService $reservationService, private GuestService $guestService, private RoomService $roomService, private UserService $userService) {}

    public function addViewReservation()
    {
        if (isset($_GET["reset"])) {
            unset($_SESSION["data_guest"], $_SESSION["message_reservation"], $_SESSION["status"],);
            header("Location: index.php?page=add-reservation");
            exit;
        }
        if (isset($_GET["reset-room"])) {
            unset($_SESSION["message_reservation"], $_SESSION["status"], $_SESSION["data_room_by_search"], $_SESSION["data_check"]);
            header("Location: index.php?page=add-reservation");
            exit;
        }
        if (isset($_GET["cancel"])) {
            unset($_SESSION["message_reservation"], $_SESSION["status"], $_SESSION["data_room_by_search"], $_SESSION["data_guest"], $_SESSION["data_check"]);
            header("Location: index.php?page=add-reservation");
            exit;
        }

        if (isset($_GET["identity_type"]) && isset($_GET["identity_number"])) {
            $identity_type = $_GET["identity_type"];
            $identity_number = $_GET["identity_number"];

            $data = $this->guestService->getGuestByIdentityNumber($identity_number, $identity_type);


            if (!empty($data)) {
                unset($_SESSION["data_guest"]);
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

        if (isset($_GET["room_type_id"]) && $_GET["check_in"] && $_GET["check_out"]) {
            $room_type_id = $_GET["room_type_id"];
            $check_in = $_GET["check_in"];
            $check_out = $_GET["check_out"];

            $data = $this->roomService->getRoomByTypeAndStatus($room_type_id, $check_in, $check_out);


            if (!empty($data)) {
                unset($_SESSION["data_room_by_search"], $_SESSION["data_check"]);
                $_SESSION["status"] = "success";
                $_SESSION["message_reservation"] = "Berhasil menemukan data!";
                $_SESSION["data_room_by_search"] = $data;
                $_SESSION["data_check"] = ["in" => $check_in, "out" => $check_out];
            } else {
                $_SESSION["status"] = "error";
                $_SESSION["message_reservation"] = "Data Tidak Ditemukan!";
                unset($_SESSION["data_room_by_search"], $_SESSION["data_check"]);
            }

            header("Location: index.php?page=add-reservation");
            exit;
        }

        $data_user = $this->userService->getAllUsers();
        $data_room = $this->roomService->getAllRooms();
        $data_guest = $_SESSION["data_guest"] ?? [];
        $data_room_by_search = $_SESSION["data_room_by_search"] ?? [];
        $data_check = $_SESSION["data_check"] ?? [];
        require_once "../app/views/reservation/create.php";
    }

    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] !== 'POST') {
            http_response_code(405);
            exit("Method Not Allowed");
        }

        $identity_type = $_POST["identity_type"] ?? "";
        $identity_number = $_POST["identity_number"] ?? "";
        $full_name = $_POST["full_name"] ?? "";
        $email = $_POST["email"] ?? "";
        $phone = $_POST["phone"] ?? "";
        $address = $_POST["address"] ?? "";

        $check_in = $_POST["check_in"] ?? "";
        $check_out = $_POST["check_out"] ?? "";

        $room_type_id = $_POST["room_type_id"] ?? "";
        $room_id = $_POST["room_id"] ?? "";
        $price_per_night = $_POST["price_per_night"] ?? "";

        $payment_method = $_POST["payment_method"] ?? "";
        $amount = $_POST["amount"] ?? "";
    }
}
