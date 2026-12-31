<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connection to database
require_once "config/connection.php";

//Load ALL Models
require_once "models/Users.Model.php";
require_once "models/Reservation.Model.php";
require_once "models/Room.Model.php";
require_once "models/Type_Room.Model.php";
require_once "models/Guest.Model.php";
require_once "models/Payment.Model.php";

// Load ALL Services
require_once "services/Auth.Service.php";
require_once "services/Reservation.Service.php";
require_once "services/Dashboard.Service.php";
require_once "services/Room.Service.php";
require_once "services/Type_Room.Service.php";
require_once "services/Guest.Service.php";
require_once "services/User.Service.php";
require_once "services/Payment.Service.php";


//Load All Controllers
require_once "controllers/Auth.Controller.php";
require_once "controllers/Dashboard.Controller.php";
require_once "controllers/Reservation.Controller.php";
require_once "controllers/Room.Controller.php";
require_once "controllers/Type_Room.Controller.php";
require_once "controllers/Guest.Controller.php";
require_once "controllers/User.Controller.php";
require_once "controllers/Payment.Controller.php";
require_once "controllers/Invoice.Controller.php";
require_once "controllers/Housekeeper.Controller.php";


// Inisialisasi
$UsersModel = new UsersModel($connect);
$AuthService = new  AuthService($UsersModel);
$AuthController = new AuthController($AuthService);

$GuestModel = new GuestModel($connect);
$GuestService = new GuestService($GuestModel);
$GuestController = new GuestController($GuestService);

$TypeRoomModel = new TypeRoomModel($connect);
$TypeRoomService = new TypeRoomService($TypeRoomModel);
$TypeRoomController = new TypeRoomController($TypeRoomService);

$RoomModel = new RoomModel($connect);
$RoomService = new RoomService($RoomModel);
$RoomController = new RoomController($RoomService, $TypeRoomService);

$UserService = new UserService($UsersModel);
$UserController = new UserController($UserService);

$ReservationModel = new ReservationModel($connect);
$PaymentModel = new PaymentModel($connect);
$PaymentService = new PaymentService($PaymentModel, $ReservationModel);
$PaymentController = new PaymentController($PaymentService);

$ReservationService = new ReservationService($connect, $PaymentModel, $RoomModel, $GuestModel, $ReservationModel);
$ReservationController = new ReservationController($ReservationService, $GuestService, $RoomService, $TypeRoomService, $UserService);

$invoiceController = new InvoiceController($ReservationService);

$DashboardService = new DashboardService($ReservationModel, $RoomModel);
$DashboardController = new DashboardController($DashboardService, $PaymentService);
$HousekeeperController = new HousekeeperController($RoomService);
