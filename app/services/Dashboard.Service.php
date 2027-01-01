
<?php

class DashboardService
{
    public function __construct(
        private ReservationModel $reservationModel,
        private RoomModel $roomModel,
        private PaymentModel $paymentModel
    ) {}

    /**
     * Mengambil seluruh data dashboard.
     */
    public function getDashboardData(string $period): array
    {
        try {

            // =================================
            // AKTIVITAS HARI INI
            // =================================

            $checkin_today = $this->reservationModel
                ->countCheckinToday();

            $checkout_today = $this->reservationModel
                ->countCheckoutToday();

            $revenue_today = $this->paymentModel
                ->getRevenueToday();


            // =================================
            // RINGKASAN BOOKING
            // =================================

            $data_reservation = $this->reservationModel
                ->getReservationSummary();


            // =================================
            // STATUS KAMAR
            // =================================

            $data_rooms = $this->roomModel
                ->getRoomSummary();

            $dirty_room = $this->roomModel->getAllRoomsByStatus('dirty');
            $maintenance_room = $this->roomModel->getAllRoomsByStatus('maintenance');

            // =================================
            // ringkasan transaksi
            // =================================

            $data_last_booked = $this->reservationModel->getBookedTopLast5();
            $data_last_check_in = $this->reservationModel->getCheckInTopLast5();
            $data_last_check_out = $this->reservationModel->getCheckOutTopLast5();

            $data_last_payment = $this->paymentModel->getAllPaymentTop5();

            // =================================
            // CASH FLOW
            // =================================

            $cashFlowData = $this->paymentModel
                ->getCashFlowData($period);


            // Format data untuk Flot Chart
            $chartData = $this->formatCashFlowChart(
                $cashFlowData
            );


            return [
                "status" => "success",
                "message" => "Data dashboard berhasil diambil.",
                "data" => [
                    "checkin_today" => $checkin_today,
                    "checkout_today" => $checkout_today,
                    "revenue_today" => $revenue_today,

                    "data_reservation" => $data_reservation,
                    "data_rooms" => $data_rooms,

                    "data_last_booked" => $data_last_booked,
                    "data_last_check_in" => $data_last_check_in,
                    "data_last_check_out" => $data_last_check_out,

                    "dirty_room" => $dirty_room,
                    "maintenance_room" => $maintenance_room,

                    "data_last_payment" => $data_last_payment,

                    "period" => $period,
                    "cashFlowData" => $cashFlowData,
                    "chartData" => $chartData
                ]
            ];
        } catch (Throwable $e) {

            error_log(
                "DashboardService Error: " . $e->getMessage()
            );

            return [
                "status" => "error",
                "message" => "Gagal mengambil data dashboard."
            ];
        }
    }


    /**
     * Mengubah tanggal menjadi timestamp
     * untuk kebutuhan Flot Chart.
     */

    private function formatCashFlowChart(array $cashFlowData): array
    {
        $chartData = [];

        $timezone = new DateTimeZone("Asia/Jakarta");

        foreach ($cashFlowData as $item) {

            $date = new DateTimeImmutable(
                $item["date"],
                $timezone
            );

            $timestamp = $date->getTimestamp() * 1000;

            $chartData[] = [
                $timestamp,
                (float) $item["revenue"]
            ];
        }

        return $chartData;
    }
}
