<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$success = $error = '';
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $active = $conn->query("SELECT id FROM bookings WHERE vehicle_id=$did AND status IN('pending','confirmed','in_progress')")->fetch_assoc();
    if ($active) $error = 'Cannot delete vehicle with active bookings.';
    else { $conn->query("DELETE FROM vehicles WHERE id=$did"); $success = 'Vehicle deleted.'; }
}
$vehicles = $conn->query("SELECT v.*, u.full_name as owner_name, u.phone as owner_phone, (SELECT COUNT(*) FROM bookings WHERE vehicle_id=v.id) as booking_count FROM vehicles v JOIN users u ON v.user_id=u.id ORDER BY v.created_at DESC");
$typeIcons = ['Car'=>'fa-car','Bike'=>'fa-motorcycle','Truck'=>'fa-truck','Bus'=>'fa-bus','Other'=>'fa-car-side'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicles | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
</head>
<body style="background:#f0f2f5">
<?php $activePage = 'vehicles'; include 'sidebar.php'; ?>
<div class="admin-content">
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <h5 class="mb-0 fw-bold"><i class="fas fa-car me-2 text-primary"></i>All Vehicles</h5>
        </div>
        <span class="text-muted fw-semibold"><?= $vehicles->num_rows ?> vehicles</span>
    </div>
    <?php if ($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <div class="custom-table">
        <table class="table">
            <thead><tr><th>#</th><th>Vehicle</th><th>Type</th><th>Registration</th><th>Owner</th><th>Bookings</th><th>Added</th><th>Action</th></tr></thead>
            <tbody>
                <?php if ($vehicles->num_rows > 0): $i=1; while ($v = $vehicles->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td>
                        <strong><?= htmlspecialchars($v['vehicle_name']) ?></strong><br>
                        <small class="text-muted"><?= $v['brand'] ?> <?= $v['model'] ?> (<?= $v['year'] ?>)<?= $v['color'] ? ' · '.$v['color'] : '' ?></small>
                    </td>
                    <td><i class="fas <?= $typeIcons[$v['vehicle_type']] ?? 'fa-car' ?> me-1 text-primary"></i><?= $v['vehicle_type'] ?></td>
                    <td><span class="badge bg-dark"><?= $v['registration_no'] ?></span></td>
                    <td><?= htmlspecialchars($v['owner_name']) ?><br><small class="text-muted"><?= $v['owner_phone'] ?></small></td>
                    <td class="text-center"><span class="badge bg-primary"><?= $v['booking_count'] ?></span></td>
                    <td><small><?= date('d M Y', strtotime($v['created_at'])) ?></small></td>
                    <td><a href="?delete=<?= $v['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></a></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="8" class="text-center py-4 text-muted">No vehicles registered yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
