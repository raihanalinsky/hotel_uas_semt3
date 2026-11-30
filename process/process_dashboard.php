<?php

require '../config/connection.php';

function GetData(mysqli $connect, string $sql, string $coloumn_name): int|float
{
    $stmt = $connect->prepare($sql);
    if (!$stmt) {
        throw new RuntimeException("Gagal Menyiapkan Query : " . $connect->error);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $row_result = $row[$coloumn_name] ?? 0;
    $stmt->close();

    return  $row_result;
}

function GetDashboardSummary(mysqli $connect): array
{
    return [
        "total_checkin" => (int) GetData(
            $connect,
            'SELECT COUNT(*) AS total_checkin FROM reservations WHERE check_in = curdate()',
            "total_checkin"
        ),

        "total_checkout" => (int) GetData(
            $connect,
            'SELECT COUNT(*) AS total_checkout FROM reservations WHERE check_in = curdate()',
            "total_checkout"
        ),
        "revenue" => (int) GetData(
            $connect,
            'SELECT sum(amount) AS revenue FROM payments WHERE date(payment_date) = curdate()',
            "revenue"
        ),
        "total_booking" => (int) GetData(
            $connect,
            'SELECT count(*) as total_booking FROM reservations',
            "total_booking"
        ),
        "booking_confirmed" => (int) GetData(
            $connect,
            'SELECT count(*) as booking_confirmed FROM reservations WHERE booking_status = "CONFIRMED"',
            "booking_confirmed"
        ),
        "booking_pending" => (int) GetData(
            $connect,
            'SELECT count(*) as booking_pending FROM reservations WHERE booking_status = "PENDING";',
            "booking_pending"
        ),
        "booking_cancelled" => (int) GetData(
            $connect,
            'SELECT count(*) as booking_cancelled FROM reservations WHERE booking_status = "PENDING";',
            "booking_cancelled"
        ),
        "total_rooms" => (int) GetData(
            $connect,
            'SELECT count(*) as total_rooms FROM rooms',
            "total_rooms"
        ),
        "available_rooms" => (int) GetData(
            $connect,
            'SELECT count(*) as available_rooms FROM rooms WHERE room_status = "AVAILABLE"',
            "available_rooms"
        ),
        "occoupied_room" => (int) GetData(
            $connect,
            'SELECT count(*) as occoupied_room FROM rooms WHERE room_status = "OCCUPIED"',
            "occoupied_room"
        ),
        "inactive_room" => (int) GetData(
            $connect,
            'SELECT count(*) as inactive_room FROM rooms WHERE room_status in ("INACTIVE", "MAINTENANCE");',
            "inactive_room"
        ),
    ];
}

date_default_timezone_set('Asia/Jakarta');

function getReservationChartByPeriod(mysqli $connect, string $period = 'week'): array
{
    $allowedPeriods = ['today', 'week', 'month', 'year', '5years', '10years'];
    if (!in_array($period, $allowedPeriods, true)) {
        $period = 'week';
    }

    $now = new DateTime('now', new DateTimeZone('Asia/Jakarta'));

    // Tentukan rentang waktu, format kelompok SQL, dan daftar bucket kosong
    $buckets = [];
    $sqlGroupExpr = '';
    $startFilter = '';
    $endFilter = null;

    switch ($period) {
        case 'today':
            $startFilter = $now->format('Y-m-d 00:00:00');
            $endFilter   = $now->format('Y-m-d 23:59:59');
            $sqlGroupExpr = "DATE_FORMAT(check_in, '%Y-%m-%d %H:00:00')";

            for ($h = 0; $h < 24; $h++) {
                $key = sprintf('%s %02d:00:00', $now->format('Y-m-d'), $h);
                $tsMs = strtotime($key) * 1000;
                $buckets[$key] = [$tsMs, 0];
            }
            break;

        case 'week':
            // Awal minggu (Senin) sampai akhir minggu (Minggu)
            $startOfWeek = clone $now;
            $startOfWeek->modify('monday this week')->setTime(0, 0, 0);
            $endOfWeek = clone $startOfWeek;
            $endOfWeek->modify('+6 days')->setTime(23, 59, 59);

            $startFilter = $startOfWeek->format('Y-m-d H:i:s');
            $endFilter   = $endOfWeek->format('Y-m-d H:i:s');
            $sqlGroupExpr = "DATE(check_in)";

            for ($d = 0; $d < 7; $d++) {
                $tgl = (clone $startOfWeek)->modify("+{$d} days")->format('Y-m-d');
                $buckets[$tgl] = [strtotime($tgl . ' 00:00:00') * 1000, 0];
            }
            break;

        case 'month':
            $daysInMonth = (int) $now->format('t');
            $yearMonth   = $now->format('Y-m');
            $startFilter = "{$yearMonth}-01 00:00:00";
            $endFilter   = "{$yearMonth}-{$daysInMonth} 23:59:59";
            $sqlGroupExpr = "DATE(check_in)";

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $tgl = sprintf('%s-%02d', $yearMonth, $day);
                $buckets[$tgl] = [strtotime($tgl . ' 00:00:00') * 1000, 0];
            }
            break;

        case 'year':
            $currentYear = $now->format('Y');
            $startFilter = "{$currentYear}-01-01 00:00:00";
            $endFilter   = "{$currentYear}-12-31 23:59:59";
            $sqlGroupExpr = "DATE_FORMAT(check_in, '%Y-%m')";

            for ($m = 1; $m <= 12; $m++) {
                $ym = sprintf('%s-%02d', $currentYear, $m);
                $buckets[$ym] = [strtotime($ym . '-01 00:00:00') * 1000, 0];
            }
            break;

        case '5years':
        case '10years':
            $spanYears  = ($period === '5years') ? 5 : 10;
            $endYear    = (int) $now->format('Y');
            $startYear  = $endYear - ($spanYears - 1);
            $startFilter = "{$startYear}-01-01 00:00:00";
            $endFilter   = "{$endYear}-12-31 23:59:59";
            $sqlGroupExpr = "YEAR(check_in)";

            for ($y = $startYear; $y <= $endYear; $y++) {
                $buckets[(string) $y] = [strtotime("{$y}-01-01 00:00:00") * 1000, 0];
            }
            break;
    }

    $sql = "
        SELECT {$sqlGroupExpr} AS bucket_key, COUNT(*) AS jumlah
        FROM reservations
        WHERE check_in BETWEEN ? AND ?
        GROUP BY bucket_key
        ORDER BY bucket_key ASC
    ";

    $stmt = $connect->prepare($sql);
    if (!$stmt) {
        throw new RuntimeException('Gagal menyiapkan query: ' . $connect->error);
    }

    $stmt->bind_param('ss', $startFilter, $endFilter);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $key = (string) $row['bucket_key'];
        if (isset($buckets[$key])) {
            $buckets[$key][1] = (int) $row['jumlah'];
        }
    }
    $stmt->close();

    return array_values($buckets);
}

$selectedPeriod = $_GET['period'] ?? 'week';
$chartData = getReservationChartByPeriod($connect, $selectedPeriod);

$summary = GetDashboardSummary($connect);

$total_checkin = $summary["total_checkin"];
$total_checkout = $summary["total_checkout"];
$revenue = $summary["revenue"];
$total_booking = $summary["total_booking"];
$total_confirmed = $summary["booking_confirmed"];
$total_pending = $summary["booking_pending"];
$total_cancelled = $summary["booking_cancelled"];
$total_all_rooms = $summary["total_rooms"];
$total_available_rooms = $summary["available_rooms"];
$total_occoupied_room = $summary["occoupied_room"];
$total_inactive_room  = $summary["inactive_room"];
