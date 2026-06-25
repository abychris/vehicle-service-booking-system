<?php
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL.'/login.php');
$pageTitle = 'Book Service';
$uid = $_SESSION['user_id'];
$error = '';

$vehicles  = $conn->query("SELECT * FROM vehicles WHERE user_id=$uid");
if ($vehicles->num_rows == 0) redirect(SITE_URL.'/user/vehicles.php?msg=add_first');
$services  = $conn->query("SELECT * FROM services WHERE status='active' ORDER BY category, service_name");
$mechanics = $conn->query("SELECT * FROM mechanics WHERE status='available'");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicleId    = (int)$_POST['vehicle_id'];
    $serviceIds   = $_POST['service_ids'] ?? [];
    $mechId       = !empty($_POST['mechanic_id']) ? (int)$_POST['mechanic_id'] : null;
    $bookingDate  = sanitize($_POST['booking_date']);
    $bookingTime  = sanitize($_POST['booking_time']);
    $payment      = sanitize($_POST['payment_method']);
    $notes        = sanitize($_POST['notes'] ?? '');

    if (empty($serviceIds)) { $error='Please select at least one service.'; }
    elseif (empty($bookingDate)||empty($bookingTime)) { $error='Please select a date and time.'; }
    elseif (strtotime($bookingDate)<strtotime('today')) { $error='Booking date cannot be in the past.'; }
    else {
        // Phase 2: Availability Engine
        $stmtCheck = $conn->prepare("SELECT COUNT(*) as c FROM bookings WHERE booking_date=? AND booking_time=? AND status!='cancelled'");
        $stmtCheck->bind_param("ss", $bookingDate, $bookingTime);
        $stmtCheck->execute();
        $slotCount = $stmtCheck->get_result()->fetch_assoc()['c'];

        if ($slotCount >= 2) {
            $error = 'Sorry, this time slot is fully booked! Please select a different time or date.';
        } else {
        $sIds = implode(',', array_map('intval',$serviceIds));
        $priceQ = $conn->query("SELECT id,price FROM services WHERE id IN ($sIds)");
        $total=0; $priceMap=[];
        while($sp=$priceQ->fetch_assoc()){ $priceMap[$sp['id']]=$sp['price']; $total+=$sp['price']; }
        $bNo = generateBookingNo();
        
        // Auto Assign Mechanic Logic
        if (!$mechId) {
            $availMechs = $conn->query("SELECT id FROM mechanics WHERE status='available' ORDER BY RAND() LIMIT 1");
            if ($availMechs->num_rows > 0) {
                $mechId = $availMechs->fetch_assoc()['id'];
            }
        }
        
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO bookings (booking_no,user_id,vehicle_id,mechanic_id,booking_date,booking_time,total_amount,payment_method,notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("siiissdss", $bNo, $uid, $vehicleId, $mechId, $bookingDate, $bookingTime, $total, $payment, $notes);
            $stmt->execute();
            $bid = $conn->insert_id;
            
            $stmtSvc = $conn->prepare("INSERT INTO booking_services (booking_id,service_id,price) VALUES (?, ?, ?)");
            foreach(array_map('intval',$serviceIds) as $sid){
                $stmtSvc->bind_param("iid", $bid, $sid, $priceMap[$sid]);
                $stmtSvc->execute();
            }
            
            
            // Booking stays 'pending' until mechanic accepts
            $conn->commit();
            
            // Phase 5: Trigger Email
            if (function_exists('sendBookingEmail')) sendBookingEmail($bid);

            // Phase 3: Redirect to Checkout for Online Payments
            if ($payment === 'online') {
                redirect(SITE_URL.'/user/checkout.php?id='.$bid);
            } else {
                redirect(SITE_URL.'/user/booking_detail.php?id='.$bid.'&new=1');
            }
        } catch (Exception $e) {
            $conn->rollback();
            $error = 'Failed to process booking. Please try again.';
        }
        }
    }
}
$minDate = date('Y-m-d',strtotime('+1 day'));
?>
<?php include '../includes/header.php'; ?>

<div class="inner-page-header sub">
    <div class="container">
        <h3 class="text-white mb-1" style="font-family:'Barlow',sans-serif;"><i class="fa fa-calendar-plus me-2"></i>Book a Service</h3>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li><li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li><li class="breadcrumb-item active">Book Service</li></ol></nav>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">

        <?php if ($error): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fa fa-exclamation-circle me-2"></i><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

        <form method="POST">
            <div class="row g-4">

                <!-- Left Column -->
                <div class="col-lg-8">

                    <!-- Step 1: Vehicle -->
                    <div class="dash-card mb-4">
                        <h5 class="mb-4"><span class="badge bg-primary me-2">1</span>Select Your Vehicle</h5>
                        <div class="row g-3">
                            <?php $vehicles->data_seek(0); while($v=$vehicles->fetch_assoc()): ?>
                            <div class="col-md-6">
                                <input type="radio" name="vehicle_id" value="<?= $v['id'] ?>" id="v<?= $v['id'] ?>" class="vehicle-rb d-none" required>
                                <label for="v<?= $v['id'] ?>" class="vehicle-opt d-block">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                            <i class="fa <?= $v['vehicle_type']==='Bike'?'fa-motorcycle':'fa-car' ?>"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= htmlspecialchars($v['vehicle_name']) ?></div>
                                            <div class="text-muted small"><?= $v['brand'].' '.$v['model'].' ('.$v['year'].')' ?></div>
                                            <span class="badge bg-secondary" style="font-size:.7rem"><?= $v['registration_no'] ?></span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <?php endwhile; ?>
                            <div class="col-12"><a href="vehicles.php" class="btn btn-outline-secondary btn-sm py-1 px-3"><i class="fa fa-plus me-1"></i>Add New Vehicle</a></div>
                        </div>
                    </div>

                    <!-- Step 2: Services -->
                    <div class="dash-card mb-4">
                        <h5 class="mb-4"><span class="badge bg-primary me-2">2</span>Select Services</h5>
                        <?php
                        if ($services->num_rows > 0) {
                            $curCat=''; $services->data_seek(0);
                            while($s=$services->fetch_assoc()):
                                if($s['category']!==$curCat){ if($curCat) echo '</div>'; $curCat=$s['category']; echo "<h6 class='text-uppercase text-muted fw-bold mb-2 mt-3' style='font-size:.75rem;letter-spacing:1px'>$curCat</h6><div class='row g-2'>"; }
                            ?>
                            <div class="col-md-6">
                                <input type="checkbox" name="service_ids[]" value="<?= $s['id'] ?>" id="s<?= $s['id'] ?>" class="service-cb d-none" data-price="<?= $s['price'] ?>">
                                <label for="s<?= $s['id'] ?>" class="service-opt d-block">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-bold small"><?= htmlspecialchars($s['service_name']) ?></div>
                                            <div class="text-muted" style="font-size:.78rem"><?= htmlspecialchars(substr($s['description'],0,55)) ?>...</div>
                                            <span class="text-muted" style="font-size:.75rem"><i class="fa fa-clock me-1"></i><?= $s['duration_hours'] ?> hr</span>
                                        </div>
                                        <span class="badge bg-primary ms-2 flex-shrink-0">₹<?= number_format($s['price'],0) ?></span>
                                    </div>
                                </label>
                            </div>
                            <?php endwhile; 
                            if($curCat) echo '</div>';
                        } else {
                            echo '<p class="text-muted">No services available right now.</p>';
                        }
                        ?>
                    </div>

                    <!-- Step 3: Schedule -->
                    <div class="dash-card">
                        <h5 class="mb-4"><span class="badge bg-primary me-2">3</span>Schedule & Preferences</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Preferred Date *</label>
                                <input type="date" name="booking_date" class="form-control" min="<?= $minDate ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Preferred Time *</label>
                                <select name="booking_time" class="form-select" required>
                                    <option value="">-- Select Time Slot --</option>
                                    <?php foreach(['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00'] as $sl): ?>
                                    <option value="<?= $sl ?>"><?= date('h:i A',strtotime($sl)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Preferred Mechanic</label>
                                <select name="mechanic_id" class="form-select">
                                    <option value="">Auto Assign</option>
                                    <?php while($m=$mechanics->fetch_assoc()): ?>
                                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['full_name']) ?> — <?= $m['specialization'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" class="form-select">
                                    <option value="cash">Cash on Service</option>
                                    <option value="online">Online Payment</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Special Notes</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Any special requests or issues with your vehicle..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Summary -->
                <div class="col-lg-4">
                    <div class="dash-card" style="position:sticky;top:80px;">
                        <h5 class="mb-4"><i class="fa fa-receipt text-primary me-2"></i>Booking Summary</h5>
                        <div class="bg-light p-4 rounded mb-3 text-center">
                            <div class="text-muted small mb-1">TOTAL AMOUNT</div>
                            <div class="display-5 fw-bold text-primary" id="totalAmount">₹0.00</div>
                        </div>
                        <p class="text-muted small"><i class="fa fa-info-circle me-1"></i>Select services above to see the total.</p>
                        <button type="submit" class="btn btn-primary w-100 py-3 mt-2">
                            Confirm Booking<i class="fa fa-arrow-right ms-3"></i>
                        </button>
                        <p class="text-center text-muted small mt-3 mb-0"><i class="fa fa-shield-alt text-success me-1"></i>Secure & Safe Booking</p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
