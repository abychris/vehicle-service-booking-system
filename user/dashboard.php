<?php
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL.'/login.php');
$pageTitle = 'My Dashboard';
$uid = $_SESSION['user_id'];
$totalBookings   = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE user_id=$uid")->fetch_assoc()['c'];
$pendingBookings = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE user_id=$uid AND status='pending'")->fetch_assoc()['c'];
$doneBookings    = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE user_id=$uid AND status='completed'")->fetch_assoc()['c'];
$totalVehicles   = $conn->query("SELECT COUNT(*) as c FROM vehicles WHERE user_id=$uid")->fetch_assoc()['c'];
$recent = $conn->query("SELECT b.*,v.vehicle_name,v.registration_no FROM bookings b JOIN vehicles v ON b.vehicle_id=v.id WHERE b.user_id=$uid ORDER BY b.created_at DESC LIMIT 6");
?>
<?php include '../includes/header.php'; ?>

<div class="inner-page-header sub">
    <div class="container">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:52px;height:52px;font-size:1.3rem;flex-shrink:0;"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            <div>
                <h3 class="text-white mb-0" style="font-family:'Barlow',sans-serif;">Welcome, <?= htmlspecialchars(explode(' ',$_SESSION['user_name'])[0]) ?>!</h3>
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li><li class="breadcrumb-item active">Dashboard</li></ol></nav>
            </div>
        </div>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">

        <!-- Stat Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-6">
                <a href="bookings.php" class="stat-card text-decoration-none" style="background:var(--secondary);">
                    <p>Total Bookings</p><h3><?= $totalBookings ?></h3>
                    <div class="icon-bg"><i class="fa fa-calendar-check"></i></div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="bookings.php?status=pending" class="stat-card text-decoration-none" style="background:#e08a00;">
                    <p>Pending</p><h3><?= $pendingBookings ?></h3>
                    <div class="icon-bg"><i class="fa fa-clock"></i></div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="bookings.php?status=completed" class="stat-card text-decoration-none" style="background:#1a7a40;">
                    <p>Completed</p><h3><?= $doneBookings ?></h3>
                    <div class="icon-bg"><i class="fa fa-check-circle"></i></div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="vehicles.php" class="stat-card text-decoration-none" style="background:var(--primary);">
                    <p>My Vehicles</p><h3><?= $totalVehicles ?></h3>
                    <div class="icon-bg"><i class="fa fa-car"></i></div>
                </a>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="dash-card">
                    <h5 class="mb-3"><i class="fa fa-bolt text-primary me-2"></i>Quick Actions</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="book_service.php" class="btn btn-primary py-2 px-4"><i class="fa fa-calendar-plus me-2"></i>Book Service<i class="fa fa-arrow-right ms-2"></i></a>
                        <a href="vehicles.php" class="btn btn-secondary py-2 px-4"><i class="fa fa-car me-2"></i>My Vehicles</a>
                        <a href="bookings.php" class="btn btn-outline-secondary py-2 px-4"><i class="fa fa-list me-2"></i>All Bookings</a>
                        <a href="profile.php" class="btn btn-outline-secondary py-2 px-4"><i class="fa fa-user-edit me-2"></i>Profile</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="row">
            <div class="col-12">
                <div class="dash-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0"><i class="fa fa-history text-primary me-2"></i>Recent Bookings</h5>
                        <a href="bookings.php" class="btn btn-outline-primary btn-sm py-1 px-3">View All</a>
                    </div>
                    <?php if ($recent->num_rows > 0): ?>
                    <div class="custom-table">
                        <table class="table table-hover">
                            <thead><tr><th>Booking No.</th><th>Vehicle</th><th>Date</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody>
                            <?php while($b=$recent->fetch_assoc()): ?>
                            <tr>
                                <td><strong class="text-primary"><?= $b['booking_no'] ?></strong></td>
                                <td><?= htmlspecialchars($b['vehicle_name']) ?><br><small class="text-muted"><?= $b['registration_no'] ?></small></td>
                                <td><?= date('d M Y',strtotime($b['booking_date'])) ?><br><small class="text-muted"><?= date('h:i A',strtotime($b['booking_time'])) ?></small></td>
                                <td class="fw-bold">₹<?= number_format($b['total_amount'],0) ?></td>
                                <td><?= getStatusBadge($b['status']) ?></td>
                                <td><a href="booking_detail.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary py-1 px-2"><i class="fa fa-eye"></i></a></td>
                            </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fa fa-calendar-times fa-3x text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-3">No bookings yet.</p>
                        <a href="book_service.php" class="btn btn-primary py-2 px-4">Book Your First Service<i class="fa fa-arrow-right ms-2"></i></a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>
<?php include '../includes/footer.php'; ?>
