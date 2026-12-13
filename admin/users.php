<?php require_once '../includes/config.php'; require_admin(); $assetPrefix='../'; $title='Registered Users';
$users=$pdo->query("SELECT u.*,COUNT(bk.id) booking_count,COALESCE(SUM(CASE WHEN bk.booking_status='Booked' THEN bk.total_amount ELSE 0 END),0) total_spend FROM users u LEFT JOIN bookings bk ON bk.user_id=u.id GROUP BY u.id ORDER BY u.id DESC")->fetchAll(); include '../includes/header.php'; ?>
<div class="container">
  <div class="page-head"><div><div class="eyebrow mb-2"><span class="eyebrow-dot"></span> Passengers</div><h2>Registered Users</h2><p class="text-muted mb-0">View passenger accounts and booking activity.</p></div><a class="btn btn-outline-primary" href="dashboard.php">Back to Dashboard</a></div>
  <div class="table-responsive"><table class="table table-striped shadow-soft"><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Total Amount</th><th>Joined</th></tr><?php foreach($users as $u): ?><tr><td><?= e($u['id']) ?></td><td><b><?= e($u['name']) ?></b></td><td><?= e($u['email']) ?></td><td><?= e($u['phone']) ?></td><td><?= e($u['booking_count']) ?></td><td>₹<?= e($u['total_spend']) ?></td><td><?= e($u['created_at']) ?></td></tr><?php endforeach; ?></table></div>
</div>
<?php include '../includes/footer.php'; ?>
