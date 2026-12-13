<?php
require_once '../includes/config.php';
require_admin();

$assetPrefix = '../';
$title = 'Admin Dashboard';

/* Dashboard statistics */
$stats = array();

$tables = array('buses', 'routes', 'users', 'bookings');

foreach ($tables as $table) {
    $stats[$table] = $pdo->query("SELECT COUNT(*) FROM " . $table)->fetchColumn();
}

/* Revenue and pending payments */
$revenue = $pdo->query("
    SELECT COALESCE(SUM(total_amount), 0)
    FROM bookings
    WHERE booking_status = 'Booked'
    AND payment_status = 'Paid'
")->fetchColumn();

$pending = $pdo->query("
    SELECT COUNT(*)
    FROM bookings
    WHERE payment_status = 'Pending'
    AND booking_status = 'Booked'
")->fetchColumn();

/* Recent bookings */
$recent = $pdo->query("
    SELECT
        bk.ticket_no,
        bk.passenger_name,
        bk.travel_date,
        bk.total_amount,
        bk.payment_status,
        b.bus_name,
        r.source_city,
        r.destination_city
    FROM bookings bk
    JOIN buses b ON bk.bus_id = b.id
    JOIN routes r ON b.route_id = r.id
    ORDER BY bk.id DESC
    LIMIT 5
")->fetchAll();

/* Popular routes */
$popular = $pdo->query("
    SELECT
        r.source_city,
        r.destination_city,
        COUNT(bk.id) AS total,
        COALESCE(SUM(
            CASE
                WHEN bk.booking_status = 'Booked'
                THEN bk.total_amount
                ELSE 0
            END
        ), 0) AS revenue
    FROM routes r
    JOIN buses b ON b.route_id = r.id
    LEFT JOIN bookings bk ON bk.bus_id = b.id
    GROUP BY r.id
    ORDER BY total DESC, revenue DESC
    LIMIT 5
")->fetchAll();

include '../includes/header.php';
?>

<style>
/* Dashboard styling */

.dashboard-page {
    padding-bottom: 35px;
}

.dashboard-hero {
    background: linear-gradient(120deg, #302b63, #4855a8, #667eea);
    color: #ffffff;
    border-radius: 22px;
    padding: 38px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(48, 43, 99, 0.18);
}

.dashboard-hero h1 {
    font-size: 30px;
    font-weight: 750;
    color: #ffffff;
}

.dashboard-hero p {
    color: rgba(255,255,255,0.82);
}

.dashboard-hero .eyebrow {
    color: #e0e7ff;
    letter-spacing: 1.5px;
    font-size: 12px;
    font-weight: 700;
}

.dashboard-hero .btn {
    background: #ffffff;
    color: #37306d;
    border: none;
    border-radius: 10px;
    padding: 12px 20px;
    font-weight: 650;
}

.dashboard-hero .btn:hover {
    background: #edf0ff;
    transform: translateY(-2px);
}

/* Statistics cards */

.stat-card {
    border: 1px solid #edf0f7;
    border-radius: 17px;
    background: #ffffff;
    transition: all 0.25s ease;
    height: 100%;
    box-shadow: 0 5px 18px rgba(30, 40, 80, 0.045);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(30, 40, 80, 0.10);
}

.stat-card .card-body {
    padding: 22px;
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    margin-bottom: 16px;
}

.icon-purple {
    background: #eeeaff;
}

.icon-blue {
    background: #e7f0ff;
}

.icon-green {
    background: #e5f8ef;
}

.icon-orange {
    background: #fff1df;
}

.icon-pink {
    background: #ffeaf1;
}

.icon-yellow {
    background: #fff8d9;
}

.stat-label {
    color: #7b8195;
    font-size: 13px;
    font-weight: 600;
}

.stat-value {
    color: #242943;
    font-size: 27px;
    font-weight: 750;
    margin-top: 5px;
    word-break: break-word;
}

/* Section cards */

.dashboard-card {
    border: 1px solid #edf0f7;
    border-radius: 18px;
    background: #ffffff;
    box-shadow: 0 5px 20px rgba(30, 40, 80, 0.045);
    height: 100%;
}

.dashboard-card .card-body {
    padding: 24px;
}

.dashboard-heading {
    font-size: 19px;
    font-weight: 750;
    color: #272b45;
}

/* Quick action cards */

.action-card {
    display: block;
    text-decoration: none;
    background: #ffffff;
    border: 1px solid #edf0f7;
    border-radius: 17px;
    padding: 22px;
    height: 100%;
    transition: all 0.25s ease;
    box-shadow: 0 5px 18px rgba(30, 40, 80, 0.04);
}

.action-card:hover {
    transform: translateY(-5px);
    border-color: #c9c8ff;
    box-shadow: 0 12px 25px rgba(70, 75, 150, 0.10);
}

.action-card h5 {
    color: #292d48;
    font-weight: 700;
    margin-top: 15px;
}

.action-card p {
    color: #858ba0;
    font-size: 13px;
    margin-bottom: 0;
}

.action-icon {
    width: 48px;
    height: 48px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 23px;
    border-radius: 14px;
}

/* Tables */

.dashboard-table {
    font-size: 13px;
    white-space: nowrap;
}

.dashboard-table th {
    color: #858ba0;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 700;
    border-bottom: 1px solid #edf0f7;
    padding: 14px 10px;
}

.dashboard-table td {
    padding: 15px 10px;
    vertical-align: middle;
    color: #424760;
}

.dashboard-table tbody tr:hover {
    background: #f8f9ff;
}

.payment-badge {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.payment-paid {
    background: #e3f8ed;
    color: #16834d;
}

.payment-pending {
    background: #fff2dc;
    color: #b87513;
}

/* Route performance */

.route-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 17px 0;
    border-bottom: 1px solid #f0f1f6;
}

.route-row:last-child {
    border-bottom: none;
}

.route-name {
    font-size: 14px;
    font-weight: 700;
    color: #343952;
}

.route-bookings {
    color: #9297a9;
    font-size: 12px;
    margin-top: 4px;
}

.route-revenue {
    font-weight: 750;
    color: #414b9b;
    white-space: nowrap;
}

.empty-message {
    text-align: center;
    color: #9297a9;
    padding: 25px 10px;
    font-size: 14px;
}

@media (max-width: 767px) {
    .dashboard-hero {
        padding: 25px;
    }

    .dashboard-hero h1 {
        font-size: 24px;
    }

    .dashboard-card .card-body {
        padding: 18px;
    }

    .stat-value {
        font-size: 23px;
    }
}
</style>

<div class="container dashboard-page">

    <!-- Welcome section -->

    <div class="dashboard-hero mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="eyebrow mb-3">
                    ADMIN CONTROL CENTER
                </div>

                <h1 class="mb-2">
                    Welcome, <?php echo e($_SESSION['admin_name']); ?>!
                </h1>

                <p class="mb-0">
                    Manage your buses, routes, passengers, bookings
                    and payment activities from one place.
                </p>
            </div>

            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                <a href="bookings.php" class="btn">
                    View Booking Reports →
                </a>
            </div>
        </div>
    </div>


    <!-- Statistics cards -->

    <div class="row g-3 mb-4">

        <?php
        $cards = array(
            array('🚌', 'Total Buses', $stats['buses'], 'icon-purple'),
            array('🗺️', 'Total Routes', $stats['routes'], 'icon-blue'),
            array('👥', 'Registered Users', $stats['users'], 'icon-green'),
            array('🎟️', 'Total Bookings', $stats['bookings'], 'icon-orange'),
            array('💰', 'Paid Revenue', '₹' . number_format((float)$revenue, 2), 'icon-pink'),
            array('⏳', 'Pending Payments', $pending, 'icon-yellow')
        );

        foreach ($cards as $card):
        ?>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card">
                <div class="card-body">

                    <div class="stat-icon <?php echo $card[3]; ?>">
                        <?php echo $card[0]; ?>
                    </div>

                    <div class="stat-label">
                        <?php echo $card[1]; ?>
                    </div>

                    <div class="stat-value">
                        <?php echo $card[2]; ?>
                    </div>

                </div>
            </div>
        </div>

        <?php endforeach; ?>

    </div>


    <!-- Quick actions -->

    <div class="mb-4">

        <h4 class="dashboard-heading mb-3">
            Quick Management
        </h4>

        <div class="row g-3">

            <div class="col-6 col-md-3">
                <a href="routes.php" class="action-card">
                    <div class="action-icon icon-purple">🧭</div>
                    <h5>Manage Routes</h5>
                    <p>Add, edit and manage bus routes.</p>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="buses.php" class="action-card">
                    <div class="action-icon icon-blue">🚍</div>
                    <h5>Manage Buses</h5>
                    <p>Manage buses, drivers and timings.</p>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="bookings.php" class="action-card">
                    <div class="action-icon icon-orange">📊</div>
                    <h5>Booking Reports</h5>
                    <p>View tickets and payment records.</p>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="users.php" class="action-card">
                    <div class="action-icon icon-green">👤</div>
                    <h5>Registered Users</h5>
                    <p>View passenger accounts and activity.</p>
                </a>
            </div>

        </div>

    </div>


    <!-- Recent bookings and route performance -->

    <div class="row g-4">

        <!-- Recent bookings -->

        <div class="col-lg-7">

            <div class="dashboard-card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="dashboard-heading mb-0">
                            Recent Bookings
                        </h4>

                        <a href="bookings.php" class="small text-decoration-none">
                            View All →
                        </a>
                    </div>

                    <div class="table-responsive">

                        <table class="table dashboard-table mb-0">

                            <thead>
                                <tr>
                                    <th>Ticket</th>
                                    <th>Passenger</th>
                                    <th>Route</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php if (count($recent) > 0): ?>

                                <?php foreach ($recent as $r): ?>

                                <tr>

                                    <td>
                                        <strong class="mono">
                                            <?php echo e($r['ticket_no']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <strong>
                                            <?php echo e($r['passenger_name']); ?>
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo e($r['travel_date']); ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?php echo e($r['source_city']); ?>
                                        →
                                        <?php echo e($r['destination_city']); ?>

                                        <br>

                                        <small class="text-muted">
                                            <?php echo e($r['bus_name']); ?>
                                        </small>
                                    </td>

                                    <td>
                                        <strong>
                                            ₹<?php echo number_format((float)$r['total_amount'], 2); ?>
                                        </strong>
                                    </td>

                                    <td>

                                        <?php if ($r['payment_status'] == 'Paid'): ?>

                                            <span class="payment-badge payment-paid">
                                                Paid
                                            </span>

                                        <?php else: ?>

                                            <span class="payment-badge payment-pending">
                                                Pending
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="empty-message">
                                        No bookings available yet.
                                    </td>
                                </tr>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>


        <!-- Route performance -->

        <div class="col-lg-5">

            <div class="dashboard-card">
                <div class="card-body">

                    <h4 class="dashboard-heading mb-3">
                        Popular Routes
                    </h4>

                    <?php if (count($popular) > 0): ?>

                        <?php foreach ($popular as $p): ?>

                        <div class="route-row">

                            <div>

                                <div class="route-name">
                                    <?php echo e($p['source_city']); ?>
                                    →
                                    <?php echo e($p['destination_city']); ?>
                                </div>

                                <div class="route-bookings">
                                    <?php echo e($p['total']); ?> bookings
                                </div>

                            </div>

                            <div class="route-revenue">
                                ₹<?php echo number_format((float)$p['revenue'], 2); ?>
                            </div>

                        </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="empty-message">
                            No route performance data available.
                        </div>

                    <?php endif; ?>

                </div>
            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>