<?php


class ReservationController
{
    public function __construct(private ReservationService $reservationService, private GuestService $guestService, private RoomService $roomService, private TypeRoomService $typeRoomService, private UserService $userService) {}

    public function index()
    {
        $all_reservation = $this->reservationService->getAllReservation() ?? [];
        require_once "../app/views/reservation/index.php";
    }
    public function addReservation()
    {
        if (isset($_GET["reset"])) {
            unset($_SESSION["data_guest"], $_SESSION["message"], $_SESSION["status"]);
            header("Location: index.php?page=add-reservation");
            exit;
        }
        if (isset($_GET["reset-room"])) {
            unset($_SESSION["message"], $_SESSION["status"], $_SESSION["data_room_by_search"], $_SESSION["data_check"]);
            header("Location: index.php?page=add-reservation");
            exit;
        }
        if (isset($_GET["cancel"])) {
            unset($_SESSION["message"], $_SESSION["status"], $_SESSION["data_room_by_search"], $_SESSION["data_guest"], $_SESSION["data_check"]);
            header("Location: index.php?page=add-reservation");
            exit;
        }

        if (isset($_GET["identity_type"]) && isset($_GET["identity_number"]) && isset($_GET["full_name"]) && isset($_GET["email"]) && isset($_GET["phone"]) && isset($_GET["address"])) {
            $_SESSION["data_guest"] = [
                "identity_type" => $_GET["identity_type"],
                "identity_number" => $_GET["identity_number"],
                "full_name" => $_GET["full_name"],
                "email" => $_GET["email"],
                "phone" => $_GET["phone"],
                "address" => $_GET["address"]
            ];

            $_SESSION["status"] = "success";
            $_SESSION["message"] = "Berhasil menyimpan data";

            header("Location: index.php?page=add-reservation");
            exit;
        }

        if (isset($_GET["identity_type"]) && isset($_GET["identity_number"])) {
            unset($_SESSION["data_guest"]);
            $identity_type = $_GET["identity_type"];
            $identity_number = $_GET["identity_number"];

            $data = $this->guestService->getGuestByIdentityNumber($identity_type, $identity_number);

            $_SESSION["status"] = $data["status"];
            $_SESSION["message"] = $data["message"];
            $_SESSION["data_guest"] = $data["data"] ?? ["identity_type" => $identity_type, "identity_number" => $identity_number];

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
            $_SESSION["message"] = $data["message"];
            $_SESSION["data_room_by_search"] = $data["data"];
            $_SESSION["data_check"] = ["in" => $check_in, "out" => $check_out, "count" => $guest_count];

            header("Location: index.php?page=add-reservation");
            exit;
        }

        $data_user = $this->userService->getAllUsers();
        $data_type_room = $this->typeRoomService->getAllCategory();
        $data_guest = $_SESSION["data_guest"] ?? [];
        $data_room_by_search = $_SESSION["data_room_by_search"] ?? [];
        $data_check = $_SESSION["data_check"] ?? [];
        require_once "../app/views/reservation/create.php";
    }

    public function updateReservation()
    {
        if (isset($_GET["reset-room"])) {
            unset($_SESSION["message"], $_SESSION["status"], $_SESSION["data_room_by_search"], $_SESSION["data_check"]);
            header("Location: index.php?page=edit-reservation");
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
            $_SESSION["message"] = $data["message"];
            $_SESSION["data_room_by_search"] = $data["data"];
            $_SESSION["data_check"] = ["room_type_id" => $room_type_id, "check_in" => $check_in, "check_out" => $check_out, "guest_count" => $guest_count];

            header("Location: index.php?page=edit-reservation");
            exit;
        }
        if (isset($_GET["reservation_id"])) {

            $cek = $this->reservationService->findReservationById($_GET["reservation_id"]);
            if ($cek["status"] != "success") {
                $_SESSION["status"] = $cek['status'];
                $_SESSION["message"] = $cek['message'];
                header("Location: index.php?page=reservation");
                exit;
            }
            $_SESSION["data"] = $cek['data'];
            header("Location: index.php?page=edit-reservation");
        }
        $data_reservation = $_SESSION['data'];
        $data_rooms = $this->roomService->getAllRooms();
        $data_type_rooms = $this->typeRoomService->getAllCategory();
        $data_room_by_search = $_SESSION["data_room_by_search"] ?? [];
        $data_check = $_SESSION["data_check"] ?? [];

        require_once "../app/views/reservation/update.php";
        exit;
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

        unset($_SESSION["data_guest"], $_SESSION["message"], $_SESSION["status"], $_SESSION["data_room_by_search"], $_SESSION["data_check"]);

        $result = $this->reservationService->createReservation($data);
        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];
        if ($result["status"] == "success" && isset($result['paid'])) {
            unset($_SESSION["paid"]);
            $_SESSION["paid"] = $result["paid"];
            header("Location: index.php?page=invoice&reservation_id=" . $result['reservation_id']);
            exit;
        }
        header("Location: index.php?page=reservation");
        exit;
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] != "POST") {
            header("Location: index.php?page=405");
        }

        $reservation_id = (int) ($_POST["reservation_id"]) ?? 0;
        $room_id = (int) ($_POST["room_id"]) ?? 0;
        $guest_count = (int) ($_POST["guest_count"]) ?? 0;
        $price_per_night = (int) ($_POST["price_per_night"]) ?? 0;
        $check_in = $_POST["check_in"] ?? "";
        $check_out = $_POST["check_out"] ?? "";

        $result = $this->reservationService->updateReservation($reservation_id, $room_id, $guest_count, $price_per_night, $check_in, $check_out);
        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];
        unset($_SESSION["data_room_by_search"], $_SESSION["data_check"]);
        header("Location: index.php?page=reservation");
        exit;
    }

    public function delete()
    {
        if (isset($_POST["reservation_id"])) {
            $result = $this->reservationService->deleteReservationById($_POST["reservation_id"]);
            $_SESSION["status"] = $result["status"];
            $_SESSION["message"] = $result["message"];

            header("Location: index.php?page=reservation");
            exit;
        }
        header("Location: index.php?page=reservation");
    }
    public function checkIn()
    {
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            header("Location: index.php?page=405");
        }
        $reservation_id = (int)($_POST["reservation_id"]) ?? 0;
        $status = $_POST["status"] ?? "";
        $result = $this->reservationService->updateReservaationStatusById($reservation_id, $status);
        if ($result["status"] === "error_payment") {
            $_SESSION["status"] = "error";
            $_SESSION["message"] = $result["message"];
            header("Location: index.php?page=add-payment");
            exit;
        }
        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];
        header("Location: index.php?page=reservation");
        exit;
    }
    public function checkOut()
    {
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            header("Location: index.php?page=405");
        }
        $reservation_id = (int)($_POST["reservation_id"]) ?? 0;
        $status = $_POST["status"] ?? "";
        $result = $this->reservationService->updateReservaationStatusById($reservation_id, $status);
        $_SESSION["status"] = $result["status"];
        $_SESSION["message"] = $result["message"];
        header("Location: index.php?page=reservation");
        exit;
    }

    public function report()
    {
        $all_reservation = $this->reservationService->getAllReservation() ?? [];

        require_once "../app/views/reservation/report.php";
    }
}
