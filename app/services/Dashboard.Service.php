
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
                ->getCheckinToday();

            $checkout_today = $this->reservationModel
                ->getCheckoutToday();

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
