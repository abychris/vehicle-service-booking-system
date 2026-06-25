<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');

$pageTitle = 'Manage Bookings';

// Update status
if (isset($_POST['update_status'])) {
    $bid    = (int)$_POST['booking_id'];
    $status = sanitize($_POST['status']);
    $mechId = !empty($_POST['mechanic_id']) ? (int)$_POST['mechanic_id'] : null;
    $payment= sanitize($_POST['payment_status']);

    $mechSql = $mechId ? ", mechanic_id=$mechId" : '';
    $conn->query("UPDATE bookings SET status='$status', payment_status='$payment' $mechSql WHERE id=$bid");

    // If mechanic assigned and confirmed, update mechanic status
    if ($mechId && $status === 'in_progress') {
        $conn->query("UPDATE mechanics SET status='busy' WHERE id=$mechId");
    } elseif ($status === 'completed') {
        $conn->query("UPDATE mechanics m JOIN bookings b ON b.mechanic_id=m.id SET m.status='available' WHERE b.id=$bid");
    }

    redirect(SITE_URL . '/admin/booking_detail.php?id=' . $bid . '&updated=1');
}

$filter = sanitize($_GET['status'] ?? 'all');
$where  = $filter !== 'all' ? "WHERE b.status='$filter'" : '';

$bookings = $conn->query("SELECT b.*, u.full_name as user_name, u.phone as user_phone,
    v.vehicle_name, v.registration_no, m.full_name as mechanic_name
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN vehicles v ON b.vehicle_id = v.id
    LEFT JOIN mechanics m ON b.mechanic_id = m.id
    $where ORDER BY b.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings | VehServ Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
</head>
<body style="background:#f0f2f5">

<?php $activePage = 'bookings'; include 'sidebar.php'; ?>

<div class="admin-content">
    <div class="admin-topbar">
        <div><h5 class="mb-0 fw-bold">Manage Bookings</h5></div>
        <div class="fw-semibold text-muted"><?= $bookings->num_rows ?> bookings found</div>
    </div>

    <!-- Filters -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <?php $statuses = ['all'=>'All', 'pending'=>'Pending', 'confirmed'=>'Confirmed', 'in_progress'=>'In Progress', 'completed'=>'Completed', 'cancelled'=>'Cancelled'];
        foreach ($statuses as $k => $v): ?>
        <a href="?status=<?= $k ?>" class="btn btn-sm <?= $filter===$k ? 'btn-primary' : 'btn-outline-secondary' ?> rounded-pill"><?= $v ?></a>
        <?php endforeach; ?>
    </div>

    <div class="custom-table">
        <table class="table">
            <thead>
                <tr>
                    <th>Booking No.</th><th>User</th><th>Vehicle</th>
                    <th>Date & Time</th><th>Amount</th>
                    <th>Mechanic</th><th>Status</th><th>Payment</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($bookings->num_rows > 0):
                while ($b = $bookings->fetch_assoc()): ?>
                <tr>
                    <td><strong><?= $b['booking_no'] ?></strong></td>
                    <td>
                        <?= htmlspecialchars($b['user_name']) ?>
                        <br><small class="text-muted"><?= $b['user_phone'] ?></small>
                    </td>
                    <td>
                        <?= htmlspecialchars($b['vehicle_name']) ?>
                        <br><small class="text-muted"><?= $b['registration_no'] ?></small>
                    </td>
                    <td>
                        <?= date('d M Y', strtotime($b['booking_date'])) ?>
                        <br><small class="text-muted"><?= date('h:i A', strtotime($b['booking_time'])) ?></small>
                    </td>
                    <td class="fw-bold"><?= formatCurrency($b['total_amount']) ?></td>
                    <td><?= $b['mechanic_name'] ? htmlspecialchars($b['mechanic_name']) : '<span class="text-muted small">Unassigned</span>' ?></td>
                    <td><?= getStatusBadge($b['status']) ?></td>
                    <td><?= $b['payment_status']==='paid' ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning text-dark">Unpaid</span>' ?></td>
                    <td>
                        <a href="booking_detail.php?id=<?= $b['id'] ?>" class="btn btn-xs btn-outline-primary me-1" style="padding:3px 9px;font-size:0.8rem">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile;
                else: ?>
                <tr><td colspan="9" class="text-center py-4 text-muted">No bookings found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
