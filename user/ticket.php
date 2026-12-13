<?php
require_once '../includes/config.php';
require_user();

$assetPrefix='../';
$title='My E-Ticket';

$ticketNo=isset($_GET['ticket']) ? trim($_GET['ticket']) : '';
if($ticketNo=='') exit('Invalid ticket number.');

$stmt=$pdo->prepare("SELECT bk.*,b.bus_number,b.bus_name,b.departure_time,b.arrival_time,r.source_city,r.destination_city FROM bookings bk JOIN buses b ON bk.bus_id=b.id JOIN routes r ON b.route_id=r.id WHERE bk.ticket_no=? AND bk.user_id=?");
$stmt->execute(array($ticketNo,$_SESSION['user_id']));
$t=$stmt->fetch();

if(!$t) exit('Ticket not found.');

$seatStmt=$pdo->prepare("SELECT seat_number FROM booking_seats WHERE booking_id=? ORDER BY seat_number");
$seatStmt->execute(array($t['id']));
$seatRows=$seatStmt->fetchAll(PDO::FETCH_ASSOC);
$seatNumbers=array();

foreach($seatRows as $row){
    $seatNumbers[]=$row['seat_number'];
}

$paymentStatus=isset($t['payment_status']) ? $t['payment_status'] : 'Pending';
$bookingStatus=isset($t['booking_status']) ? $t['booking_status'] : 'Booked';

include '../includes/header.php';
?>

<style>
body{background:#f2f4fa}
.ticket-wrapper{max-width:850px;margin:30px auto 45px;padding:0 12px}
.ticket-card{background:#fff;border-radius:18px;overflow:hidden;border:1px solid #e5e7ef;box-shadow:0 12px 35px rgba(30,40,90,.10)}
.ticket-header{background:linear-gradient(120deg,#292080,#5142c5,#7654d9);color:#fff;padding:24px 30px}
.brand{font-size:27px;font-weight:900;letter-spacing:2px}
.brand-sub{font-size:10px;letter-spacing:2px;opacity:.8;margin-top:3px}
.header-label{font-size:11px;letter-spacing:2px;opacity:.8}
.ticket-number{font-size:15px;font-weight:800;margin-top:6px;letter-spacing:1px}
.ticket-body{padding:25px 30px}
.ticket-heading{display:flex;justify-content:space-between;align-items:center;gap:15px}
.ticket-heading h2{font-size:22px;font-weight:800;color:#252747;margin:0}
.ticket-heading p{font-size:12px;color:#888;margin:5px 0 0}
.status{display:inline-block;padding:7px 13px;border-radius:30px;font-size:11px;font-weight:800;text-transform:uppercase;white-space:nowrap}
.status-paid{background:#dcfce7;color:#15803d}
.status-pending{background:#fff2cc;color:#946200}
.route-box{background:#f5f4ff;border:1px solid #e9e6ff;border-radius:14px;padding:20px 22px;margin:22px 0}
.route-layout{display:flex;align-items:center;justify-content:space-between;gap:12px}
.route-side{width:38%}
.route-side.right{text-align:right}
.route-label{font-size:10px;color:#85859e;letter-spacing:2px;font-weight:800}
.route-city{font-size:23px;font-weight:900;color:#29264f;margin-top:5px;word-break:break-word}
.route-time{font-size:13px;color:#686781;margin-top:5px}
.route-middle{flex:1;text-align:center;color:#6655d7}
.route-middle .arrow{font-size:25px}
.route-middle .route-caption{font-size:9px;letter-spacing:1px;color:#85859e}
.section-title{font-size:13px;font-weight:900;color:#29264f;border-bottom:1px solid #ececf2;padding-bottom:9px;margin:20px 0 14px}
.info-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:17px 22px}
.info-label{font-size:9px;color:#9293a5;letter-spacing:1px;text-transform:uppercase;font-weight:800;margin-bottom:5px}
.info-value{font-size:13px;color:#30334f;font-weight:750;word-break:break-word}
.seat-payment{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-top:22px;padding:15px 18px;background:#f8f8fc;border:1px solid #ededf4;border-radius:12px}
.seat-label{font-size:9px;color:#9293a5;font-weight:800;letter-spacing:1px}
.seat-numbers{font-size:16px;color:#5141c2;font-weight:900;margin-top:5px}
.fare-label{font-size:9px;color:#9293a5;font-weight:800;letter-spacing:1px}
.fare-amount{font-size:24px;color:#3c2cae;font-weight:900;margin-top:3px}
.ticket-note{margin-top:19px;padding:12px 15px;background:#fff9e9;border-left:3px solid #e5b84b;border-radius:5px;font-size:11px;color:#76643a;line-height:1.6}
.ticket-footer{background:#fafaff;border-top:2px dashed #deddec;padding:17px 30px;display:flex;justify-content:space-between;align-items:center;gap:12px}
.footer-title{font-size:13px;font-weight:900;color:#39318b}
.footer-sub{font-size:10px;color:#9292a2;margin-top:3px}
.footer-right{font-size:10px;color:#85859b;text-align:right}
.ticket-actions{display:flex;justify-content:center;gap:12px;flex-wrap:wrap;margin-top:20px}
.ticket-actions a,.ticket-actions button{border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700}
@media(max-width:600px){
.ticket-header{padding:20px}
.ticket-body{padding:20px}
.ticket-footer{padding:15px 20px}
.brand{font-size:22px}
.route-city{font-size:17px}
.info-grid{grid-template-columns:repeat(2,1fr);gap:15px}
.ticket-heading h2{font-size:18px}
.route-box{padding:16px 12px}
}
@page{size:A4 portrait;margin:10mm}
@media print{
html,body{background:#fff!important;margin:0!important;padding:0!important}
body{-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}
nav,header,footer,.no-print{display:none!important}
.ticket-wrapper{width:100%;max-width:none;margin:0;padding:0}
.ticket-card{box-shadow:none;border:1px solid #ddd;border-radius:10px;overflow:hidden}
.ticket-header{padding:20px 25px!important}
.ticket-body{padding:20px 25px!important}
.ticket-footer{padding:14px 25px!important}
.route-box,.seat-payment,.ticket-header,.ticket-footer,.status{-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}
.ticket-actions{display:none!important}
.ticket-note{margin-top:14px}
}
</style>

<div class="container">
<div class="ticket-wrapper">
<div class="ticket-card">

<div class="ticket-header">
<div style="display:flex;justify-content:space-between;align-items:center;gap:15px">
<div>
<div class="brand">BUSFLOW</div>
<div class="brand-sub">YOUR JOURNEY, OUR RESPONSIBILITY</div>
</div>
<div style="text-align:right">
<div class="header-label">DIGITAL E-TICKET</div>
<div class="ticket-number"><?=e($t['ticket_no'])?></div>
</div>
</div>
</div>

<div class="ticket-body">

<div class="ticket-heading">
<div>
<h2>BOARDING PASS</h2>
<p>Your travel details are ready. Have a safe journey!</p>
</div>
<span class="status <?=strtolower($paymentStatus)=='paid'?'status-paid':'status-pending'?>">
<?=e($paymentStatus)?>
</span>
</div>

<div class="route-box">
<div class="route-layout">
<div class="route-side">
<div class="route-label">FROM</div>
<div class="route-city"><?=e($t['source_city'])?></div>
<div class="route-time"><?=e(format_time($t['departure_time']))?></div>
</div>

<div class="route-middle">
<div class="arrow">➜</div>
<div class="route-caption">YOUR ROUTE</div>
</div>

<div class="route-side right">
<div class="route-label">TO</div>
<div class="route-city"><?=e($t['destination_city'])?></div>
<div class="route-time"><?=e(format_time($t['arrival_time']))?></div>
</div>
</div>
</div>

<div class="section-title">PASSENGER & JOURNEY DETAILS</div>

<div class="info-grid">
<div>
<div class="info-label">Passenger Name</div>
<div class="info-value"><?=e($t['passenger_name'])?></div>
</div>

<div>
<div class="info-label">Phone Number</div>
<div class="info-value"><?=e($t['passenger_phone'])?></div>
</div>

<div>
<div class="info-label">Travel Date</div>
<div class="info-value"><?=e($t['travel_date'])?></div>
</div>

<div>
<div class="info-label">Bus Name</div>
<div class="info-value"><?=e($t['bus_name'])?></div>
</div>

<div>
<div class="info-label">Bus Number</div>
<div class="info-value"><?=e($t['bus_number'])?></div>
</div>

<div>
<div class="info-label">Booking Status</div>
<div class="info-value"><?=e($bookingStatus)?></div>
</div>
</div>

<div class="seat-payment">
<div>
<div class="seat-label">YOUR SEAT NUMBER(S)</div>
<div class="seat-numbers">
<?=count($seatNumbers)>0?e(implode(', ',$seatNumbers)):'Not Assigned'?>
</div>
</div>

<div style="text-align:right">
<div class="fare-label">TOTAL FARE</div>
<div class="fare-amount">₹<?=e(number_format((float)$t['total_amount'],2))?></div>
</div>
</div>

<div class="ticket-note">
<strong>Important:</strong> Please carry this ticket and a valid ID proof during your journey. Arrive at the boarding point before departure.
</div>

</div>

<div class="ticket-footer">
<div>
<div class="footer-title">THANK YOU FOR CHOOSING BUSFLOW!</div>
<div class="footer-sub">Wishing you a safe and comfortable journey.</div>
</div>
<div class="footer-right">
BUSFLOW DIGITAL TICKET<br>
Keep this ticket for verification.
</div>
</div>

</div>

<div class="ticket-actions no-print">
<button type="button" class="btn btn-primary" onclick="window.print()">Print Ticket</button>
<a href="download_ticket.php?ticket=<?=rawurlencode($t['ticket_no'])?>" class="btn btn-outline-primary">Download PDF</a>
<a href="my_bookings.php" class="btn btn-outline-primary">Back to My Booking</a>
</div>

</div>
</div>

<?php include '../includes/footer.php'; ?>