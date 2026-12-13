<?php
require_once '../includes/config.php';
require_user();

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

/* PDF TEXT HELPER */
function pdfText($text){
    $text=(string)$text;
    if(function_exists('iconv')){
        $converted=@iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$text);
        if($converted!==false) $text=$converted;
    }
    $text=preg_replace('/[^\x20-\x7E]/','',$text);
    return str_replace(array('\\','(',')'),array('\\\\','\\(','\\)'),$text);
}

/* PDF DRAWING HELPERS */
function pdfWriteText($x,$y,$size,$text,$color){
    return $color." rg\nBT\n/F1 ".$size." Tf\n".$x." ".$y." Td\n(".pdfText($text).") Tj\nET\n";
}

function pdfRect($x,$y,$w,$h,$color){
    return $color." rg\n".$x." ".$y." ".$w." ".$h." re f\n";
}

function pdfLine($x1,$y1,$x2,$y2,$color,$width){
    return $color." RG\n".$width." w\n".$x1." ".$y1." m\n".$x2." ".$y2." l\nS\n";
}

/* COLORS */
$purple="0.20 0.15 0.57";
$dark="0.15 0.16 0.30";
$grey="0.48 0.49 0.58";
$light="0.96 0.95 1";
$white="1 1 1";
$green="0.08 0.50 0.25";
$yellow="0.58 0.38 0.02";

/* A4 PAGE */
$content="";

/* MAIN TICKET BORDER */
$content.=pdfRect(0,0,595,842,$white);

/* HEADER */
$content.=pdfRect(0,700,595,142,$purple);
$content.=pdfWriteText(42,790,25,"BUSFLOW",$white);
$content.=pdfWriteText(43,771,8,"YOUR JOURNEY, OUR RESPONSIBILITY",$white);
$content.=pdfWriteText(410,790,9,"DIGITAL E-TICKET",$white);
$content.=pdfWriteText(410,771,11,$t['ticket_no'],$white);
$content.=pdfLine(42,752,553,752,"0.75 0.72 0.92",0.7);

/* TITLE */
$content.=pdfWriteText(42,718,17,"BOARDING PASS",$dark);
$content.=pdfWriteText(42,686,9,"Your travel details are ready. Have a safe journey!",$grey);

/* PAYMENT STATUS */
$statusColor=strtolower($paymentStatus)=='paid'?$green:$yellow;
$content.=pdfRect(442,680,111,23,$statusColor);
$content.=pdfWriteText(455,688,9,strtoupper($paymentStatus),$white);

/* ROUTE BOX */
$content.=pdfRect(42,565,511,91,$light);
$content.=pdfWriteText(60,630,8,"FROM",$grey);
$content.=pdfWriteText(60,601,19,$t['source_city'],$purple);
$content.=pdfWriteText(60,582,10,format_time($t['departure_time']),$grey);

$content.=pdfWriteText(280,610,22,"->",$purple);
$content.=pdfWriteText(268,590,7,"YOUR ROUTE",$grey);

$content.=pdfWriteText(410,630,8,"TO",$grey);
$content.=pdfWriteText(410,601,19,$t['destination_city'],$purple);
$content.=pdfWriteText(410,582,10,format_time($t['arrival_time']),$grey);

/* PASSENGER DETAILS */
$content.=pdfWriteText(42,535,12,"PASSENGER & JOURNEY DETAILS",$dark);
$content.=pdfLine(42,523,553,523,"0.86 0.86 0.90",0.8);

/* ROW 1 */
$content.=pdfWriteText(42,495,8,"PASSENGER NAME",$grey);
$content.=pdfWriteText(42,478,11,$t['passenger_name'],$dark);

$content.=pdfWriteText(225,495,8,"PHONE NUMBER",$grey);
$content.=pdfWriteText(225,478,11,$t['passenger_phone'],$dark);

$content.=pdfWriteText(410,495,8,"TRAVEL DATE",$grey);
$content.=pdfWriteText(410,478,11,$t['travel_date'],$dark);

/* ROW 2 */
$content.=pdfWriteText(42,438,8,"BUS NAME",$grey);
$content.=pdfWriteText(42,421,11,$t['bus_name'],$dark);

$content.=pdfWriteText(225,438,8,"BUS NUMBER",$grey);
$content.=pdfWriteText(225,421,11,$t['bus_number'],$dark);

$content.=pdfWriteText(410,438,8,"BOOKING STATUS",$grey);
$content.=pdfWriteText(410,421,11,$bookingStatus,$dark);

/* SEAT AND FARE BOX */
$content.=pdfRect(42,330,511,62,"0.97 0.97 0.99");
$content.=pdfWriteText(60,371,8,"YOUR SEAT NUMBER(S)",$grey);

$seats=count($seatNumbers)>0?implode(', ',$seatNumbers):'Not Assigned';
$content.=pdfWriteText(60,348,14,$seats,$purple);

$content.=pdfWriteText(415,371,8,"TOTAL FARE",$grey);
$content.=pdfWriteText(415,344,20,"INR ".number_format((float)$t['total_amount'],2),$purple);

/* IMPORTANT NOTE */
$content.=pdfRect(42,270,511,39,"1.00 0.98 0.92");
$content.=pdfWriteText(55,293,8,"IMPORTANT",$yellow);
$content.=pdfWriteText(55,279,8,"Carry this ticket and a valid ID proof during your journey.",$dark);

/* FOOTER */
$content.=pdfLine(42,235,553,235,"0.80 0.80 0.86",0.8);
$content.=pdfWriteText(42,207,11,"THANK YOU FOR CHOOSING BUSFLOW!",$purple);
$content.=pdfWriteText(42,190,8,"Wishing you a safe and comfortable journey.",$grey);
$content.=pdfWriteText(415,207,8,"BUSFLOW DIGITAL TICKET",$grey);
$content.=pdfWriteText(415,190,8,"Keep this ticket for verification.",$grey);

/* CREATE PDF */
$objects=array();

$objects[1]="<< /Type /Catalog /Pages 2 0 R >>";
$objects[2]="<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
$objects[3]="<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>";
$objects[4]="<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
$objects[5]="<< /Length ".strlen($content)." >>\nstream\n".$content."endstream";

$pdf="%PDF-1.4\n";
$offsets=array(0);

for($i=1;$i<=5;$i++){
    $offsets[$i]=strlen($pdf);
    $pdf.=$i." 0 obj\n".$objects[$i]."\nendobj\n";
}

$xrefPosition=strlen($pdf);
$pdf.="xref\n0 6\n";
$pdf.="0000000000 65535 f \n";

for($i=1;$i<=5;$i++){
    $pdf.=sprintf("%010d 00000 n \n",$offsets[$i]);
}

$pdf.="trailer\n<< /Size 6 /Root 1 0 R >>\n";
$pdf.="startxref\n".$xrefPosition."\n%%EOF";

/* DOWNLOAD */
if(!headers_sent()){
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="BusFlow_'.$ticketNo.'.pdf"');
    header('Content-Length: '.strlen($pdf));
    header('Cache-Control: private, max-age=0, must-revalidate');
    echo $pdf;
    exit;
}

exit('Unable to generate PDF.');
?>