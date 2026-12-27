<?php

$data_payment = $data_payment ?? [];
$remaining_payment = $remaining_payment ?? 0;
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
                                Edit Pembayaran
                            </h4>

                            <small class="text-muted">
                                Edit Pembayaran secara Real Time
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
                                            Pembayaran
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item active">
                                        Edit Pembayaran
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
                                action="index.php?page=edit-payment">
                                <div class="form-group">
                                    <label for="reservation_id">Reservasi</label>

                                    <input type="text" class="form-control" readonly value="RES-<?= $data_payment["reservation_id"] ?>">
                                    <input type="hidden" name="reservation_id" readonly value="<?= $data_payment["reservation_id"] ?>">
                                </div>



                                <div class="form-group">
                                    <label for="remaining_payment">
                                        Total Bill
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="remaining_payment"
                                        name="remaining_payment"
                                        placeholder="Total Bill"
                                        value="Rp.<?= number_format($data_payment["total_bill"]) ?>"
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
                                        value="Rp.<?= number_format($remaining_payment) ?>"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label for="identity_number">
                                        Metode Pembayaran
                                    </label>

                                    <select name="payment_method" id="payment_method" class="form-select" autocomplete="off" required>
                                        <option value="" selected disabled>Pilih Tipe Pembayaran</option>
                                        <option value="transfer" <?= $data_payment["payment_method"] == "transfer" ? "selected" : "" ?>>Transfer</option>
                                        <option value="card" <?= $data_payment["payment_method"] == "card" ? "selected" : "" ?>>Kartu</option>
                                        <option value="cash" <?= $data_payment["payment_method"] == "cash" ? "selected" : "" ?>>Uang Tunai</option>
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
                                        value="<?= $data_payment["amount"] ?>"
                                        placeholder="Masukkan Jumlah Pembayaran">
                                </div>
                                <button type="submit"
                                    class="btn btn-primary me-2">
                                    Bayar
                                </button>

                                <a href="index.php?page=payment"
                                    class="btn btn-warning">
                                    Batal
                                </a>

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