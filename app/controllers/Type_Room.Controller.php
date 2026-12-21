<?php

class TypeRoomController
{
    public function __construct(
        private TypeRoomService $type_room_Service
    ) {}

    // Menampilkan seluruh kategori
    public function index()
    {
        $categories = $this->type_room_Service->getAllCategory();

        require_once "../app/views/type_room/index.php";
    }

    // Menampilkan form tambah
    public function createTypeRoom()
    {
        require_once "../app/views/type_room/create.php";
    }

    // Memproses penambahan kategori
    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=405");
        }

        $type_name = $_POST["type_name"] ?? "";
        $description = $_POST["description"] ?? "";
        $cost_per_night = $_POST["cost_per_night"] ?? "";
        $capacity = $_POST["capacity"] ?? "";

        $result = $this->type_room_Service->addCategory($type_name, $description, $cost_per_night, $capacity);

        $_SESSION["status"] = $result["status"];
        $_SESSION["message_category"] = $result['message'];

        header("Location: index.php?page=add-category-room");
        exit;
    }

    public function updateTypeRoom()
    {
        if (!empty($_GET["room_type_id"])) {
            unset($_SESSION["data"]);
            $id = $_GET["room_type_id"];

            $cek = $this->type_room_Service->findTypeById($id);
            if ($cek["status"] != "success") {
                $_SESSION["status"] = $cek["status"];
                $_SESSION["message_category"] = $cek["message"];
                header("Location: index.php?page=category-room");
                exit;
            }

            $_SESSION["data"] = $cek["data"];
            header("Location: index.php?page=edit-room-category");
            exit;
        }

        $data = $_SESSION["data"] ?? [];
        require_once "../app/views/type_room/update.php";
    }
    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=405");
        }

        $id = $_POST["room_type_id"] ?? "";
        $type_name = $_POST["type_name"] ?? "";
        $description = $_POST["description"] ?? "";
        $cost_per_night = $_POST["cost_per_night"] ?? "";
        $capacity = $_POST["capacity"] ?? "";

        $result = $this->type_room_Service->updateTypeRoom($type_name, $description, $cost_per_night, $capacity, $id);

        $_SESSION["status"] = $result["status"];
        $_SESSION["message_category"] = $result["message"];

        header("Location: index.php?page=category-room");
    }
    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=405");
        }

        $id = $_POST["room_type_id"] ?? "";

        $result = $this->type_room_Service->deleteTypeRoom($id);

        $_SESSION["status"] = $result["status"];
        $_SESSION["message_category"] = $result["message"];

        header("Location: index.php?page=category-room");
    }
}
