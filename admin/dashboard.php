<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');

$pageTitle = 'Admin Dashboard';

// Stats
$totalUsers     = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$totalBookings  = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
$pendingBookings= $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='pending'")->fetch_assoc()['c'];
$doneBookings   = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='completed'")->fetch_assoc()['c'];
$totalRevenue   = $conn->query("SELECT SUM(total_amount) as s FROM bookings WHERE payment_status='paid'")->fetch_assoc()['s'] ?? 0;
$totalMechanics = $conn->query("SELECT COUNT(*) as c FROM mechanics")->fetch_assoc()['c'];
$totalVehicles  = $conn->query("SELECT COUNT(*) as c FROM vehicles")->fetch_assoc()['c'];
$newMessages    = $conn->query("SELECT COUNT(*) as c FROM contact_messages WHERE is_read=0")->fetch_assoc()['c'];

// Recent bookings
$recentBookings = $conn->query("SELECT b.*, u.full_name as user_name, v.vehicle_name, v.registration_no
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN vehicles v ON b.vehicle_id = v.id
    ORDER BY b.created_at DESC LIMIT 8");


// Today's stats
$todayBookings = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | VehServ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="background:#f0f2f5">

<!-- Admin Sidebar -->
<?php $activePage = 'dashboard'; include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="admin-content">
    <!-- Topbar -->
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <div>
                <h5 class="mb-0 fw-bold">Dashboard</h5>
                <small class="text-muted"><?= date('l, d F Y') ?></small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-success"><i class="fas fa-circle me-1" style="font-size:0.5rem"></i>System Online</span>
            <div class="fw-semibold"><i class="fas fa-user-shield me-2 text-primary"></i><?= htmlspecialchars($_SESSION['admin_name']) ?></div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <?php $stats = [
            ['Total Bookings', $totalBookings, 'fas fa-calendar-check', 'linear-gradient(135deg,#1a73e8,#0f3460)', SITE_URL.'/admin/bookings.php'],
            ['Pending', $pendingBookings, 'fas fa-clock', 'linear-gradient(135deg,#f4a020,#e08a00)', SITE_URL.'/admin/bookings.php?status=pending'],
            ['Completed', $doneBookings, 'fas fa-check-circle', 'linear-gradient(135deg,#28a745,#1e7e34)', ''],
            ['Total Revenue', '₹'.number_format($totalRevenue,0), 'fas fa-rupee-sign', 'linear-gradient(135deg,#6f42c1,#5a32a3)', ''],
            ['Total Users', $totalUsers, 'fas fa-users', 'linear-gradient(135deg,#17a2b8,#117a8b)', SITE_URL.'/admin/users.php'],
            ['Mechanics', $totalMechanics, 'fas fa-user-cog', 'linear-gradient(135deg,#fd7e14,#d66a0d)', SITE_URL.'/admin/mechanics.php'],
            ['Vehicles', $totalVehicles, 'fas fa-car', 'linear-gradient(135deg,#20c997,#199d76)', ''],
            ['New Messages', $newMessages, 'fas fa-envelope', 'linear-gradient(135deg,#e83e8c,#c62a71)', SITE_URL.'/admin/messages.php'],
        ];
        foreach ($stats as $s): ?>
        <div class="col-xl-3 col-md-4 col-6">
            <<?= $s[4] ? "a href='{$s[4]}'" : 'div' ?> class="dash-stat-card text-decoration-none" style="background:<?= $s[3] ?>">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75 small"><?= $s[0] ?></p>
                        <h3><?= $s[1] ?></h3>
                    </div>
                    <div class="stat-icon"><i class="<?= $s[2] ?>"></i></div>
                </div>
            </<?= $s[4] ? 'a' : 'div' ?>>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <!-- Recent Bookings -->
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-list text-primary me-2"></i>Recent Bookings</h5>
                    <a href="bookings.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="custom-table">
                    <table class="table table-sm">
                        <thead>
                            <tr><th>Booking</th><th>User</th><th>Vehicle</th><th>Date</th><th>Amount</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php while ($b = $recentBookings->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-semibold"><?= $b['booking_no'] ?></td>
                                <td><?= htmlspecialchars($b['user_name']) ?></td>
                                <td><?= htmlspecialchars($b['vehicle_name']) ?></td>
                                <td><?= date('d M', strtotime($b['booking_date'])) ?></td>
                                <td><?= formatCurrency($b['total_amount']) ?></td>
                                <td><?= getStatusBadge($b['status']) ?></td>
                                <td><a href="booking_detail.php?id=<?= $b['id'] ?>" class="btn btn-xs btn-outline-primary" style="padding:2px 8px;font-size:0.75rem"><i class="fas fa-eye"></i></a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="col-lg-4">
            <div class="dashboard-card mb-3">
                <h5 class="fw-bold mb-3"><i class="fas fa-chart-pie text-primary me-2"></i>Booking Status</h5>
                <canvas id="statusChart" height="200"></canvas>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Status Pie Chart
const ctx = document.getElementById('statusChart').getContext('2d');
<?php
$statuses = ['pending','confirmed','in_progress','completed','cancelled'];
$statusCounts = [];
foreach ($statuses as $st) {
    $c = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='$st'")->fetch_assoc()['c'];
    $statusCounts[] = $c;
}
?>
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Pending','Confirmed','In Progress','Completed','Cancelled'],
        datasets: [{
            data: <?= json_encode($statusCounts) ?>,
            backgroundColor: ['#f4a020','#17a2b8','#1a73e8','#28a745','#dc3545'],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { family: 'Poppins', size: 11 } } } } }
});


</script>
</body>
</html>
