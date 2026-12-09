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
    public function createView()
    {
        require_once "../app/views/type_room/create.php";
    }

    // Memproses penambahan kategori
    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Method Not Allowed");
        }

        $type_name = $_POST["type_name"] ?? "";
        $description = $_POST["description"] ?? "";
        $cost_per_night = $_POST["cost_per_night"] ?? "";
        $capacity = $_POST["capacity"] ?? "";

        $result = $this->type_room_Service->addCategory(
            $type_name,
            $description,
            $cost_per_night,
            $capacity
        );

        if ($result === true) {
            $_SESSION["status"] = "success";
            $_SESSION["message_category"] = "Kategori kamar berhasil ditambahkan!";

            header("Location: index.php?page=add-category-room");
            exit;
        } else {
            $_SESSION["status"] = "error";
            $_SESSION["message_category"] = "Gagal menambahkan kategori kamar.";

            header("Location: index.php?page=add-category-room");
            exit;
        }
    }

    public function updateView()
    {
        $id = $_GET["room_type_id"];
        $result = $this->type_room_Service->findTypeById($id);
        require_once "../app/views/type_room/update.php";
    }
    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Method Not Allowed");
        }

        $id = $_POST["room_type_id"] ?? "";
        $type_name = $_POST["type_name"] ?? "";
        $description = $_POST["description"] ?? "";
        $cost_per_night = $_POST["cost_per_night"] ?? "";
        $capacity = $_POST["capacity"] ?? "";

        $result = $this->type_room_Service->updateTypeRoom(
            $type_name,
            $description,
            $cost_per_night,
            $capacity,
            $id
        );

        if ($result === true) {
            $_SESSION["status"] = "success";
            $_SESSION["message_category"] = "Kategori kamar berhasil diubah!";

            header("Location: index.php?page=category-room");
            exit;
        } else {
            $_SESSION["status"] = "error";
            $_SESSION["message_category"] = "Gagal mengedit kategori kamar.";

            header("Location: index.php?page=category-room");
            exit;
        }
    }
    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Method Not Allowed");
        }

        $id = $_POST["room_type_id"] ?? "";

        $result = $this->type_room_Service->deleteTypeRoom($id);

        if ($result === true) {
            $_SESSION["status"] = "success";
            $_SESSION["message_category"] = "Kategori kamar berhasil dihapus!";

            header("Location: index.php?page=category-room");
            exit;
        } else {
            $_SESSION["status"] = "error";
            $_SESSION["message_category"] = "Gagal menghapus kategori kamar.";

            header("Location: index.php?page=category-room");
            exit;
        }
    }
}
