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
            case 'GET':
                $UserController->myProfile();
                break;
        }
        break;

    case 'edit-profile':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        switch ($method) {
            case 'POST':
                $UserController->updateUser();
                break;
            case 'GET':
                $UserController->updateProfileView();
                break;
        }
        break;

    case 'users':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

        $UserController->index();
        break;

    case 'register':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

        switch ($method) {
            case 'POST':
                $UserController->create();
                break;
            case 'GET':
                $UserController->addUser();
                break;
        }
        break;

    case 'edit-user':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

        switch ($method) {
            case 'POST':
                $UserController->updateUser();
                break;
            case 'GET':
                $UserController->updateUserView();
                break;
        }
        break;

    case 'delete-user':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

        $UserController->deleteUser();
        break;


    // Side Bar

    case 'dashboard':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $DashboardController->index();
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

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

        switch ($method) {
            case 'POST':
                $RoomController->create();
                break;
            case 'GET':
                $RoomController->addRoom();
                break;
        }
        break;

    case 'edit-room':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

        switch ($method) {
            case 'POST':
                $RoomController->update();
                break;
            case 'GET':
                $RoomController->updateRoom();
                break;
        }
        break;


    //delete room
    case 'delete-room':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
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

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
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
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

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
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }
        $TypeRoomController->delete();
        break;


    // Guest
    // tampilan guest / tamu
    case 'guest':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $GuestController->index();
        break;

    case 'add-guest':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

        switch ($method) {
            case 'POST':
                $GuestController->create();
                break;
            case 'GET':
                $GuestController->addGuest();
                break;
        }
        break;

    case 'edit-guest':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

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
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

        $GuestController->delete();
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
                $ReservationController->addReservation();
                break;
        }
        break;

    case 'edit-reservation':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        switch ($method) {
            case 'POST':
                $ReservationController->update();
                break;
            case 'GET':
                $ReservationController->updateReservation();
                break;
        }
        break;

    case 'delete-reservation':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }
        $ReservationController->delete();
        break;

    //semua pembayaran
    case 'payment':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $PaymentController->index();
        break;

    case 'add-payment':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        switch ($method) {
            case 'POST':
                $PaymentController->create();
                break;
            case 'GET':
                $PaymentController->addPayment();
                break;
        }
        break;

    case 'edit-payment':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        switch ($method) {
            case 'POST':
                break;
            case 'GET':
                $PaymentController->updatePayment();
                break;
        }
        break;

    case 'delete-payment':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION["role"] != "admin") {
            header("Location: index.php?page=403");
            exit;
        }

        $PaymentController->delete();
        break;

    case 'check-in':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        switch ($method) {
            case 'POST':
                $ReservationController->checkIn();
                break;
        }
        break;
    case 'check-out':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        switch ($method) {
            case 'POST':
                $ReservationController->checkOut();
                break;
        }
        break;

    case 'invoice':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $invoiceController->index();
        break;

    // laporan 
    case 'report-rooms':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $RoomController->report();
        break;
    case 'report-payment':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $PaymentController->report();
        break;
    case 'report-guest':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $GuestController->report();
        break;
    case 'report-reservation':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $ReservationController->report();
        break;
    case 'report-users':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $RoomController->report();
        break;


    // housekeeping
    case 'housekeeping':
        if (!isset($_SESSION["full_name"])) {
            header("Location: index.php?page=login");
            exit;
        }
        switch ($method) {
            case 'POST':
                $HousekeeperController->update();
                break;
            case 'GET':
                $HousekeeperController->index();
                break;
        }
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
