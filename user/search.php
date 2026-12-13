<?php
require_once '../includes/config.php';

$assetPrefix = '../';
$title = 'Search Bus';

$travelDate = isset($_GET['travel_date']) ? $_GET['travel_date'] : date('Y-m-d');
$source = isset($_GET['source']) ? trim($_GET['source']) : '';
$destination = isset($_GET['destination']) ? trim($_GET['destination']) : '';

// Travel date validation
$dateParts = explode('-', $travelDate);

if (count($dateParts) != 3 ||
    !checkdate((int)$dateParts[1], (int)$dateParts[2], (int)$dateParts[0]) ||
    $travelDate < date('Y-m-d')) {
    $travelDate = date('Y-m-d');
}

// Search filters
$where = "WHERE b.status = 'Active'";
$params = array();

if ($source != '') {
    $where .= " AND r.source_city LIKE ?";
    $params[] = '%' . $source . '%';
}

if ($destination != '') {
    $where .= " AND r.destination_city LIKE ?";
    $params[] = '%' . $destination . '%';
}

// Fetch available buses
$sql = "SELECT b.*, r.source_city, r.destination_city, r.fare, r.distance_km,
GREATEST(b.total_seats - COALESCE(
    (SELECT SUM(bk.seats)
     FROM bookings bk
     WHERE bk.bus_id = b.id
     AND bk.travel_date = ?
     AND bk.booking_status = 'Booked'), 0
), 0) AS available_seats
FROM buses b
JOIN routes r ON b.route_id = r.id
$where
ORDER BY b.departure_time";

$s = $pdo->prepare($sql);
$s->execute(array_merge(array($travelDate), $params));
$buses = $s->fetchAll();

include '../includes/header.php';
?>

<div class="container">
    <div class="hero p-4 p-md-5 mb-4">
        <div class="eyebrow mb-3"><span class="eyebrow-dot"></span> Passenger Booking</div>
        <h1 class="section-title mb-2">Find your next bus.</h1>
        <p class="lead mb-0">Search by city, compare fare and timing, then book your ticket instantly.</p>
    </div>

    <form class="glass-panel p-3 p-md-4 mb-4" method="GET" action="">
        <div class="row g-3 align-items-center">
            <div class="col-md-5">
                <label class="mb-2">Source City</label>
                <input class="form-control" name="source" placeholder="Example: Bharuch" value="<?= e($source) ?>">
            </div>
            <div class="col-md-3">
                <label class="mb-2">Destination City</label>
                <input class="form-control" name="destination" placeholder="Example: Surat" value="<?= e($destination) ?>">
            </div>
            <div class="col-md-2">
                <label class="mb-2">Travel Date</label>
                <input class="form-control" type="date" name="travel_date" min="<?= date('Y-m-d') ?>" value="<?= e($travelDate) ?>" required>
            </div>
            <div class="col-md-2">
                <label class="mb-2 d-none d-md-block">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </div>
    </form>

    <div class="row g-4">
        <?php if (!$buses): ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-4 text-center">
                        <h4>No buses found</h4>
                        <p class="text-muted mb-0">Try another source or destination.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php foreach ($buses as $b): ?>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <span class="badge-soft mb-2"><?= e($b['available_seats']) ?> seats available</span>
                                <h3 class="mb-1"><?= e($b['bus_name']) ?></h3>
                                <p class="text-muted mb-0 mono"><?= e($b['bus_number']) ?> · <?= e($b['bus_type']) ?></p>
                            </div>
                            <div class="text-end">
                                <div class="stat fs-2">₹<?= e($b['fare']) ?></div>
                                <small class="text-muted">per seat</small>
                            </div>
                        </div>

                        <div class="glass-panel p-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <b><?= e($b['source_city']) ?></b>
                                <span class="text-muted">→</span>
                                <b><?= e($b['destination_city']) ?></b>
                            </div>
                            <div class="progress my-3" style="height:7px">
                                <div class="progress-bar" style="width:72%;background:linear-gradient(90deg,#533afd,#ea2261)"></div>
                            </div>
                            <div class="d-flex justify-content-between small text-muted">
                                <span><?= e(format_time($b['departure_time'])) ?></span>
                                <span><?= e(format_time($b['arrival_time'])) ?></span>
                            </div>
                        </div>

                        <div class="row g-2 text-muted small mb-3">
                            <div class="col-4">
                                <b><?= e($b['distance_km']) ?> km</b><br>Distance
                            </div>
                            <div class="col-4">
                                <b><?= e($b['available_seats']) ?></b><br>Seats left
                            </div>
                            <div class="col-4">
                                <b><?= e($b['status']) ?></b><br>Status
                            </div>
                        </div>

                        <a class="btn btn-primary w-100 <?= (int)$b['available_seats'] < 1 ? 'disabled' : '' ?>"
                           href="book.php?bus_id=<?= (int)$b['id'] ?>&amp;travel_date=<?= e($travelDate) ?>"
                           <?= (int)$b['available_seats'] < 1 ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
                            <?= (int)$b['available_seats'] < 1 ? 'Sold Out' : 'Book Ticket' ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>