<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');

$id = (int)($_GET['id'] ?? 0);
$updated = isset($_GET['updated']);

$booking = $conn->query("SELECT b.*, u.full_name as user_name, u.phone as user_phone, u.email as user_email,
    v.vehicle_name, v.registration_no, v.brand, v.model, v.year, v.vehicle_type, v.color,
    m.full_name as mechanic_name, m.phone as mechanic_phone, m.specialization
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN vehicles v ON b.vehicle_id = v.id
    LEFT JOIN mechanics m ON b.mechanic_id = m.id
    WHERE b.id = $id")->fetch_assoc();

if (!$booking) redirect(SITE_URL . '/admin/bookings.php');

$services = $conn->query("SELECT bs.price, s.service_name, s.duration_hours FROM booking_services bs
    JOIN services s ON bs.service_id = s.id WHERE bs.booking_id = $id");

$mechanics = $conn->query("SELECT * FROM mechanics WHERE status != 'inactive' ORDER BY full_name");
$review    = $conn->query("SELECT * FROM reviews WHERE booking_id=$id")->fetch_assoc();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus  = sanitize($_POST['status']);
    $newPayment = sanitize($_POST['payment_status']);
    $mechId     = !empty($_POST['mechanic_id']) ? (int)$_POST['mechanic_id'] : 'NULL';

    $conn->query("UPDATE bookings SET status='$newStatus', payment_status='$newPayment', mechanic_id=$mechId WHERE id=$id");

    if (is_int($mechId) && $newStatus === 'in_progress') {
        $conn->query("UPDATE mechanics SET status='busy' WHERE id=$mechId");
    }
    if ($newStatus === 'completed') {
        $conn->query("UPDATE mechanics SET status='available' WHERE id=(SELECT mechanic_id FROM bookings WHERE id=$id)");
    }

    redirect(SITE_URL . "/admin/booking_detail.php?id=$id&updated=1");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking <?= $booking['booking_no'] ?> | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
</head>
<body style="background:#f0f2f5">

<?php $activePage = 'booking_detail'; include 'sidebar.php'; ?>

<div class="admin-content">
    <div class="admin-topbar">
        <div>
            <a href="bookings.php" class="btn btn-sm btn-outline-secondary me-2"><i class="fas fa-arrow-left me-1"></i>Back</a>
            <strong><?= $booking['booking_no'] ?></strong> — Booking Detail
        </div>
        <?= getStatusBadge($booking['status']) ?>
    </div>

    <?php if ($updated): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i>Booking updated successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Booking Services -->
            <div class="dashboard-card mb-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-tools text-primary me-2"></i>Services Booked</h5>
                <table class="table table-borderless">
                    <thead class="table-light">
                        <tr><th>Service</th><th>Duration</th><th class="text-end">Price</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($s = $services->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['service_name']) ?></td>
                            <td><?= $s['duration_hours'] ?>hr</td>
                            <td class="text-end"><?= formatCurrency($s['price']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr><th colspan="2" class="text-end">Total:</th><th class="text-end text-primary fs-5"><?= formatCurrency($booking['total_amount']) ?></th></tr>
                    </tfoot>
                </table>
                <?php if ($booking['notes']): ?>
                <div class="bg-light p-3 rounded-3">
                    <strong>Customer Notes:</strong> <?= htmlspecialchars($booking['notes']) ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Update Status Form -->
            <div class="dashboard-card">
                <h5 class="fw-bold mb-3"><i class="fas fa-edit text-primary me-2"></i>Update Booking</h5>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Booking Status</label>
                            <select name="status" class="form-select">
                                <?php foreach(['pending','confirmed','in_progress','completed','cancelled'] as $st): ?>
                                <option value="<?= $st ?>" <?= $booking['status']===$st ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',$st)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Payment Status</label>
                            <select name="payment_status" class="form-select">
                                <option value="unpaid" <?= $booking['payment_status']==='unpaid' ? 'selected' : '' ?>>Unpaid</option>
                                <option value="paid" <?= $booking['payment_status']==='paid' ? 'selected' : '' ?>>Paid</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Assign Mechanic</label>
                            <select name="mechanic_id" class="form-select">
                                <option value="">-- Select Mechanic --</option>
                                <?php $mechanics->data_seek(0); while ($m = $mechanics->fetch_assoc()): ?>
                                <option value="<?= $m['id'] ?>" <?= $booking['mechanic_id']==$m['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['full_name']) ?> (<?= $m['status'] ?>)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="update_status" class="btn btn-primary rounded-pill">
                                <i class="fas fa-save me-2"></i>Update Booking
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- User Info -->
            <div class="dashboard-card mb-3">
                <h6 class="fw-bold mb-3"><i class="fas fa-user text-primary me-2"></i>Customer Info</h6>
                <p class="mb-1"><strong><?= htmlspecialchars($booking['user_name']) ?></strong></p>
                <p class="mb-1 text-muted small"><i class="fas fa-phone me-1"></i><?= $booking['user_phone'] ?></p>
                <p class="mb-0 text-muted small"><i class="fas fa-envelope me-1"></i><?= htmlspecialchars($booking['user_email']) ?></p>
            </div>
            <!-- Vehicle Info -->
            <div class="dashboard-card mb-3">
                <h6 class="fw-bold mb-3"><i class="fas fa-car text-primary me-2"></i>Vehicle</h6>
                <p class="mb-1"><strong><?= htmlspecialchars($booking['vehicle_name']) ?></strong></p>
                <p class="mb-1 text-muted small"><?= $booking['brand'] ?> <?= $booking['model'] ?> (<?= $booking['year'] ?>)</p>
                <span class="badge bg-primary"><?= $booking['registration_no'] ?></span>
                <?php if ($booking['color']): ?><span class="badge bg-secondary ms-1"><?= $booking['color'] ?></span><?php endif; ?>
            </div>
            <!-- Schedule -->
            <div class="dashboard-card mb-3">
                <h6 class="fw-bold mb-3"><i class="fas fa-calendar text-primary me-2"></i>Schedule</h6>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted small">Date</span>
                    <span class="fw-semibold small"><?= date('d M Y', strtotime($booking['booking_date'])) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="text-muted small">Time</span>
                    <span class="fw-semibold small"><?= date('h:i A', strtotime($booking['booking_time'])) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted small">Payment Mode</span>
                    <span class="fw-semibold small"><?= ucfirst($booking['payment_method']) ?></span>
                </div>
            </div>
            <?php if ($review): ?>
            <div class="dashboard-card">
                <h6 class="fw-bold mb-3"><i class="fas fa-star text-warning me-2"></i>Customer Review</h6>
                <div class="mb-2">
                    <?php for ($i=1;$i<=5;$i++) echo $i<=$review['rating'] ? '<i class="fas fa-star text-warning"></i>' : '<i class="far fa-star text-muted"></i>'; ?>
                </div>
                <p class="text-muted small mb-0"><?= htmlspecialchars($review['review_text']) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
