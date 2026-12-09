<?php

class RoomController
{
    public function __construct(private RoomService $roomService, private TypeRoomService $typeRoomService) {}

    public function index()
    {
        $all_rooms = $this->roomService->getAllRooms();

        require_once "../app/views/rooms/index.php";
    }

    public function addViewRoom()
    {
        $data = $this->typeRoomService->getAllCategory();

        require_once "../app/views/rooms/create.php";
    }

    public function updateView()
    {
        $id = $_GET["room_id"];
        $data_rooms = $this->roomService->getRoomById($id);
        $data_category_rooms = $this->typeRoomService->getAllCategory();
        require_once "../app/views/rooms/update.php";
    }
    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Method Not Allowed");
        }
        $type_id = $_POST["room_type_id"];
        $room_number = $_POST["room_number"];
        $floor_number = $_POST["floor"];
        $room_status = $_POST["room_status"];

        $result = $this->roomService->addRoom(
            $type_id,
            $room_number,
            $floor_number,
            $room_status
        );

        if ($result === true) {
            $_SESSION["status"] = "success";
            $_SESSION["message_room"] = "Kamar berhasil ditambahkan!";

            header("Location: index.php?page=add-room");
            exit;
        } else {
            $_SESSION["status"] = "error";
            $_SESSION["message_room"] = "Gagal menambahkan kamar.";

            header("Location: index.php?page=add-room");
            exit;
        }
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Method Not Allowed");
        }
        $room_id = $_POST["room_id"];
        $type_id = $_POST["room_type_id"];
        $room_number = $_POST["room_number"];
        $floor_number = $_POST["floor"];
        $room_status = $_POST["room_status"];

        $result = $this->roomService->updateRoom(
            $room_id,
            $type_id,
            $room_number,
            $floor_number,
            $room_status
        );

        if ($result === true) {
            $_SESSION["status"] = "success";
            $_SESSION["message_room"] = "Kamar berhasil diupdate!";

            header("Location: index.php?page=rooms");
            exit;
        } else {
            $_SESSION["status"] = "error";
            $_SESSION["message_room"] = "Gagal update kamar.";

            header("Location: index.php?page=rooms");
            exit;
        }
    }

    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Method Not Allowed");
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
