<?php


class ReservationController
{
    public function __construct(private ReservationService $reservationService)
    {
    }

    public function index(){
        require_once "../app/views/reservation/booking.php";
    }
}