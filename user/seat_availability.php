<?php
require_once '../includes/config.php';
require_user();
header('Content-Type: application/json; charset=utf-8');
$busId=filter_input(INPUT_GET,'bus_id',FILTER_VALIDATE_INT);
$date=trim($_GET['travel_date']??'');
if(!$busId || !preg_match('/^\d{4}-\d{2}-\d{2}$/',$date) || $date<date('Y-m-d') || !checkdate((int)substr($date,5,2),(int)substr($date,8,2),(int)substr($date,0,4))){http_response_code(400);echo json_encode(['ok'=>false,'message'=>'Invalid bus or travel date.']);exit;}
$stmt=$pdo->prepare("SELECT total_seats FROM buses WHERE id=? AND status='Active'");$stmt->execute([$busId]);$capacity=$stmt->fetchColumn();
if($capacity===false){http_response_code(404);echo json_encode(['ok'=>false,'message'=>'Bus not found or inactive.']);exit;}
$takenStmt=$pdo->prepare("SELECT bs.seat_number FROM booking_seats bs JOIN bookings bk ON bk.id=bs.booking_id WHERE bs.bus_id=? AND bs.travel_date=? AND bk.booking_status='Booked'");$takenStmt->execute([$busId,$date]);$taken=array_map('intval',array_column($takenStmt->fetchAll(),'seat_number'));
$legacyStmt=$pdo->prepare("SELECT COALESCE(SUM(bk.seats),0) FROM bookings bk WHERE bk.bus_id=? AND bk.travel_date=? AND bk.booking_status='Booked' AND NOT EXISTS (SELECT 1 FROM booking_seats bs WHERE bs.booking_id=bk.id)");$legacyStmt->execute([$busId,$date]);$legacy=min((int)$capacity,(int)$legacyStmt->fetchColumn());for($i=1;$i<=$legacy;$i++)$taken[]=$i;
$taken=array_values(array_unique($taken));sort($taken);echo json_encode(['ok'=>true,'taken'=>$taken,'available'=>max(0,(int)$capacity-count($taken))]);
