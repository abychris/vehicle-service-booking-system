<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$success = $error = '';
if (isset($_GET['toggle'])) {
    $tid = (int)$_GET['toggle'];
    $curr = $conn->query("SELECT status FROM users WHERE id=$tid")->fetch_assoc()['status'];
    $conn->query("UPDATE users SET status='" . ($curr === 'active' ? 'inactive' : 'active') . "' WHERE id=$tid");
    $success = 'User status updated.';
}
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $active = $conn->query("SELECT id FROM bookings WHERE user_id=$did AND status IN('pending','confirmed','in_progress')")->fetch_assoc();
    if ($active) $error = 'Cannot delete user with active bookings.';
    else { $conn->query("DELETE FROM users WHERE id=$did"); $success = 'User deleted.'; }
}
$users = $conn->query("SELECT u.*, (SELECT COUNT(*) FROM bookings WHERE user_id=u.id) as booking_count, (SELECT COUNT(*) FROM vehicles WHERE user_id=u.id) as vehicle_count, (SELECT COALESCE(SUM(total_amount),0) FROM bookings WHERE user_id=u.id AND payment_status='paid') as total_spent FROM users u ORDER BY u.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
</head>
<body style="background:#f0f2f5">
<?php $activePage = 'users'; include 'sidebar.php'; ?>
<div class="admin-content">
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <h5 class="mb-0 fw-bold"><i class="fas fa-users me-2 text-primary"></i>Registered Users</h5>
        </div>
        <span class="text-muted fw-semibold"><?= $users->num_rows ?> users</span>
    </div>
    <?php if ($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <div class="custom-table">
        <table class="table">
            <thead><tr><th>#</th><th>User</th><th>Phone</th><th>Vehicles</th><th>Bookings</th><th>Total Spent</th><th>Joined</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                <?php if ($users->num_rows > 0): $i=1; while ($u = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><strong><?= htmlspecialchars($u['full_name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($u['email']) ?></small></td>
                    <td><?= $u['phone'] ?></td>
                    <td class="text-center"><span class="badge bg-light text-dark border"><?= $u['vehicle_count'] ?></span></td>
                    <td class="text-center"><span class="badge bg-primary"><?= $u['booking_count'] ?></span></td>
                    <td class="fw-bold text-success"><?= formatCurrency($u['total_spent']) ?></td>
                    <td><small><?= date('d M Y', strtotime($u['created_at'])) ?></small></td>
                    <td><a href="?toggle=<?= $u['id'] ?>"><?= $u['status']==='active' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></a></td>
                    <td><a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></a></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="9" class="text-center py-4 text-muted">No users registered yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
