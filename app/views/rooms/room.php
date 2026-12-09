<?php

/**
 * @var mixed $all_rooms
 */

?>

<?php include "../app/layouts/navbar.php"; ?>
<?php include "../app/layouts/sidebar.php"; ?>

<div class="page-wrapper">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Basic Datatable</h5>
            <div class="table-responsive">
                <table id="zero_config" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Room ID</th>
                            <th>Type Name</th>
                            <th>Room Number</th>
                            <th>Floor Number</th>
                            <th>Bed Type</th>
                            <th>Room Status</th>
                            <th>Smoking Status</th>
                            <th>Base Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_rooms as $row) { ?>
                            <tr>
                                <td><?= $row["room_id"] ?></td>
                                <td><?= $row["type_name"] ?></td>
                                <td><?= $row["room_number"] ?></td>
                                <td><?= $row["floor_number"] ?></td>
                                <td><?= $row["bed_type"] ?></td>
                                <td><?= $row["room_status"] ?></td>
                                <td><?= $row["smoking_status"] ?></td>
                                <td><?= $row["base_price"] ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Room ID</th>
                            <th>Type Name</th>
                            <th>Room Number</th>
                            <th>Floor Number</th>
                            <th>Bed Type</th>
                            <th>Room Status</th>
                            <th>Smoking Status</th>
                            <th>Base Price</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include "../app/layouts/footer.php"; ?>
