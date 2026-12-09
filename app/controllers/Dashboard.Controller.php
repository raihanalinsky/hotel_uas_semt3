<?php

class DashboardController
{
    public function __construct(private DashboardService $dashboardService) {}

    public function index()
    {
        $checkin_today = $this->dashboardService->getAllReservationToday('check_in');
        $checkout_today = $this->dashboardService->getAllReservationToday('check_out');
        $revenue_today = $this->dashboardService->getAllPaymentsToday();
        $data_booking = $this->dashboardService->getAllReservation();
        $data_room = $this->dashboardService->getAllRoomsByStatus();

        require_once "../app/views/dashboard/dashboard.php";
        exit;
    }
}
