<?php


class ReservationController
{
    public function __construct(private ReservationService $reservationService, private GuestService $guestService, private RoomService $roomService, private UserService $userService) {}

    public function index()
    {
        $all_reservation = $this->reservationService->getAllReservation();
        require_once "../app/views/reservation/index.php";
    }
    public function addViewReservation()
    {
        if (isset($_GET["reset"])) {
            unset($_SESSION["data_guest"], $_SESSION["message_reservation"], $_SESSION["status"]);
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
            unset($_SESSION["data_guest"]);
            $identity_type = $_GET["identity_type"];
            $identity_number = $_GET["identity_number"];

            $data = $this->guestService->getGuestByIdentityNumber($identity_type, $identity_number);

            $_SESSION["status"] = $data["status"];
            $_SESSION["message_reservation"] = $data["message"];
            $_SESSION["data_guest"] = $data["data"] ?? [];

            header("Location: index.php?page=add-reservation");
            exit;
        }

        if (isset($_GET["room_type_id"]) && $_GET["check_in"] && $_GET["check_out"]) {
            $room_type_id = (int) ($_GET["room_type_id"] ?? 0);
            $check_in = $_GET["check_in"] ?? "";
            $check_out = $_GET["check_out"] ?? "";
            $guest_count = (int) ($_GET["guest_count"] ?? 0);

            $data = $this->roomService->getRoomByTypeAndStatus($room_type_id, $check_in, $check_out, $guest_count);
            unset($_SESSION["data_room_by_search"], $_SESSION["data_check"]);

            $_SESSION["status"] = $data["status"];
            $_SESSION["message_reservation"] = $data["message"];
            $_SESSION["data_room_by_search"] = $data["data"];
            $_SESSION["data_check"] = ["in" => $check_in, "out" => $check_out, "count" => $guest_count];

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
            header("Location: index.php?page=405");
        }

        $data = [
            "guest" => [
                "identity_type" => $_POST["identity_type"] ?? "",
                "identity_number" => $_POST["identity_number"] ?? "",
                "full_name" => $_POST["full_name"] ?? "",
                "email" => $_POST["email"] ?? "",
                "phone" => $_POST["phone"] ?? "",
                "address" => $_POST["address"] ?? "",
            ],

            "room" => [
                "room_id" => $_POST["room_id"] ?? ""
            ],

            "reservation" => [
                "guest_count" => $_POST["guest_count"] ?? "",
                "check_in" => $_POST["check_in"] ?? "",
                "check_out" => $_POST["check_out"] ?? "",
                "price_per_night" => $_POST["price_per_night"] ?? "",
            ],

            "payment" => [
                "payment_method" => $_POST["payment_method"] ?? "",
                "amount" => $_POST["amount"] ?? ""
            ],

            "user" => [
                "user_id" => $_SESSION["user_id"],
                "full_name" => $_SESSION["full_name"],
                "role" => $_SESSION["role"]
            ]
        ];

        unset($_SESSION["data_guest"], $_SESSION["message_reservation"], $_SESSION["status"], $_SESSION["data_room_by_search"], $_SESSION["data_check"]);

        $result = $this->reservationService->createReservation($data);
        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];
        header("Location: index.php?page=reservation");
    }
}
