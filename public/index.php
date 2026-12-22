<?php

require_once "../app/bootstrap.php";

//Routing
$page = $_GET["page"] ?? "login";
$method = $_SERVER["REQUEST_METHOD"];

switch ($page) {

    //authentikasi
    case 'login':
        if (isset($_SESSION["full_name"])) {
            header("Location: index.php?page=dashboard");
            exit;
        }

        switch ($method) {
            case 'POST':
                $AuthController->login();
                break;

            case 'GET':
                $AuthController->index();
                break;
        }

    case 'logout':
        $AuthController->logout();
        break;


    case 'my-profile':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        switch ($method) {
            case 'POST':
                $UserController->updateProfile();
                break;
            case 'GET':
                $UserController->index();
                break;
        }
        break;

    // Side Bar

    case 'dashboard':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $DashboardController->index();
        break;


    // reservasi

    //seluruh reservasi yang ada

    case 'reservation':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $ReservationController->index();
        break;

    //add reservasi
    case 'add-reservation':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        switch ($method) {
            case 'POST':
                $ReservationController->create();
                break;
            case 'GET':
                $ReservationController->addViewReservation();
                break;
        }
        break;



    // room

    //tampilan Seluruh data Ruangan / Kamar
    case 'rooms':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        $RoomController->index();
        break;

    // tampilan untuk menambahkan kamar
    case 'add-room':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        switch ($method) {
            case 'POST':
                $RoomController->create();
                break;
            case 'GET':
                $RoomController->addViewRoom();
                break;
        }
        break;

    case 'edit-room':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        switch ($method) {
            case 'POST':
                $RoomController->update();
                break;
            case 'GET':
                $RoomController->updateView();
                break;
        }
        break;


    //delete room
    case 'delete-room':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        $RoomController->delete();
        break;



    // kategori room

    //tampilan seluruh data kategori kamar
    case 'category-room':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        $TypeRoomController->index();
        break;

    //menambahkan kategori kamar
    case 'add-category-room':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        switch ($method) {
            case 'POST':
                $TypeRoomController->create();
                break;
            case 'GET':
                $TypeRoomController->createTypeRoom();
                break;
        }
        break;

    //edit kategori room

    case 'edit-room-category':
        switch ($method) {
            case 'POST':
                $TypeRoomController->update();
                break;
            case 'GET':
                $TypeRoomController->updateTypeRoom();
                break;
        }
        break;

    //delete kategori

    case 'delete-room-category':
        $TypeRoomController->delete();
        break;


    // Guest
    // tampilan guest / tamu
    case 'guest':
        $GuestController->index();
        break;

    case 'add-guest':

        switch ($method) {
            case 'POST':
                $GuestController->create();
                break;
            case 'GET':
                $GuestController->createGuest();
                break;
        }
        break;

    case 'edit-guest':
        switch ($method) {
            case 'POST':
                $GuestController->update();
                break;
            case 'GET':
                $GuestController->updateGuest();
                break;
        }

        break;

    case 'delete-guest':
        $GuestController->delete();
        break;


    // Default

    case '405':
        http_response_code(405);
        require_once "../app/html/ltr/error-405.html";
        break;

    case '403':
        http_response_code(403);
        require_once "../app/html/ltr/error-403.html";
        break;

    default:
        http_response_code(404);
        require_once "../app/html/ltr/error-404.html";
        break;
}
