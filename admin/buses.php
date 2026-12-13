<?php
require_once '../includes/config.php';
require_admin();
$assetPrefix = '../';
$title = 'Manage Buses';
$error = '';
// Save or update bus
if (isset($_POST['save'])) {
    $id = isset($_POST['id']) ? trim($_POST['id']) : '';
    $busNumber = isset($_POST['bus_number']) ? trim($_POST['bus_number']) : '';
    $busName = isset($_POST['bus_name']) ? trim($_POST['bus_name']) : '';
    $busType = isset($_POST['bus_type']) ? trim($_POST['bus_type']) : '';
    $totalSeats = isset($_POST['total_seats']) ? (int)$_POST['total_seats'] : 0;
    $driverName = isset($_POST['driver_name']) ? trim($_POST['driver_name']) : '';
    $driverPhone = isset($_POST['driver_phone']) ? trim($_POST['driver_phone']) : '';
    $routeId = isset($_POST['route_id']) ? (int)$_POST['route_id'] : 0;
    $departureTime = isset($_POST['departure_time']) ? $_POST['departure_time'] : '';
    $arrivalTime = isset($_POST['arrival_time']) ? $_POST['arrival_time'] : '';
    $status = isset($_POST['status']) ? $_POST['status'] : 'Active';
    // Validate bus details
    if (
        $busNumber == '' ||
        $busName == '' ||
        $busType == '' ||
        $totalSeats < 10 ||
        $driverName == '' ||
        $driverPhone == '' ||
        $routeId < 1 ||
        $departureTime == '' ||
        $arrivalTime == ''
    ) {
        $error = 'Please enter all valid bus details.';
    } elseif ($status != 'Active' && $status != 'Inactive') {
        $error = 'Invalid bus status.';
    } else {
        try {
            if ($id != '') {
                // Update existing bus
                $stmt = $pdo->prepare(
                    'UPDATE buses SET
                        bus_number=?,
                        bus_name=?,
                        bus_type=?,
                        total_seats=?,
                        driver_name=?,
                        driver_phone=?,
                        route_id=?,
                        departure_time=?,
                        arrival_time=?,
                        status=?
                    WHERE id=?'
                );
                $stmt->execute(array(
                    $busNumber,
                    $busName,
                    $busType,
                    $totalSeats,
                    $driverName,
                    $driverPhone,
                    $routeId,
                    $departureTime,
                    $arrivalTime,
                    $status,
                    $id
                ));
            } else {
                // Insert new bus
                $stmt = $pdo->prepare(
                    'INSERT INTO buses
                    (
                        bus_number,
                        bus_name,
                        bus_type,
                        total_seats,
                        driver_name,
                        driver_phone,
                        route_id,
                        departure_time,
                        arrival_time,
                        status
                    )
                    VALUES(?,?,?,?,?,?,?,?,?,?)'
                );
                $stmt->execute(array(
                    $busNumber,
                    $busName,
                    $busType,
                    $totalSeats,
                    $driverName,
                    $driverPhone,
                    $routeId,
                    $departureTime,
                    $arrivalTime,
                    $status
                ));
            }
            redirect('buses.php');
        } catch (Exception $ex) {
            error_log('Bus save error: ' . $ex->getMessage());
            $error = 'Unable to save bus details. Please check the bus number and route.';
        }
    }
}
// Delete bus
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    if ($deleteId > 0) {
        try {
            $stmt = $pdo->prepare(
                'DELETE FROM buses WHERE id=?'
            );
            $stmt->execute(array($deleteId));
            redirect('buses.php');
        } catch (Exception $ex) {
            $error = 'This bus cannot be deleted because it may have existing bookings.';
        }
    }
}
// Edit bus
$edit = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare(
        'SELECT * FROM buses WHERE id=?'
    );
    $stmt->execute(array($editId));
    $edit = $stmt->fetch();
}
// Fetch routes
$routes = $pdo->query(
    'SELECT * FROM routes
     ORDER BY source_city,destination_city'
)->fetchAll();
// Fetch buses
$buses = $pdo->query(
    'SELECT
        b.*,
        r.source_city,
        r.destination_city,
        r.fare
     FROM buses b
     JOIN routes r ON b.route_id=r.id
     ORDER BY b.id DESC'
)->fetchAll();
include '../includes/header.php';
?>
<div class="container">
    <!-- Page Header -->
    <div class="page-head">
        <div>
            <div class="eyebrow mb-2">
                <span class="eyebrow-dot"></span>
                Fleet Management
            </div>
            <h2>Manage Buses</h2>
            <p class="text-muted mb-0">
                Maintain bus number, type, seats, driver, route and timing.
            </p>
        </div>
        <a class="btn btn-outline-primary" href="dashboard.php">
            Back to Dashboard
        </a>
    </div>
    <?php if ($error != ''): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>
    <!-- Add / Edit Bus Form -->
    <div class="card shadow-soft mb-4">
        <div class="card-body p-4">
            <h4 class="mb-3">
                <?= $edit ? 'Edit Bus' : 'Add New Bus' ?>
            </h4>
            <form method="post" class="row g-3">
                <input
                    type="hidden"
                    name="id"
                    value="<?= e($edit ? $edit['id'] : '') ?>"
                >
                <div class="col-md-2">
                    <label class="form-label">Bus No</label>
                    <input
                        class="form-control"
                        name="bus_number"
                        placeholder="GJ16AB1234"
                        value="<?= e($edit ? $edit['bus_number'] : '') ?>"
                        required
                    >
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bus Name</label>
                    <input
                        class="form-control"
                        name="bus_name"
                        placeholder="Narmada Express"
                        value="<?= e($edit ? $edit['bus_name'] : '') ?>"
                        required
                    >
                </div>
                <div class="col-md-2">
                    <label class="form-label">Type</label>
                    <select class="form-select" name="bus_type" required>
                        <?php
                        $busTypes = array(
                            'AC Sleeper',
                            'AC Seater',
                            'Non AC Seater',
                            'Volvo Multi Axle',
                            'Luxury Sleeper',
                            'Mini Bus'
                        );
                        foreach ($busTypes as $type):
                            $selectedType = $edit ? $edit['bus_type'] : '';
                        ?>
                            <option
                                value="<?= e($type) ?>"
                                <?= ($selectedType == $type) ? 'selected' : '' ?>
                            >
                                <?= e($type) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Seats</label>
                    <input
                        class="form-control"
                        name="total_seats"
                        type="number"
                        min="10"
                        value="<?= e($edit ? $edit['total_seats'] : '40') ?>"
                        required
                    >
                </div>
                <div class="col-md-2">
                    <label class="form-label">Driver</label>
                    <input
                        class="form-control"
                        name="driver_name"
                        placeholder="Driver name"
                        value="<?= e($edit ? $edit['driver_name'] : '') ?>"
                        required
                    >
                </div>
                <div class="col-md-2">
                    <label class="form-label">Phone</label>
                    <input
                        class="form-control"
                        name="driver_phone"
                        placeholder="9876543210"
                        value="<?= e($edit ? $edit['driver_phone'] : '') ?>"
                        required
                    >
                </div>
                <div class="col-md-4">
                    <label class="form-label">Route</label>
                    <select class="form-select" name="route_id" required>
                        <option value="">Select Route</option>
                        <?php foreach ($routes as $r): ?>
                            <option
                                value="<?= (int)$r['id'] ?>"
                                <?= ($edit && $edit['route_id'] == $r['id']) ? 'selected' : '' ?>
                            >
                                <?= e($r['source_city']) ?>
                                to
                                <?= e($r['destination_city']) ?>
                                - ₹<?= e($r['fare']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Departure</label>
                    <input
                        class="form-control"
                        name="departure_time"
                        type="time"
                        value="<?= e($edit ? $edit['departure_time'] : '08:00') ?>"
                        required
                    >
                </div>
                <div class="col-md-2">
                    <label class="form-label">Arrival</label>
                    <input
                        class="form-control"
                        name="arrival_time"
                        type="time"
                        value="<?= e($edit ? $edit['arrival_time'] : '10:00') ?>"
                        required
                    >
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option
                            value="Active"
                            <?= (!$edit || $edit['status'] == 'Active') ? 'selected' : '' ?>
                        >
                            Active
                        </option>
                        <option
                            value="Inactive"
                            <?= ($edit && $edit['status'] == 'Inactive') ? 'selected' : '' ?>
                        >
                            Inactive
                        </option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button
                        type="submit"
                        name="save"
                        class="btn btn-primary w-100"
                    >
                        <?= $edit ? 'Update' : 'Save Bus' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Bus List Table -->
    <div class="table-responsive">
        <table class="table table-striped shadow-soft">
            <thead>
                <tr>
                    <th>Bus</th>
                    <th>Route</th>
                    <th>Timing</th>
                    <th>Seats</th>
                    <th>Driver</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($buses) > 0): ?>
                    <?php foreach ($buses as $b): ?>
                        <tr>
                            <td>
                                <b>
                                    <?= e($b['bus_name']) ?>
                                </b>
                                <br>
                                <small class="mono text-muted">
                                    <?= e($b['bus_number']) ?>
                                    ·
                                    <?= e($b['bus_type']) ?>
                                </small>
                            </td>
                            <td>
                                <?= e($b['source_city']) ?>
                                →
                                <?= e($b['destination_city']) ?>
                                <br>
                                <small class="text-muted">
                                    Fare ₹<?= e($b['fare']) ?>
                                </small>
                            </td>
                            <td>
                                <?= e(format_time($b['departure_time'])) ?>
                                -
                                <?= e(format_time($b['arrival_time'])) ?>
                            </td>
                            <td>
                                <?= e($b['total_seats']) ?>
                            </td>
                            <td>
                                <?= e($b['driver_name']) ?>
                                <br>
                                <small class="text-muted">
                                    <?= e($b['driver_phone']) ?>
                                </small>
                            </td>
                            <td>
                                <span class="badge-soft <?= ($b['status'] == 'Inactive') ? 'badge-warn' : '' ?>">
                                    <?= e($b['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a
                                    class="btn btn-sm btn-warning"
                                    href="?edit=<?= (int)$b['id'] ?>"
                                >
                                    Edit
                                </a>
                                <a
                                    onclick="return confirmDelete()"
                                    class="btn btn-sm btn-danger"
                                    href="?delete=<?= (int)$b['id'] ?>"
                                >
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No buses available.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>