<?php
require_once '../includes/config.php';
require_admin();
$assetPrefix = '../';
$title = 'Manage Routes';
// Save or update route
if (isset($_POST['save'])) {
    $id = isset($_POST['id']) ? trim($_POST['id']) : '';
    $sourceCity = isset($_POST['source_city'])
        ? trim($_POST['source_city'])
        : '';
    $destinationCity = isset($_POST['destination_city'])
        ? trim($_POST['destination_city'])
        : '';
    $distance = isset($_POST['distance_km'])
        ? (int)$_POST['distance_km']
        : 0;
    $fare = isset($_POST['fare'])
        ? (float)$_POST['fare']
        : 0;
    if (
        $sourceCity == '' ||
        $destinationCity == '' ||
        $distance < 1 ||
        $fare <= 0
    ) {
        $error = 'Please enter valid route details.';
    } else {
        if ($id != '') {
            // Update existing route
            $stmt = $pdo->prepare(
                'UPDATE routes
                 SET source_city=?,
                     destination_city=?,
                     distance_km=?,
                     fare=?
                 WHERE id=?'
            );
            $stmt->execute(array(
                $sourceCity,
                $destinationCity,
                $distance,
                $fare,
                $id
            ));
        } else {
            // Insert new route
            $stmt = $pdo->prepare(
                'INSERT INTO routes
                 (source_city,destination_city,distance_km,fare)
                 VALUES(?,?,?,?)'
            );
            $stmt->execute(array(
                $sourceCity,
                $destinationCity,
                $distance,
                $fare
            ));
        }
        redirect('routes.php');
    }
}
// Delete route
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    if ($deleteId > 0) {
        try {
            $stmt = $pdo->prepare(
                'DELETE FROM routes WHERE id=?'
            );
            $stmt->execute(array($deleteId));
            redirect('routes.php');
        } catch (Exception $ex) {
            $error = 'This route cannot be deleted because it may be linked to existing buses.';
        }
    }
}
// Edit route
$edit = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare(
        'SELECT * FROM routes WHERE id=?'
    );
    $stmt->execute(array($editId));
    $edit = $stmt->fetch();
}
// Fetch all routes
$routes = $pdo->query(
    'SELECT
        r.*,
        COUNT(b.id) AS bus_count
     FROM routes r
     LEFT JOIN buses b ON b.route_id=r.id
     GROUP BY r.id
     ORDER BY r.id DESC'
)->fetchAll();
include '../includes/header.php';
?>
<div class="container">
    <div class="page-head">
        <div>
            <div class="eyebrow mb-2">
                <span class="eyebrow-dot"></span>
                Master Data
            </div>
            <h2>Manage Routes</h2>
            <p class="text-muted mb-0">
                Create city-to-city routes with distance and fare.
            </p>
        </div>
        <a class="btn btn-outline-primary" href="dashboard.php">
            Back to Dashboard
        </a>
    </div>
    <?php if (isset($error) && $error != ''): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>
    <!-- Add / Edit Route -->
    <div class="card shadow-soft mb-4">
        <div class="card-body p-4">
            <h4 class="mb-3">
                <?= $edit ? 'Edit Route' : 'Add New Route' ?>
            </h4>
            <form method="post" class="row g-3">
                <input
                    type="hidden"
                    name="id"
                    value="<?= e($edit ? $edit['id'] : '') ?>"
                >
                <div class="col-md-3">
                    <label class="form-label">
                        Source City
                    </label>
                    <input
                        class="form-control"
                        name="source_city"
                        placeholder="Bharuch"
                        value="<?= e($edit ? $edit['source_city'] : '') ?>"
                        required
                    >
                </div>
                <div class="col-md-3">
                    <label class="form-label">
                        Destination City
                    </label>
                    <input
                        class="form-control"
                        name="destination_city"
                        placeholder="Surat"
                        value="<?= e($edit ? $edit['destination_city'] : '') ?>"
                        required
                    >
                </div>
                <div class="col-md-2">
                    <label class="form-label">
                        Distance KM
                    </label>
                    <input
                        class="form-control"
                        name="distance_km"
                        type="number"
                        min="1"
                        placeholder="75"
                        value="<?= e($edit ? $edit['distance_km'] : '') ?>"
                        required
                    >
                </div>
                <div class="col-md-2">
                    <label class="form-label">
                        Fare
                    </label>
                    <input
                        class="form-control"
                        name="fare"
                        type="number"
                        step="0.01"
                        min="1"
                        placeholder="180"
                        value="<?= e($edit ? $edit['fare'] : '') ?>"
                        required
                    >
                </div>
                <div class="col-md-2">
                    <label class="form-label">
                        &nbsp;
                    </label>
                    <button
                        type="submit"
                        name="save"
                        class="btn btn-primary w-100"
                    >
                        <?= $edit ? 'Update' : 'Save' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Routes Table -->
    <div class="table-responsive">
        <table class="table table-striped shadow-soft">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Route</th>
                    <th>KM</th>
                    <th>Fare</th>
                    <th>Buses</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($routes) > 0): ?>
                    <?php foreach ($routes as $r): ?>
                        <tr>
                            <td>
                                <?= e($r['id']) ?>
                            </td>
                            <td>
                                <b>
                                    <?= e($r['source_city']) ?>
                                    →
                                    <?= e($r['destination_city']) ?>
                                </b>
                            </td>
                            <td>
                                <?= e($r['distance_km']) ?>
                            </td>
                            <td>
                                ₹<?= e($r['fare']) ?>
                            </td>
                            <td>
                                <?= e($r['bus_count']) ?>
                            </td>
                            <td>
                                <a
                                    class="btn btn-sm btn-warning"
                                    href="?edit=<?= (int)$r['id'] ?>"
                                >
                                    Edit
                                </a>
                                <a
                                    onclick="return confirmDelete()"
                                    class="btn btn-sm btn-danger"
                                    href="?delete=<?= (int)$r['id'] ?>"
                                >
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No routes available.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>