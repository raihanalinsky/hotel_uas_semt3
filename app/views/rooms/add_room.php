
<?php include "../app/layouts/navbar.php"; ?>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->

        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <?php include "../app/layouts/sidebar.php"; ?>
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-12 d-flex no-block align-items-center">
                        <div>
                            <h4 class="page-title mb-0">Booking Kamar</h4>
                            <small class="text-muted">Membuat Pesanan Kamar secara Real Time</small>
                        </div>
                        <div class="ms-auto text-start">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Booking</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 p-4">
                <div class="card">
                    <div class="card-body">
                        <ul class="nav nav-tabs mb-4" id="bookingTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-new-guest" data-bs-toggle="tab"
                                    data-bs-target="#pane-new-guest" type="button" role="tab"
                                    aria-controls="pane-new-guest" aria-selected="true">
                                    Tamu Baru
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-old-guest" data-bs-toggle="tab"
                                    data-bs-target="#pane-old-guest" type="button" role="tab"
                                    aria-controls="pane-old-guest" aria-selected="false">
                                    Tamu Terdaftar
                                </button>
                            </li>
                        </ul>

                        <form class="form-horizontal" method="POST" action="process/process_booking.php">
                            <input type="hidden" name="guest_mode" id="guest_mode" value="new">

                            <div class="tab-content" id="bookingTabsContent">
                                <!-- TAB 1: TAMU BARU -->
                                <div class="tab-pane fade show active" id="pane-new-guest" role="tabpanel"
                                    aria-labelledby="tab-new-guest">
                                    <div class="form-group row mb-3">
                                        <label for="fname" class="col-sm-2 text-start control-label col-form-label">Full Name</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="fname" name="full_name" placeholder="Full Name Here">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-3">
                                        <label for="email" class="col-sm-2 text-start control-label col-form-label">Email</label>
                                        <div class="col-sm-5">
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Email Here">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-3">
                                        <label for="phone" class="col-sm-2 text-start control-label col-form-label">Phone</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone Here">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-3">
                                        <label for="id_type" class="col-sm-2 text-start control-label col-form-label">ID Type</label>
                                        <div class="col-sm-5">
                                            <select class="form-select shadow-none" id="id_type" name="id_type">
                                                <option value="" disabled selected>Select</option>
                                                <option value="KTP">KTP</option>
                                                <option value="PASPOR">PASPOR</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-3">
                                        <label for="identity_number" class="col-sm-2 text-start control-label col-form-label">
                                            Nomor Identitas
                                        </label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="identity_number" name="identity_number" placeholder="Nomor Identitas Here">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-3">
                                        <label for="message" class="col-sm-2 text-start control-label col-form-label">Alamat</label>
                                        <div class="col-sm-5">
                                            <textarea class="form-control" id="message" name="address" rows="3" placeholder="Alamat Here"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- TAB 2: TAMU TERDAFTAR -->
                                <div class="tab-pane fade" id="pane-old-guest" role="tabpanel"
                                    aria-labelledby="tab-old-guest">
                                    <div class="form-group row mb-3">
                                        <label for="existing_guest" class="col-sm-2 text-start control-label col-form-label">Pilih Tamu</label>
                                        <div class="col-sm-5">
                                            <select class="form-select" id="existing_guest" name="guest_id">
                                                <option value="" disabled selected>-- Pilih Tamu Terdaftar --</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- BAGIAN DETAIL RESERVASI -->
                            <div class="form-group row mb-3">
                                <label for="checkin" class="col-sm-2 text-start control-label col-form-label">
                                    Check In
                                </label>
                                <div class="col-sm-5">
                                    <input type="date" class="form-control" id="checkin" name="check_in" required>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="checkout" class="col-sm-2 text-start control-label col-form-label">
                                    Check Out
                                </label>
                                <div class="col-sm-5">
                                    <input type="date" class="form-control" id="checkout" name="check_out" required>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="room_id" class="col-sm-2 text-start control-label col-form-label">
                                    Pilih Kamar
                                </label>
                                <div class="col-sm-5">
                                    <select class="form-select" id="room_id" name="room_id" required>
                                        <option value="" data-price="0" disabled selected>-- Pilih Kamar --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row mb-3 align-items-center">
                                <label for="estim_cost" class="col-sm-2 text-start control-label col-form-label">
                                    Estimasi Biaya
                                </label>
                                <div class="col-sm-5">
                                    <div class="form-control-plaintext fw-bold mb-0" id="estim_cost">Rp 0</div>
                                    <input type="hidden" name="total_amount" id="total_amount_input" value="0">
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="form-group row mb-3">
                                <label for="Admin" class="col-sm-2 text-start control-label col-form-label">
                                    Admin
                                </label>
                                <div class="col-sm-5">
                                    <select name="" id="" class="form-select shadow-none">
                                        <?php if (!empty($all_users)) { ?>
                                            <?php foreach ($all_users as $row): 
                                                $id = $row["user_id"] ?? "";
                                                $name_user = $row["full_name"] ?? "";?>
                                                <option value="<?= htmlspecialchars((string) $id)?>"><?= htmlspecialchars((string) $name_user)?></option>
                                                <?php endforeach; } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="checkout" class="col-sm-2 text-start control-label col-form-label">
                                    Check Out
                                </label>
                                <div class="col-sm-5">
                                    <input type="date" class="form-control" id="checkout" name="check_out" required>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="room_id" class="col-sm-2 text-start control-label col-form-label">
                                    Pilih Kamar
                                </label>
                                <div class="col-sm-5">
                                    <select class="form-select" id="room_id" name="room_id" required>
                                        <option value="" data-price="0" disabled selected>-- Pilih Kamar --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row mb-3 align-items-center">
                                <label for="estim_cost" class="col-sm-2 text-start control-label col-form-label">
                                    Estimasi Biaya
                                </label>
                                <div class="col-sm-5">
                                    <div class="form-control-plaintext fw-bold mb-0" id="estim_cost">Rp 0</div>
                                    <input type="hidden" name="total_amount" id="total_amount_input" value="0">
                                </div>
                            </div>

                            <div class="border-top pt-3 mt-4">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <?php include "../app/layouts/footer.php"; ?>
    </div>
</body>

<script>
    (function() {
        const modeInput = document.getElementById('guest_mode');
        const newGuestTab = document.getElementById('tab-new-guest');
        const oldGuestTab = document.getElementById('tab-old-guest');

        if (newGuestTab && modeInput) {
            newGuestTab.addEventListener('shown.bs.tab', function() {
                modeInput.value = 'new';
            });
        }
        if (oldGuestTab && modeInput) {
            oldGuestTab.addEventListener('shown.bs.tab', function() {
                modeInput.value = 'existing';
            });
        }
    })();
</script>



<!-- Charts js Files -->
<script src="assets/libs/flot/excanvas.js"></script>
<script src="assets/libs/flot/jquery.flot.js"></script>
<script src="assets/libs/flot/jquery.flot.pie.js"></script>
<script src="assets/libs/flot/jquery.flot.time.js"></script>
<script src="assets/libs/flot/jquery.flot.stack.js"></script>
<script src="assets/libs/flot/jquery.flot.crosshair.js"></script>
<script src="assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
<script src="dist/js/pages/chart/chart-page-init.js"></script>

    


</html>