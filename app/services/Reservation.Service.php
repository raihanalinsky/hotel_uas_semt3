<?php

class ReservationService
{
    public function __construct(private mysqli $connect, private ReservationModel $reservationModel)
    {
    } 

    public function createReservation($data){}

    
}