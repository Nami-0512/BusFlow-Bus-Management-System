<?php require_once '../includes/config.php'; require_user(); $assetPrefix='../'; $title='My Bookings';
$cancelMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking_id'])) {
    verify_csrf();
    $cancelId = filter_var($_POST['cancel_booking_id'], FILTER_VALIDATE_INT);
    if ($cancelId) {
        $cancel = $pdo->prepare("UPDATE bookings SET booking_status='Cancelled' WHERE id=? AND user_id=? AND booking_status='Booked' AND travel_date>=CURDATE()");
        $cancel->execute([$cancelId, $_SESSION['user_id']]);
    }
    redirect('my_bookings.php');
}
$s=$pdo->prepare("SELECT bk.*,b.bus_name,b.bus_number,r.source_city,r.destination_city FROM bookings bk JOIN buses b ON bk.bus_id=b.id JOIN routes r ON b.route_id=r.id WHERE bk.user_id=? ORDER BY bk.id DESC");$s->execute([$_SESSION['user_id']]);$bookings=$s->fetchAll(); include '../includes/header.php'; ?>
<div class="container"><div class="page-head"><div><div class="eyebrow mb-2"><span class="eyebrow-dot"></span> Passenger Panel</div><h2>My Bookings</h2><p class="text-muted mb-0">View tickets, print receipt or cancel active bookings.</p></div><a class="btn btn-primary" href="search.php">Book Another Ticket</a></div><div class="table-responsive"><table class="table table-striped shadow-soft"><tr><th>Ticket</th><th>Bus/Route</th><th>Date</th><th>Amount</th><th>Status</th><th>Action</th></tr><?php foreach($bookings as $b): ?><tr><td class="mono"><?= e($b['ticket_no']) ?></td><td><b><?= e($b['bus_name']) ?></b><br><small><?= e($b['bus_number']) ?> · <?= e($b['source_city']) ?> → <?= e($b['destination_city']) ?></small></td><td><?= e($b['travel_date']) ?></td><td>₹<?= e($b['total_amount']) ?></td><td><span class="badge-soft <?= $b['booking_status']=='Cancelled'?'badge-danger-soft':'' ?>"><?= e($b['booking_status']) ?></span><br><span class="badge-soft <?= $b['payment_status']=='Pending'?'badge-warn':'' ?> mt-1"><?= e($b['payment_status']) ?></span></td><td><a class="btn btn-sm btn-primary" href="ticket.php?ticket=<?= rawurlencode($b['ticket_no']) ?>">View</a> <a class="btn btn-sm btn-outline-primary" href="download_ticket.php?ticket=<?= rawurlencode($b['ticket_no']) ?>">Download PDF</a> <?php if($b['booking_status']=='Booked'): ?><form method="post" class="d-inline" onsubmit="return confirm('Cancel this booking?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="cancel_booking_id" value="<?= e($b['id']) ?>"><button class="btn btn-sm btn-danger" type="submit">Cancel</button></form><?php endif; ?></td></tr><?php endforeach; ?></table></div></div>
<?php include '../includes/footer.php'; ?>
