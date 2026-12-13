<?php require_once 'includes/config.php'; $assetPrefix=''; $title='BusFlow - Bus Management System'; include 'includes/header.php'; ?>
<div class="container">
  <section class="hero p-4 p-md-5 mb-5">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <div class="eyebrow mb-3"><span class="eyebrow-dot"></span> Online Ticket Booking System</div>
        <h1 class="display-title mb-4">Smart bus booking, made simple.</h1>
        <p class="lead mb-4">Search available buses, compare fares and timings, book tickets, and manage passenger travel records in one clean system.</p>
        <div class="d-flex flex-wrap gap-2">
          <a href="user/search.php" class="btn btn-primary btn-lg">Search Buses</a>
          <?php if (is_user()): ?>
            <a href="user/my_bookings.php" class="btn btn-outline-primary btn-lg">My Bookings</a>
          <?php elseif (is_admin()): ?>
            <a href="admin/dashboard.php" class="btn btn-outline-primary btn-lg">Open Dashboard</a>
          <?php else: ?>
            <a href="user/register.php" class="btn btn-outline-primary btn-lg">Create Account</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="hero-card">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
              <div class="text-muted small">Popular route</div>
              <h3 class="mb-0">Bharuch → Surat</h3>
            </div>
            <span class="badge-soft">Live</span>
          </div>
          <div class="glass-panel p-3 mb-3">
            <div class="d-flex justify-content-between"><span>Narmada Express</span><b>08:00 AM</b></div>
            <div class="progress my-3" style="height:8px"><div class="progress-bar" style="width:68%;background:linear-gradient(90deg,#533afd,#ea2261)"></div></div>
            <div class="d-flex justify-content-between small text-muted"><span>AC Sleeper</span><span>₹180 fare</span></div>
          </div>
          <div class="hero-stat">
            <div><b>10+</b><span>Routes</span></div>
            <div><b>12+</b><span>Buses</span></div>
            <div><b>24/7</b><span>Booking</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mb-5 text-center">
    <h2 class="section-title mb-3">Complete transport management modules.</h2>
    <p class="lead mx-auto" style="max-width:760px">Passenger booking flow, route planning, payment status, cancellation, ticket print, and report views.</p>
  </section>

  <div class="row g-4">
    <?php
      if (is_admin()) {
        $features = [
          ['🚌','Bus & Route Control','Add, edit and manage buses, drivers, timings, fare, source and destination routes.','admin/buses.php'],
          ['🎟️','Ticket Booking','Review passenger tickets, payment status and cancellations.','admin/bookings.php'],
          ['📊','Reports Dashboard','Dashboard cards, recent bookings, revenue total and route performance.','admin/dashboard.php']
        ];
      } else {
        $features = [
          ['🚌','Search Buses','Find buses by source and destination with fare and timing details.','user/search.php'],
          ['🎟️','Book Tickets','Login, enter passenger details and create your travel ticket.','user/search.php'],
          ['🧾','My Bookings','View your own bookings, print ticket receipt and cancel if needed.','user/my_bookings.php']
        ];
      }
    ?>
    <?php foreach ($features as $f): ?>
      <div class="col-md-4"><a class="text-decoration-none" href="<?= e($f[3]) ?>"><div class="card h-100 action-card"><div class="card-body p-4"><div class="feature-icon"><?= $f[0] ?></div><h4><?= e($f[1]) ?></h4><p class="text-muted mb-0"><?= e($f[2]) ?></p></div></div></a></div>
    <?php endforeach; ?>
  </div>

  <section class="footer-gradient rounded-4 p-4 p-md-5 mt-5 shadow-soft">
    <div class="row align-items-center g-4">
      <div class="col-md-8"><h2 class="text-white mb-2">Ready to check live availability?</h2><p class="mb-0">Start with bus search, compare timings and book your ticket.</p></div>
      <div class="col-md-4 text-md-end"><a class="btn btn-outline-light" href="user/search.php">Find a Bus</a></div>
    </div>
  </section>
</div>
<?php include 'includes/footer.php'; ?>
