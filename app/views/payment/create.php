<?php

$remaining_payment = $remaining_payment ?? [];
$reservation_data = $reservation_data ?? [];
?>

<head>
    <link rel="stylesheet"
        href="assets/libs/select2/dist/css/select2.min.css">
</head>
<?php
include "../app/layouts/navbar.php"; ?>

<body>
    <?php if (isset($_SESSION["status"])) { ?>

        <script>
            Swal.fire({

                icon: '<?= $_SESSION["status"] ?>',
                title: '<?= $_SESSION["status"] === "success" ? "Berhasil" : "Gagal" ?>',
                text: '<?= $_SESSION["message"] ?>',
                confirmButtonText: 'oke'
            });
        </script>

        <?php
        // Hapus session setelah ditampilkan
        unset($_SESSION["message"]);
        unset($_SESSION["status"]);
        ?>
    <?php } ?>

    <!-- Preloader -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <!-- Sidebar -->
    <?php include "../app/layouts/sidebar.php"; ?>

    <!-- Main Wrapper -->
    <div class="page-wrapper">

        <!-- Container Fluid -->
        <div class="container-fluid">

            <!-- Breadcrumb -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-12 d-flex no-block align-items-center">

                        <div>
                            <h4 class="page-title mb-0">
                                Tambah Pembayaran
                            </h4>

                            <small class="text-muted">
                                Menambah Pembayaran secara Real Time
                            </small>
                        </div>

                        <div class="ms-auto text-start">

                            <nav aria-label="breadcrumb">

                                <ol class="breadcrumb mb-0">

                                    <li class="breadcrumb-item">
                                        <a href="index.php?page=dashboard">
                                            Home
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item">
                                        <a href="index.php?page=payment">
                                            Pembayran
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item active">
                                        Tambah Pembayaran
                                    </li>

                                </ol>

                            </nav>

                        </div>

                    </div>
                </div>
            </div>

            <!-- Form Kategori Kamar -->
            <div class="row">

                <div class="col-md-12 p-4">

                    <div class="card">
                        <div class="border"></div>

                        <!-- Form -->
                        <div class="card-body">

                            <form method="POST"
                                action="index.php?page=add-payment">
                                <div class="form-group">
                                    <label for="reservation_id">Reservasi</label>

                                    <select name="reservation_id" id="reservation_id"
                                        class="form-select select2" required>

                                        <option value="">Pilih Nomor Reservasi</option>

                                        <?php foreach ($reservation_data as $row): ?>
                                            <?php if($row["total_paid"] < $row["total_bill"]){ ?>
                                            <?php $remaining = max(0, $row["total_bill"] - $row["total_paid"]); ?>
                                            <option value="<?= $row['reservation_id'] ?>" 
                                            data-remaining="<?= $remaining ?>"
                                            data-identity_number="<?= $row["identity_number"] ?>"
                                            data-full_name="<?= $row["full_name"] ?>"
                                            data-room_number="<?= $row["room_number"] ?>"
                                            data-check_in="<?= $row["check_in"] ?>"
                                            data-check_out="<?= $row["check_out"] ?>"
                                            >
                                                Nomor Reservasi :
                                                <?= htmlspecialchars($row['reservation_id']) ?> | Nomor Kamar :
                                                <?= htmlspecialchars($row['room_number']) ?>
                                            </option>
                                        <?php } endforeach; ?>

                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="identity_number">
                                        Nomor Identitas
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="identity_number"
                                        name="identity_number"
                                        placeholder="Nomor Identitas"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label for="full_name">
                                        Nama Tamu
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="full_name"
                                        name="full_name"
                                        placeholder="Nama Lengkap Tamu"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label for="room_number">
                                        Nomor Kamar
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="room_number"
                                        name="room_number"
                                        placeholder="Nomor Kamar"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label for="check_in">
                                        Check In
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="check_in"
                                        name="check_in"
                                        placeholder="Tanggal Check In"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label for="check_out">
                                        Check Out
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="check_out"
                                        name="check_out"
                                        placeholder="Tanggal Check Out"
                                        readonly>
                                </div>



                                <div class="form-group">
                                    <label for="remaining_payment">
                                        Sisa Pembayaran
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="remaining_payment"
                                        name="remaining_payment"
                                        placeholder="Sisa Pembayaran"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label for="identity_number">
                                        Metode Pembayaran
                                    </label>

                                    <select name="payment_method" id="payment_method" class="form-select" autocomplete="off" required>
                                        <option value="" selected disabled>Pilih Tipe Pembayaran</option>
                                        <option value="transfer">Transfer</option>
                                        <option value="card">Kartu</option>
                                        <option value="cash">Uang Tunai</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="amount">
                                        Jumlah Pembayaran
                                    </label>

                                    <input
                                        required
                                        type="number"
                                        class="form-control"
                                        min="100000"
                                        id="amount"
                                        name="amount"
                                        placeholder="Masukkan Jumlah Pembayaran">
                                </div>
                                <button type="submit"
                                    class="btn btn-primary me-2">
                                    Bayar
                                </button>

                                <button type="reset"
                                    class="btn btn-warning">
                                    Batal
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Footer -->
            <?php include "../app/layouts/footer.php"; ?>

        </div>
        <!-- End Container Fluid -->

    </div>
    <!-- End Page Wrapper -->

    <!-- End Main Wrapper -->
    </div>
    <script src="assets/libs/jquery/dist/jquery.min.js"></script>

    <script src="assets/libs/select2/dist/js/select2.full.min.js"></script>
    <script>
        $(document).ready(function() {

            $('.select2').select2({
                width: '100%',
                placeholder: 'Pilih Reservasi'
            });

            $('#reservation_id').on('change', function() {

                const option = $(this).find(':selected');

                
                if (!$(this).val()) {
                    $('#remaining_payment, #identity_number, #full_name, #room_number, #check_in, #check_out').val('');
                    return;
                }
                
                const remaining = Number(option.attr('data-remaining'));
                const idNum = option.attr('data-identity_number');
                const fullName = option.attr('data-full_name');
                const roomNumber = option.attr('data-room_number');
                const checkIn = option.attr('data-check_in');
                const checkOut = option.attr('data-check_out');

                $('#identity_number').val(idNum);
                $('#full_name').val(fullName);
                $('#room_number').val(roomNumber);
                $('#check_in').val(checkIn);
                $('#check_out').val(checkOut);
                $('#remaining_payment').val(
                    new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        maximumFractionDigits: 0
                    }).format(remaining)
                );

            });

        });
    </script>
</body>

</html>