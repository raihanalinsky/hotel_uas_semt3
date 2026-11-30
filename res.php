<?php
// Asumsi session & koneksi sudah dimuat lewat index.php (atau require di awal halaman)
$errorMsg = $_SESSION['error_message'] ?? '';
$successMsg = $_SESSION['success_message'] ?? '';
unset($_SESSION['error_message'], $_SESSION['success_message']);
?>
<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Mercure Centre</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="4x4" href="assets/images/mercure.png">
    <!-- Custom CSS -->
    <link href="assets/libs/flot/css/float-chart.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="dist/css/style.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        #reservation-flot-chart {
            width: 100%;
            height: 340px;
            margin-top: 16px;
        }

        .filter-bar {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        @media (max-width: 767.98px) {
            .topbar .navbar-header {
                width: 100%;
                max-width: 100%;
                min-width: 0;
                padding-right: 12px;
            }
        }
    </style>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>
<div class="col-md-12">
    <div class="card">
        <div class="card-body p-4">
            <h4 class="card-title mb-4">Buat Pesanan Kamar (Resepsionis)</h4>

            <?php if ($errorMsg !== ''): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
            <?php endif; ?>

            <?php if ($successMsg !== ''): ?>
                <div class="alert alert-success"><?= htmlspecialchars($successMsg) ?></div>
            <?php endif; ?>

            <form action="process/process_booking.php" method="POST" class="form-horizontal">
                <!-- 1. DATA TAMU (TAB TAMU BARU / TAMU TERDAFTAR) -->
                <h5 class="mb-3">1. Data Tamu</h5>

                <ul class="nav nav-tabs mb-3" id="guestTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="new-guest-tab" data-bs-toggle="tab"
                            data-bs-target="#new-guest-pane" type="button" role="tab"
                            onclick="document.getElementById('guest_mode').value='new'">
                            Tamu Baru
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="old-guest-tab" data-bs-toggle="tab"
                            data-bs-target="#old-guest-pane" type="button" role="tab"
                            onclick="document.getElementById('guest_mode').value='existing'">
                            Tamu Terdaftar
                        </button>
                    </li>
                </ul>

                <input type="hidden" name="guest_mode" id="guest_mode" value="new">

                <div class="tab-content mb-4" id="guestTabContent">
                    <!-- Tab Tamu Baru -->
                    <div class="tab-pane fade show active" id="new-guest-pane" role="tabpanel">
                        <div class="border rounded p-3 mb-3 bg-light">
                            <div class="form-group row mb-0 align-items-center">
                                <label for="full_name" class="col-sm-2 text-start col-form-label">Nama Lengkap</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control bg-white" id="full_name" name="full_name" placeholder="Nama lengkap tamu">
                                </div>
                            </div>
                        </div>

                        <div class="border rounded p-3 mb-3 bg-light">
                            <div class="form-group row mb-0 align-items-center">
                                <label for="phone" class="col-sm-2 text-start col-form-label">No. HP</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control bg-white" id="phone" name="phone" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                        </div>

                        <div class="border rounded p-3 mb-3 bg-light">
                            <div class="form-group row mb-0 align-items-center">
                                <label for="id_type" class="col-sm-2 text-start col-form-label">Jenis Identitas</label>
                                <div class="col-sm-5">
                                    <select class="form-select bg-white" id="id_type" name="id_type">
                                        <option value="" disabled selected>-- Pilih Identitas --</option>
                                        <option value="KTP">KTP</option>
                                        <option value="PASPOR">PASPOR</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="border rounded p-3 mb-3 bg-light">
                            <div class="form-group row mb-0 align-items-center">
                                <label for="id_number" class="col-sm-2 text-start col-form-label">No. Identitas</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control bg-white" id="id_number" name="id_number" placeholder="Nomor NIK / Paspor">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Tamu Terdaftar -->
                    <div class="tab-pane fade" id="old-guest-pane" role="tabpanel">
                        <div class="border rounded p-3 mb-3 bg-light">
                            <div class="form-group row mb-0 align-items-center">
                                <label for="guest_id" class="col-sm-2 text-start col-form-label">Pilih Tamu</label>
                                <div class="col-sm-5">
                                    <select class="form-select bg-white" id="guest_id" name="guest_id">
                                        <option value="" disabled selected>-- Cari / Pilih Tamu --</option>
                                        <!-- Contoh opsi; idealnya di-loop dari tabel guests -->
                                        <option value="1">Andi Pratama - 081234567890</option>
                                        <option value="2">Siti Rahma - 085611223344</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- 2. DETAIL KAMAR & TANGGAL -->
                <h5 class="mb-3">2. Detail Kamar &amp; Menginap</h5>

                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="form-group row mb-0 align-items-center">
                        <label for="check_in" class="col-sm-2 text-start col-form-label">Check-In</label>
                        <div class="col-sm-5">
                            <input type="date" class="form-control bg-white" id="check_in" name="check_in" required>
                        </div>
                    </div>
                </div>

                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="form-group row mb-0 align-items-center">
                        <label for="check_out" class="col-sm-2 text-start col-form-label">Check-Out</label>
                        <div class="col-sm-5">
                            <input type="date" class="form-control bg-white" id="check_out" name="check_out" required>
                        </div>
                    </div>
                </div>

                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="form-group row mb-0 align-items-center">
                        <label for="room_id" class="col-sm-2 text-start col-form-label">Pilih Kamar</label>
                        <div class="col-sm-5">
                            <select class="form-select bg-white" id="room_id" name="room_id" required>
                                <option value="" data-price="0" disabled selected>-- Pilih Kamar --</option>
                                <!-- Contoh opsi; data-price bisa diambil dari join rooms + room_types -->
                                <option value="101" data-price="550000">Kamar 101 - Deluxe (Rp 550.000/malam)</option>
                                <option value="102" data-price="750000">Kamar 102 - Executive (Rp 750.000/malam)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="border rounded p-3 mb-4 bg-light">
                    <div class="form-group row mb-0 align-items-center">
                        <label class="col-sm-2 text-start col-form-label">Estimasi Biaya</label>
                        <div class="col-sm-5">
                            <div class="fw-bold" id="preview_summary">0 malam — Rp 0</div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- 3. PEMBAYARAN AWAL -->
                <h5 class="mb-3">3. Pembayaran Awal (Opsional)</h5>

                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="form-group row mb-0 align-items-center">
                        <label for="pay_amount" class="col-sm-2 text-start col-form-label">Nominal Bayar</label>
                        <div class="col-sm-5">
                            <input type="number" class="form-control bg-white" id="pay_amount" name="pay_amount" min="0" step="1000" value="0">
                        </div>
                    </div>
                </div>

                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="form-group row mb-0 align-items-center">
                        <label for="pay_method" class="col-sm-2 text-start col-form-label">Metode Bayar</label>
                        <div class="col-sm-5">
                            <select class="form-select bg-white" id="pay_method" name="pay_method">
                                <option value="cash">Tunai (Cash)</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS / EDC</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-3 mt-4">
                    <button type="submit" class="btn btn-primary">Simpan Reservasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function() {
        const checkInEl = document.getElementById('check_in');
        const checkOutEl = document.getElementById('check_out');
        const roomEl = document.getElementById('room_id');
        const previewEl = document.getElementById('preview_summary');

        function updatePreview() {
            const d1 = new Date(checkInEl.value);
            const d2 = new Date(checkOutEl.value);
            const selectedOption = roomEl.options[roomEl.selectedIndex];
            const pricePerNight = Number(selectedOption?.dataset.price || 0);

            let nights = 0;
            if (checkInEl.value && checkOutEl.value && d2 > d1) {
                nights = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
            }

            const total = nights * pricePerNight;
            previewEl.textContent = `${nights} malam — Rp ${total.toLocaleString('id-ID')}`;
        }

        checkInEl.addEventListener('change', updatePreview);
        checkOutEl.addEventListener('change', updatePreview);
        roomEl.addEventListener('change', updatePreview);
    })();
</script>