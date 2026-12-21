<?php

class RoomController
{
    public function __construct(private RoomService $roomService, private TypeRoomService $typeRoomService) {}

    public function index()
    {
        $all_rooms = $this->roomService->getAllRooms() ?? [];

        require_once "../app/views/rooms/index.php";
    }

    public function addViewRoom()
    {
        $data = $this->typeRoomService->getAllCategory() ?? [];

        require_once "../app/views/rooms/create.php";
    }

    public function updateView()
    {
        if (!empty($_GET["room_id"])) {
            unset($_SESSION["data_update"]);
            $id = $_GET["room_id"];

            $cek = $this->roomService->getRoomById($id);
            if ($cek["status"] != "success") {
                $_SESSION["status"] = $cek["status"];
                $_SESSION["message_room"] = $cek["message"];
                header("Location: index.php?page=rooms");
                exit;
            }
            $_SESSION["data_update"] = $cek["data"];
            $_SESSION["all_category"] = $this->typeRoomService->getAllCategory();

            header("Location: index.php?page=edit-room");
            exit;
        }
        $data_rooms = $_SESSION["data_update"] ?? [];
        $data_category_rooms = $_SESSION["all_category"] ?? [];
        require_once "../app/views/rooms/update.php";
    }
    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=405");
        }
        $type_id = $_POST["room_type_id"] ?? "";
        $room_number = $_POST["room_number"] ?? "";
        $floor_number = $_POST["floor"] ?? "";
        $room_status = $_POST["room_status"] ?? "";

        $result = $this->roomService->addRoom($type_id, $room_number, $floor_number, $room_status);

        $_SESSION["status"] = $result["status"];
        $_SESSION["message_room"] = $result["message"];

        header("Location: index.php?page=add-room");
        exit;
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=405");
        }
        $room_id = $_POST["room_id"] ?? "";
        $type_id = $_POST["room_type_id"] ?? "";
        $room_number = $_POST["room_number"] ?? "";
        $floor_number = $_POST["floor"] ?? "";
        $room_status = $_POST["room_status"] ?? "";

        $result = $this->roomService->updateRoom($room_id, $type_id, $room_number, $floor_number, $room_status);

        $_SESSION["status"] = $result["status"];
        $_SESSION["message_room"] = $result['message'];

        header("Location: index.php?page=rooms");
        exit;
    }

    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=405");
        }

        $id = $_POST["room_id"] ?? "";

        $result = $this->roomService->deleteRoomById($id);

        if ($result === true) {
            $_SESSION["status"] = "success";
            $_SESSION["message_room"] = "Kamar berhasil dihapus!";

            header("Location: index.php?page=rooms");
            exit;
        } else {
            $_SESSION["status"] = "error";
            $_SESSION["message_room"] = "Gagal menghapus kamar.";

            header("Location: index.php?page=rooms");
            exit;
        }
    }
}
