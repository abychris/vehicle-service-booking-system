<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');

$error = $success = '';

// Add / Edit Service
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sid   = (int)($_POST['id'] ?? 0);
    $name  = sanitize($_POST['service_name']);
    $desc  = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $dur   = (int)$_POST['duration_hours'];
    $cat   = sanitize($_POST['category']);
    $stat  = sanitize($_POST['status']);

    if ($sid) {
        $conn->query("UPDATE services SET service_name='$name', description='$desc', price=$price,
            duration_hours=$dur, category='$cat', status='$stat' WHERE id=$sid");
        $success = 'Service updated.';
    } else {
        $conn->query("INSERT INTO services (service_name, description, price, duration_hours, category, status)
            VALUES ('$name','$desc',$price,$dur,'$cat','$stat')");
        $success = 'Service added.';
    }
}

// Delete
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM services WHERE id=" . (int)$_GET['delete']);
    $success = 'Service deleted.';
}

// Toggle status
if (isset($_GET['toggle'])) {
    $tid = (int)$_GET['toggle'];
    $curr = $conn->query("SELECT status FROM services WHERE id=$tid")->fetch_assoc()['status'];
    $newStat = $curr === 'active' ? 'inactive' : 'active';
    $conn->query("UPDATE services SET status='$newStat' WHERE id=$tid");
    redirect(SITE_URL . '/admin/services.php');
}

$editService = null;
if (isset($_GET['edit'])) {
    $editService = $conn->query("SELECT * FROM services WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
}

$services = $conn->query("SELECT * FROM services ORDER BY category, service_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
</head>
<body style="background:#f0f2f5">

<?php $activePage = 'services'; include 'sidebar.php'; ?>

<div class="admin-content">
    <div class="admin-topbar">
        <h5 class="mb-0 fw-bold"><i class="fas fa-tools me-2 text-primary"></i>Manage Services</h5>
    </div>

    <?php if ($success): ?><div class="alert alert-success alert-dismissible fade show"><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger alert-dismissible fade show"><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="dashboard-card">
                <h5 class="fw-bold mb-4"><?= $editService ? '<i class="fas fa-edit me-2 text-warning"></i>Edit Service' : '<i class="fas fa-plus-circle me-2 text-primary"></i>Add Service' ?></h5>
                <form method="POST">
                    <?php if ($editService): ?><input type="hidden" name="id" value="<?= $editService['id'] ?>"><?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Service Name <span class="text-danger">*</span></label>
                        <input type="text" name="service_name" class="form-control" value="<?= htmlspecialchars($editService['service_name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($editService['description'] ?? '') ?></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Price (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control" min="0" step="0.01" value="<?= $editService['price'] ?? '' ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Duration (hrs)</label>
                            <input type="number" name="duration_hours" class="form-control" min="1" value="<?= $editService['duration_hours'] ?? 1 ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <input type="text" name="category" class="form-control" placeholder="e.g. Maintenance, Safety" value="<?= htmlspecialchars($editService['category'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?= ($editService['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= ($editService['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill">
                            <?= $editService ? '<i class="fas fa-save me-2"></i>Update' : '<i class="fas fa-plus me-2"></i>Add Service' ?>
                        </button>
                        <?php if ($editService): ?><a href="services.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="custom-table">
                <table class="table">
                    <thead>
                        <tr><th>#</th><th>Service Name</th><th>Category</th><th>Price</th><th>Duration</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php $i=1; while ($s = $services->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($s['service_name']) ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars(substr($s['description'],0,50)) ?>...</small>
                            </td>
                            <td><span class="badge bg-secondary"><?= $s['category'] ?></span></td>
                            <td class="fw-bold text-success"><?= formatCurrency($s['price']) ?></td>
                            <td><?= $s['duration_hours'] ?>hr</td>
                            <td>
                                <a href="?toggle=<?= $s['id'] ?>">
                                    <?= $s['status']==='active' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?>
                                </a>
                            </td>
                            <td>
                                <a href="?edit=<?= $s['id'] ?>" class="btn btn-sm btn-outline-warning me-1"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
