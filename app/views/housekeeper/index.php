<?php

$data_rooms = $data_rooms ?? [];

?>

<?php include "../app/layouts/navbar.php"; ?>
<?php include "../app/layouts/sidebar.php"; ?>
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
<div class="preloader">
    <div class="lds-ripple">
        <div class="lds-pos"></div>
        <div class="lds-pos"></div>
    </div>
</div>
<div class="page-wrapper">
    <div class="container-fluid">
        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-12 d-flex no-block align-items-center">

                    <div>
                        <h4 class="page-title mb-0">
                            Daftar Kamar
                        </h4>

                        <small class="text-muted">
                            Melihat Kamar secara Real Time
                        </small>
                    </div>

                    <div class="ms-auto text-start">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="#">Home</a>
                                </li>

                                <li class="breadcrumb-item active"
                                    aria-current="page">
                                    Housekeeping
                                </li>
                            </ol>
                        </nav>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-12 p-2">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Daftar Kamar Kotor</h5>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input
                                type="text"
                                id="search_room"
                                class="form-control"
                                placeholder="Cari nama tipe, nomor ruangan, lantai, status...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Tipe</th>
                                    <th>Nomor Ruangan</th>
                                    <th>Lantai Kamar</th>
                                    <th>Status Kamar</th>
                                    <th>Deskripsi</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $n = 1;
                                foreach ($data_rooms as $row) { ?>
                                    <tr>
                                        <td><?= $n++ ?></td>
                                        <td><?= $row["type_name"] ?></td>
                                        <td><?= $row["room_number"] ?></td>
                                        <td><?= $row["floor"] ?></td>
                                        <td> <span class="badge bg-danger"><?= strtoupper($row["room_status"]) ?></span></td>
                                        <td><?= $row["description"] ?></td>
                                        <td>
                                            <form id="form-bersihkan-<?= $row['room_id'] ?>" action="index.php?page=housekeeping" method="POST">
                                                <input type="hidden" name="room_id" value="<?= $row['room_id'] ?>">
                                                <input type="hidden" name="room_type_id" value="<?= $row['room_type_id'] ?>">
                                                <input type="hidden" name="room_number" value="<?= $row['room_number'] ?>">
                                                <input type="hidden" name="floor" value="<?= $row['floor'] ?>">
                                                <input type="hidden" name="room_status" value="available">
                                                <button type="button" class="btn btn-info" onclick="warning(<?= $row['room_id'] ?>)">Bersihkan</button>
                                            </form>
                                            <form id="form-perbaikan-<?= $row['room_id'] ?>" action="index.php?page=housekeeping" method="POST">
                                                <input type="hidden" name="room_id" value="<?= $row['room_id'] ?>">
                                                <input type="hidden" name="room_type_id" value="<?= $row['room_type_id'] ?>">
                                                <input type="hidden" name="room_number" value="<?= $row['room_number'] ?>">
                                                <input type="hidden" name="floor" value="<?= $row['floor'] ?>">
                                                <input type="hidden" name="room_status" value="maintenance">
                                                <button type="button" class="btn btn-warning mt-2" onclick="warningMaintenance(<?= $row['room_id'] ?>)">Perbaikan</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php include "../app/layouts/footer.php"; ?>
</div>
<script>
    function warning(roomId) {
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Yakin ingin menandai kamar ini sudah dibersihkan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Bersihkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-bersihkan-' + roomId).submit();
            }
        });
    }

    function warningMaintenance(roomId) {
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Yakin ingin menandai kamar ini Butuh Perbaikan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Perbaikan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-perbaikan-' + roomId).submit();
            }
        });
    }

    const searchInput = document.getElementById("search_room");
    const table = document.getElementById("zero_config");

    searchInput.addEventListener("input", function() {

        const keyword = this.value.toLowerCase();

        const rows = table.querySelectorAll("tbody tr");

        rows.forEach(row => {

            const data = row.textContent.toLowerCase();

            if (data.includes(keyword)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }

        });

    });
</script>