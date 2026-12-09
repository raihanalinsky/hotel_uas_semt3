<?php

class DashboardService
{
    public function __construct(private ReservationModel $reservationModel, private RoomModel $roomModel) {}
    public function getAllReservationToday($param)
    {
        $check_today = $this->reservationModel->countAllGuestsToday($param);

        return $check_today;
    }

    public function getAllPaymentsToday()
    {
        return $this->reservationModel->sumAllPaymentsToday();
    }

    public function getAllReservation()
    {
        return [
            "total_booking" => $this->reservationModel->countAllReservationByStatus(),
            "booked" => $this->reservationModel->countAllReservationByStatus('BOOKED'),
            "booking_checked_in" => $this->reservationModel->countAllReservationByStatus('checked_in'),
            "booking_checked_out" => $this->reservationModel->countAllReservationByStatus('checked_out'),
            "booking_cancelled" => $this->reservationModel->countAllReservationByStatus('cancelled'),
        ];
    }

    public function getAllRoomsByStatus()
    {
        return [
            'all_room' => $this->roomModel->countAllRoomsByRoomStatus(),
            'available' => $this->roomModel->countAllRoomsByRoomStatus("AVAILABLE"),
            'occupied' => $this->roomModel->countAllRoomsByRoomStatus("occupied"),
            'maintenance' => $this->roomModel->countAllRoomsByRoomStatus("maintenance"),
            'inactive' => $this->roomModel->countAllRoomsByRoomStatus("inactive"),
        ];
    }
}
