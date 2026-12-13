<?php
require_once '../includes/config.php';
require_user();

$assetPrefix = '../';
$title = 'Book Ticket';
$errors = array();

$busId = isset($_GET['bus_id']) ? (int)$_GET['bus_id'] : (isset($_POST['bus_id']) ? (int)$_POST['bus_id'] : 0);

$s = $pdo->prepare("SELECT b.*,r.source_city,r.destination_city,r.fare,r.distance_km FROM buses b JOIN routes r ON b.route_id=r.id WHERE b.id=? AND b.status='Active'");
$s->execute(array($busId));
$bus = $s->fetch();

if (!$bus) {
    http_response_code(404);
    exit('Bus not found or inactive.');
}

$travelDate = isset($_GET['travel_date']) ? $_GET['travel_date'] : date('Y-m-d');
$error = '';


// Seat availability function
function seat_state($pdo, $busId, $date, $capacity) {

    $takenStmt = $pdo->prepare("
        SELECT bs.seat_number
        FROM booking_seats bs
        JOIN bookings bk ON bk.id=bs.booking_id
        WHERE bs.bus_id=?
        AND bs.travel_date=?
        AND bk.booking_status='Booked'
    ");

    $takenStmt->execute(array($busId, $date));

    $rows = $takenStmt->fetchAll(PDO::FETCH_ASSOC);
    $taken = array();

    foreach ($rows as $row) {
        $taken[] = (int)$row['seat_number'];
    }

    // Reserve seats from older bookings
    $legacyStmt = $pdo->prepare("
        SELECT COALESCE(SUM(bk.seats),0)
        FROM bookings bk
        WHERE bk.bus_id=?
        AND bk.travel_date=?
        AND bk.booking_status='Booked'
        AND NOT EXISTS (
            SELECT 1
            FROM booking_seats bs
            WHERE bs.booking_id=bk.id
        )
    ");

    $legacyStmt->execute(array($busId, $date));

    $legacyCount = min($capacity, (int)$legacyStmt->fetchColumn());

    for ($i = 1; $i <= $legacyCount; $i++) {
        $taken[] = $i;
    }

    return array_values(array_unique($taken));
}


// Booking form processing
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    verify_csrf();

    $passengerName = isset($_POST['passenger_name']) ? trim($_POST['passenger_name']) : '';

    $passengerPhone = isset($_POST['passenger_phone']) ? trim($_POST['passenger_phone']) : '';

    $travelDate = isset($_POST['travel_date']) ? trim($_POST['travel_date']) : '';

    $paymentMethod = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';

    $selectedSeats = isset($_POST['seat_numbers']) ? $_POST['seat_numbers'] : array();

    if (!is_array($selectedSeats)) {
        $selectedSeats = array();
    }

    $cleanSeats = array();

    foreach ($selectedSeats as $seat) {

        if (is_scalar($seat) && ctype_digit((string)$seat) && (int)$seat > 0) {
            $cleanSeats[] = (int)$seat;
        }
    }

    $selectedSeats = array_values(array_unique($cleanSeats));

    $seats = count($selectedSeats);

    $today = date('Y-m-d');

    // Passenger name validation
    $nameLength = function_exists('mb_strlen') ? mb_strlen($passengerName) : strlen($passengerName);

    if ($passengerName == '' || $nameLength > 100) {

        $error = 'Enter a valid passenger name (maximum 100 characters).';
    }

    // Passenger phone validation
    elseif (!preg_match('/^[0-9+() .-]{7,20}$/', $passengerPhone)) {

        $error = 'Enter a valid phone number.';
    }

    // Payment method validation
    elseif (!in_array($paymentMethod, array('Online Payment', 'Cash at Counter'), true)) {

        $error = 'Please select a valid payment method.';
    }

    // Travel date validation
    elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $travelDate) ||
        !checkdate((int)substr($travelDate, 5, 2), (int)substr($travelDate, 8, 2), (int)substr($travelDate, 0, 4)) ||
        $travelDate < $today) {

        $error = 'Choose a valid travel date that is today or later.';
    }

    // Seat validation
    elseif ($seats < 1 || $seats > (int)$bus['total_seats']) {

        $error = 'Select at least one valid seat.';
    }

    elseif (min($selectedSeats) < 1 || max($selectedSeats) > (int)$bus['total_seats']) {

        $error = 'One or more selected seats are invalid.';
    }

    else {

        try {

            $pdo->beginTransaction();

            // Lock bus record to prevent double booking
            $lock = $pdo->prepare("
                SELECT total_seats,status
                FROM buses
                WHERE id=?
                FOR UPDATE
            ");

            $lock->execute(array($bus['id']));

            $lockedBus = $lock->fetch();

            if (!$lockedBus || $lockedBus['status'] != 'Active') {

                throw new RuntimeException('This bus is no longer available.');
            }

            // Check occupied seats again
            $taken = seat_state(
                $pdo,
                (int)$bus['id'],
                $travelDate,
                (int)$lockedBus['total_seats']
            );

            $conflicts = array_intersect($selectedSeats, $taken);

            if (!empty($conflicts)) {

                throw new RuntimeException(
                    'Selected seat(s) have just been booked. Please choose other seats.'
                );
            }

            // Calculate booking amount
            $total = $seats * (float)$bus['fare'];

            // Generate ticket number
            $ticket = ticket_no();

            // Insert booking with payment method
            $insert = $pdo->prepare("
                INSERT INTO bookings
                (
                    ticket_no,
                    user_id,
                    bus_id,
                    passenger_name,
                    passenger_phone,
                    travel_date,
                    seats,
                    total_amount,
                    payment_status,
                    payment_method,
                    booking_status
                )
                VALUES
                (
                    ?,?,?,?,?,?,?,?,
                    'Pending',
                    ?,
                    'Booked'
                )
            ");

            $insert->execute(array(
                $ticket,
                $_SESSION['user_id'],
                $bus['id'],
                $passengerName,
                $passengerPhone,
                $travelDate,
                $seats,
                $total,
                $paymentMethod
            ));

            $bookingId = (int)$pdo->lastInsertId();

            // Insert selected seats
            $seatInsert = $pdo->prepare("
                INSERT INTO booking_seats
                (booking_id,bus_id,travel_date,seat_number)
                VALUES(?,?,?,?)
            ");

            foreach ($selectedSeats as $seatNumber) {

                $seatInsert->execute(array(
                    $bookingId,
                    $bus['id'],
                    $travelDate,
                    $seatNumber
                ));
            }

            $pdo->commit();

            // Redirect to ticket page
            redirect('ticket.php?ticket=' . rawurlencode($ticket));

        } catch (RuntimeException $ex) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = $ex->getMessage();

        } catch (Exception $ex) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('Bus booking failed: ' . $ex->getMessage());

            $error = 'We could not complete your booking. Please refresh the page and try again.';
        }
    }
}


// Validate travel date
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $travelDate) ||
    !checkdate((int)substr($travelDate, 5, 2), (int)substr($travelDate, 8, 2), (int)substr($travelDate, 0, 4)) ||
    $travelDate < date('Y-m-d')) {

    $travelDate = date('Y-m-d');
}


// Calculate available seats
$capacity = (int)$bus['total_seats'];

$takenSeats = seat_state(
    $pdo,
    (int)$bus['id'],
    $travelDate,
    $capacity
);

$availableSeats = max(0, $capacity - count($takenSeats));


// Selected seats
$selectedForDisplay = isset($_POST['seat_numbers']) ? $_POST['seat_numbers'] : array();

if (!is_array($selectedForDisplay)) {
    $selectedForDisplay = array();
}

$selectedForDisplay = array_map('intval', $selectedForDisplay);


// Preserve selected payment method
$selectedPayment = isset($_POST['payment_method']) ? $_POST['payment_method'] : '';

include '../includes/header.php';
?>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-9">

            <div class="card shadow-soft">

                <div class="card-body p-4 p-md-5">

                    <div class="eyebrow mb-3">
                        <span class="eyebrow-dot"></span>
                        Confirm Booking
                    </div>

                    <h2><?= e($bus['bus_name']) ?></h2>

                    <p class="text-muted mb-4">

                        <?= e($bus['source_city']) ?>
                        to
                        <?= e($bus['destination_city']) ?>

                        · <?= e(format_time($bus['departure_time'])) ?>

                        - <?= e(format_time($bus['arrival_time'])) ?>

                        · ₹<?= e($bus['fare']) ?> per seat

                    </p>


                    <?php if ($error): ?>

                        <div class="alert alert-danger">
                            <?= e($error) ?>
                        </div>

                    <?php endif; ?>


                    <div class="alert alert-info">

                        Available seats for

                        <strong id="availabilityDate">
                            <?= e($travelDate) ?>
                        </strong>:

                        <strong id="availableCount">
                            <?= $availableSeats ?>
                        </strong>

                    </div>


                    <form method="post"
                          id="bookingForm"
                          data-fare="<?= e($bus['fare']) ?>"
                          data-bus-id="<?= (int)$bus['id'] ?>"
                          data-capacity="<?= $capacity ?>">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= e(csrf_token()) ?>">

                        <input type="hidden"
                               name="bus_id"
                               value="<?= (int)$bus['id'] ?>">


                        <!-- PASSENGER DETAILS -->

                        <div class="row g-3 mb-4">

                            <div class="col-md-6">

                                <label class="form-label">
                                    Passenger Name
                                </label>

                                <input class="form-control"
                                       name="passenger_name"
                                       maxlength="100"
                                       value="<?= e(isset($_POST['passenger_name']) ? $_POST['passenger_name'] : (isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '')) ?>"
                                       required>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Passenger Phone
                                </label>

                                <input class="form-control"
                                       type="tel"
                                       name="passenger_phone"
                                       maxlength="20"
                                       value="<?= e(isset($_POST['passenger_phone']) ? $_POST['passenger_phone'] : '') ?>"
                                       placeholder="Phone number"
                                       required>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Travel Date
                                </label>

                                <input class="form-control"
                                       id="travelDate"
                                       name="travel_date"
                                       type="date"
                                       min="<?= date('Y-m-d') ?>"
                                       value="<?= e($travelDate) ?>"
                                       required>

                            </div>

                        </div>


                        <!-- SEAT LEGEND -->

                        <div class="d-flex flex-wrap gap-3 align-items-center mb-3 small">

                            <span>
                                <span class="seat-legend available"></span>
                                Available
                            </span>

                            <span>
                                <span class="seat-legend selected"></span>
                                Selected
                            </span>

                            <span>
                                <span class="seat-legend occupied"></span>
                                Booked
                            </span>

                            <span class="ms-auto text-muted">
                                Select your seat(s)
                            </span>

                        </div>


                        <!-- SEAT SELECTION -->

                        <div class="seat-bus-shell mb-4">

                            <div class="seat-driver">
                                DRIVER
                            </div>

                            <div class="seat-grid"
                                 id="seatGrid"
                                 aria-label="Choose seats">

                                <?php for ($i = 1; $i <= $capacity; $i++): ?>

                                    <?php

                                    $occupied = in_array($i, $takenSeats, true);

                                    $chosen = in_array($i, $selectedForDisplay, true) && !$occupied;

                                    ?>

                                    <label class="seat-option <?= $occupied ? 'is-occupied' : ($chosen ? 'is-selected' : '') ?>">

                                        <input type="checkbox"
                                               name="seat_numbers[]"
                                               value="<?= $i ?>"
                                               <?= $occupied ? 'disabled' : '' ?>
                                               <?= $chosen ? 'checked' : '' ?>>

                                        <span><?= $i ?></span>

                                    </label>

                                <?php endfor; ?>

                            </div>

                        </div>


                        <!-- SEAT AND TOTAL DETAILS -->

                        <div class="row g-3 align-items-end mb-4">

                            <div class="col-md-6">

                                <label class="form-label">
                                    Selected Seats
                                </label>

                                <div class="readonly-pill"
                                     id="selectedSeatsText">

                                    <?= $selectedForDisplay ? e(implode(', ', $selectedForDisplay)) : 'None selected' ?>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Total Amount
                                </label>

                                <div class="readonly-pill fs-4 fw-bold"
                                     id="bookingTotal">

                                    ₹<?= e(number_format(count($selectedForDisplay) * (float)$bus['fare'], 2)) ?>

                                </div>

                            </div>

                        </div>


                        <!-- PAYMENT METHOD SELECTION -->

                        <div class="payment-section mb-4">

                            <div class="payment-heading mb-3">

                                <h4>Choose Payment Method</h4>

                                <p>
                                    Select your preferred payment option.
                                </p>

                            </div>


                            <div class="row g-3">


                                <!-- ONLINE PAYMENT -->

                                <div class="col-md-6">

                                    <label class="payment-option w-100">

                                        <input type="radio"
                                               name="payment_method"
                                               value="Online Payment"
                                               <?= $selectedPayment == 'Online Payment' ? 'checked' : '' ?>
                                               required>

                                        <div class="payment-card">

                                            <div class="payment-icon">
                                                💳
                                            </div>

                                            <h5>Online Payment</h5>

                                            <p>
                                                UPI, Debit Card, Credit Card and Net Banking.
                                            </p>

                                            <span class="badge bg-primary">
                                                Secure Checkout
                                            </span>

                                        </div>

                                    </label>

                                </div>


                                <!-- CASH AT COUNTER -->

                                <div class="col-md-6">

                                    <label class="payment-option w-100">

                                        <input type="radio"
                                               name="payment_method"
                                               value="Cash at Counter"
                                               <?= $selectedPayment == 'Cash at Counter' ? 'checked' : '' ?>
                                               required>

                                        <div class="payment-card">

                                            <div class="payment-icon">
                                                💵
                                            </div>

                                            <h5>Cash at Counter</h5>

                                            <p>
                                                Pay directly at the bus counter.
                                            </p>

                                            <span class="badge bg-success">
                                                Pay Later
                                            </span>

                                        </div>

                                    </label>

                                </div>

                            </div>

                        </div>


                        <!-- CONFIRM BOOKING -->

                        <button type="submit"
                                class="btn btn-success w-100 mt-3"
                                id="confirmBooking"
                                <?= $availableSeats < 1 ? 'disabled' : '' ?>>

                            Confirm Booking

                        </button>


                        <p class="small text-muted mt-3 mb-0">

                            Seat availability refreshes when you change the travel date and is verified again when you confirm.

                            Online payments require payment verification. Cash payments remain pending until confirmed by an administrator.

                        </p>


                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- CSS DESIGN -->

<style>

/* SEAT DESIGN */

.seat-bus-shell {
    border: 1px solid #dce3f1;
    border-radius: 18px;
    padding: 20px;
    max-width: 560px;
    margin: auto;
    background: #f8faff;
}

.seat-driver {
    border: 1px dashed #9aa9c4;
    border-radius: 10px;
    text-align: center;
    padding: 8px;
    margin: 0 0 18px auto;
    width: 42%;
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .08em;
    color: #65718a;
}

.seat-grid {
    display: grid;
    grid-template-columns: repeat(4,minmax(42px,1fr));
    gap: 12px;
    max-width: 380px;
    margin: auto;
}

.seat-option {
    position: relative;
    cursor: pointer;
}

.seat-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.seat-option span {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    border: 1px solid #b9c8e0;
    border-radius: 10px 10px 6px 6px;
    background: #fff;
    color: #34415b;
    font-weight: 700;
    transition: .15s;
}

.seat-option:not(.is-occupied) input:focus-visible+span {
    outline: 3px solid #8caaff;
}

.seat-option:not(.is-occupied):hover span {
    border-color: #4c65ee;
}

.seat-option.is-selected span {
    background: #4c65ee;
    color: #fff;
    border-color: #4c65ee;
}

.seat-option.is-occupied {
    cursor: not-allowed;
}

.seat-option.is-occupied span {
    background: #e3e7ef;
    color: #929bad;
    border-color: #d2d8e3;
    text-decoration: line-through;
}

.seat-legend {
    display: inline-block;
    width: 12px;
    height: 12px;
    border-radius: 3px;
    background: #fff;
    border: 1px solid #b9c8e0;
    vertical-align: -1px;
    margin-right: 5px;
}

.seat-legend.selected {
    background: #4c65ee;
    border-color: #4c65ee;
}

.seat-legend.occupied {
    background: #e3e7ef;
    border-color: #d2d8e3;
}


/* PAYMENT SECTION */

.payment-section {
    padding: 22px;
    background: #fafaff;
    border: 1px solid #e6e7f2;
    border-radius: 16px;
}

.payment-heading h4 {
    font-size: 19px;
    font-weight: 800;
    color: #29264f;
    margin-bottom: 5px;
}

.payment-heading p {
    color: #85859e;
    font-size: 13px;
    margin-bottom: 0;
}


/* PAYMENT CARDS */

.payment-option {
    display: block;
    cursor: pointer;
    height: 100%;
}

.payment-option input {
    position: absolute;
    opacity: 0;
    width: 1px;
    height: 1px;
}

.payment-card {
    border: 2px solid #e1e5f0;
    border-radius: 14px;
    padding: 22px;
    background: #fff;
    height: 100%;
    min-height: 190px;
    transition: all .3s ease;
}

.payment-card:hover {
    border-color: #5141c2;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(81,65,194,.08);
}

.payment-option input:checked + .payment-card {
    border-color: #5141c2;
    background: #f5f3ff;
    box-shadow: 0 5px 18px rgba(81,65,194,.12);
}

.payment-option input:focus-visible + .payment-card {
    outline: 3px solid #8caaff;
    outline-offset: 3px;
}

.payment-icon {
    font-size: 32px;
    margin-bottom: 13px;
}

.payment-card h5 {
    font-size: 16px;
    font-weight: 800;
    color: #29264f;
    margin-bottom: 8px;
}

.payment-card p {
    font-size: 13px;
    color: #777;
    line-height: 1.6;
    margin-bottom: 14px;
}

.payment-card .badge {
    padding: 7px 11px;
    font-size: 10px;
}


/* RESPONSIVE DESIGN */

@media(max-width:480px) {

    .seat-grid {
        gap: 8px;
    }

    .seat-option span {
        min-height: 38px;
    }

    .payment-section {
        padding: 15px;
    }

    .payment-card {
        min-height: auto;
        padding: 18px;
    }

}

</style>


<!-- JAVASCRIPT -->

<script>

(function() {

    var form = document.getElementById('bookingForm');

    if (!form) return;

    var grid = document.getElementById('seatGrid');

    var dateInput = document.getElementById('travelDate');

    var fare = Number(form.getAttribute('data-fare') || 0);

    var capacity = Number(form.getAttribute('data-capacity') || 0);

    var busId = Number(form.getAttribute('data-bus-id') || 0);

    var total = document.getElementById('bookingTotal');

    var selectedText = document.getElementById('selectedSeatsText');

    var availableCount = document.getElementById('availableCount');

    var dateLabel = document.getElementById('availabilityDate');

    var confirmBtn = document.getElementById('confirmBooking');


    // Update selected seats and total amount

    function update() {

        var checked = grid.querySelectorAll('input[name="seat_numbers[]"]:checked');

        var selected = [];

        for (var i = 0; i < checked.length; i++) {

            selected.push(Number(checked[i].value));

        }

        selected.sort(function(a, b) {

            return a - b;

        });

        selectedText.textContent = selected.length ? selected.join(', ') : 'None selected';

        total.textContent = '₹' + (selected.length * fare).toFixed(2);

        confirmBtn.disabled = selected.length < 1;

    }


    // Seat selection

    grid.addEventListener('change', function(e) {

        if (e.target.matches('input[name="seat_numbers[]"]')) {

            e.target.closest('.seat-option').classList.toggle('is-selected', e.target.checked);

            update();

        }

    });


    // Refresh seat availability when date changes

    dateInput.addEventListener('change', function() {

        if (!dateInput.value) return;

        dateLabel.textContent = dateInput.value;

        confirmBtn.disabled = true;

        grid.innerHTML = '<p class="text-muted">Refreshing seat availability...</p>';

        var url = 'seat_availability.php?bus_id='
            + encodeURIComponent(busId)
            + '&travel_date='
            + encodeURIComponent(dateInput.value);


        fetch(url, {

            headers: {
                'Accept': 'application/json'
            }

        })

        .then(function(response) {

            if (!response.ok) {

                throw new Error('Could not refresh seats');

            }

            return response.json();

        })

        .then(function(data) {

            if (!data.ok) {

                throw new Error(data.message || 'Could not refresh seats');

            }

            grid.innerHTML = '';

            for (var i = 1; i <= capacity; i++) {

                var occupied = data.taken.indexOf(i) !== -1;

                var label = document.createElement('label');

                label.className = 'seat-option' + (occupied ? ' is-occupied' : '');

                var input = document.createElement('input');

                input.type = 'checkbox';

                input.name = 'seat_numbers[]';

                input.value = String(i);

                if (occupied) {

                    input.disabled = true;

                }

                var span = document.createElement('span');

                span.textContent = String(i);

                label.appendChild(input);

                label.appendChild(span);

                grid.appendChild(label);

            }

            availableCount.textContent = data.available;

            update();

            confirmBtn.disabled = data.available < 1;

        })

        .catch(function(err) {

            grid.innerHTML = '<p class="text-danger">Could not refresh seats. Please refresh the page.</p>';

            availableCount.textContent = '—';

            confirmBtn.disabled = true;

        });

    });


    update();

})();

</script>


<?php include '../includes/footer.php'; ?>