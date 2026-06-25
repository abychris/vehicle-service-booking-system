<?php
require_once '../includes/config.php';
if (!isset($_SESSION['mechanic_id'])) redirect(SITE_URL.'/login.php');

$pageTitle = 'Mechanic Dashboard';
$mechId = $_SESSION['mechanic_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $bid = (int)$_POST['booking_id'];
    $status = sanitize($_POST['status']);
    
    // Verify booking belongs to this mechanic
    $check = $conn->query("SELECT id FROM bookings WHERE id=$bid AND mechanic_id=$mechId")->fetch_assoc();
    if ($check && in_array($status, ['confirmed', 'in_progress', 'completed'])) {
        $conn->query("UPDATE bookings SET status='$status' WHERE id=$bid");
    }
    redirect(SITE_URL.'/mechanic/dashboard.php');
}

// Fetch assigned bookings
$bookings = $conn->query("
    SELECT b.*, v.vehicle_name, v.registration_no, u.full_name as user_name, u.phone 
    FROM bookings b 
    JOIN vehicles v ON b.vehicle_id = v.id 
    JOIN users u ON b.user_id = u.id 
    WHERE b.mechanic_id = $mechId 
    ORDER BY b.booking_date ASC, b.booking_time ASC
");
?>
<?php include '../includes/header.php'; ?>

<div class="inner-page-header sub">
    <div class="container">
        <h3 class="text-white mb-1" style="font-family:'Barlow',sans-serif;">Mechanic Portal</h3>
        <p class="text-white-50 mb-0">Welcome back, <?= htmlspecialchars($_SESSION['mechanic_name']) ?></p>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0"><i class="fa fa-clipboard-list text-primary me-2"></i>Your Assigned Jobs</h4>
        </div>

        <div class="row g-4">
            <?php if($bookings->num_rows == 0): ?>
                <div class="col-12">
                    <div class="dash-card text-center py-5">
                        <i class="fa fa-coffee fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No jobs assigned right now.</h5>
                        <p class="mb-0">Take a break or check back later!</p>
                    </div>
                </div>
            <?php else: ?>
                <?php while($b = $bookings->fetch_assoc()): ?>
                <div class="col-lg-6">
                    <div class="dash-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="mb-1 fw-bold"><?= $b['booking_no'] ?></h5>
                                <div class="text-muted small"><i class="fa fa-calendar-alt me-1"></i><?= date('d M Y', strtotime($b['booking_date'])) ?> &nbsp; <i class="fa fa-clock me-1"></i><?= date('h:i A', strtotime($b['booking_time'])) ?></div>
                            </div>
                            <?= getStatusBadge($b['status']) ?>
                        </div>
                        
                        <div class="bg-light rounded p-3 mb-3">
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="text-muted" style="font-size:0.8rem">VEHICLE</div>
                                    <div class="fw-bold"><?= htmlspecialchars($b['vehicle_name']) ?></div>
                                    <div class="small"><span class="badge bg-secondary"><?= htmlspecialchars($b['registration_no']) ?></span></div>
                                </div>
                                <div class="col-6 border-start">
                                    <div class="text-muted" style="font-size:0.8rem">CUSTOMER</div>
                                    <div class="fw-bold"><?= htmlspecialchars($b['user_name']) ?></div>
                                    <div class="small"><i class="fa fa-phone me-1"></i><?= htmlspecialchars($b['phone']) ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <div>
                                <div class="text-muted small mb-1">Services:</div>
                                <?php
                                $svcs = $conn->query("SELECT s.service_name FROM booking_services bs JOIN services s ON bs.service_id = s.id WHERE bs.booking_id = {$b['id']}");
                                while($s = $svcs->fetch_assoc()) echo "<span class='badge bg-light text-dark border me-1 mb-1'>{$s['service_name']}</span>";
                                ?>
                            </div>
                            
                            <!-- Update Status Form -->
                            <?php if(in_array($b['status'], ['pending', 'confirmed', 'in_progress'])): ?>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                    <?php if($b['status'] == 'pending'): ?>
                                    <option value="confirmed">Accept Job</option>
                                    <?php endif; ?>
                                    <?php if($b['status'] == 'confirmed'): ?>
                                    <option value="in_progress">Start Job</option>
                                    <?php endif; ?>
                                    <option value="completed">Mark Completed</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
