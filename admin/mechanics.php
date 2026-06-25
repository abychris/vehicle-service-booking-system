<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');

$error = $success = '';

// Add / Edit Mechanic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mid   = (int)($_POST['id'] ?? 0);
    $name  = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $spec  = sanitize($_POST['specialization']);
    $exp   = (int)$_POST['experience_years'];
    $stat  = sanitize($_POST['status']);
    $pass  = $_POST['password'] ?? '';

    // Check duplicate email
    $dupQ = $conn->prepare("SELECT id FROM mechanics WHERE email=? AND id!=?");
    $dupQ->bind_param("si", $email, $mid);
    $dupQ->execute();
    if ($dupQ->get_result()->num_rows > 0) {
        $error = 'A mechanic with this email already exists.';
    } else {
        if ($mid) {
            // Update
            if (!empty($pass)) {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE mechanics SET full_name=?, email=?, phone=?, specialization=?, experience_years=?, status=?, password=? WHERE id=?");
                $stmt->bind_param("ssssissi", $name, $email, $phone, $spec, $exp, $stat, $hash, $mid);
            } else {
                $stmt = $conn->prepare("UPDATE mechanics SET full_name=?, email=?, phone=?, specialization=?, experience_years=?, status=? WHERE id=?");
                $stmt->bind_param("ssssisi", $name, $email, $phone, $spec, $exp, $stat, $mid);
            }
            $stmt->execute();
            $success = 'Mechanic updated successfully.';
        } else {
            // Add
            if (empty($pass)) { $error = 'Password is required for new mechanics.'; }
            else {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO mechanics (full_name, email, phone, specialization, experience_years, status, password) VALUES (?,?,?,?,?,?,?)");
                $stmt->bind_param("ssssiss", $name, $email, $phone, $spec, $exp, $stat, $hash);
                $stmt->execute();
                $success = 'Mechanic added successfully.';
            }
        }
    }
}

// Delete
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $busy = $conn->query("SELECT id FROM bookings WHERE mechanic_id=$did AND status IN('confirmed','in_progress')")->fetch_assoc();
    if ($busy) { $error = 'Cannot delete mechanic with active bookings.'; }
    else { $conn->query("DELETE FROM mechanics WHERE id=$did"); $success = 'Mechanic deleted.'; }
}

// Toggle status
if (isset($_GET['toggle'])) {
    $tid = (int)$_GET['toggle'];
    $curr = $conn->query("SELECT status FROM mechanics WHERE id=$tid")->fetch_assoc()['status'];
    $cycle = ['available' => 'busy', 'busy' => 'inactive', 'inactive' => 'available'];
    $newStat = $cycle[$curr] ?? 'available';
    $conn->query("UPDATE mechanics SET status='$newStat' WHERE id=$tid");
    redirect(SITE_URL . '/admin/mechanics.php');
}

$editMech = null;
if (isset($_GET['edit'])) {
    $editMech = $conn->query("SELECT * FROM mechanics WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
}

$mechanics = $conn->query("SELECT m.*, (SELECT COUNT(*) FROM bookings WHERE mechanic_id=m.id) as job_count FROM mechanics m ORDER BY m.full_name");
$statusColors = ['available' => 'success', 'busy' => 'warning', 'inactive' => 'secondary'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mechanics | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
</head>
<body style="background:#f0f2f5">

<?php $activePage = 'mechanics'; include 'sidebar.php'; ?>

<div class="admin-content">
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <h5 class="mb-0 fw-bold"><i class="fas fa-user-cog me-2 text-primary"></i>Manage Mechanics</h5>
        </div>
        <span class="text-muted fw-semibold"><?= $mechanics->num_rows ?> total</span>
    </div>

    <?php if ($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

    <div class="row g-4">
        <!-- Add/Edit Form -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <h5 class="fw-bold mb-4"><?= $editMech ? '<i class="fas fa-edit me-2 text-warning"></i>Edit Mechanic' : '<i class="fas fa-plus-circle me-2 text-primary"></i>Add Mechanic' ?></h5>
                <form method="POST">
                    <?php if ($editMech): ?><input type="hidden" name="id" value="<?= $editMech['id'] ?>"><?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($editMech['full_name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($editMech['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($editMech['phone'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Specialization</label>
                        <input type="text" name="specialization" class="form-control" placeholder="e.g. Engine & Transmission" value="<?= htmlspecialchars($editMech['specialization'] ?? '') ?>">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Experience (yrs)</label>
                            <input type="number" name="experience_years" class="form-control" min="0" value="<?= $editMech['experience_years'] ?? 0 ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <?php foreach (['available','busy','inactive'] as $st): ?>
                                <option value="<?= $st ?>" <?= ($editMech['status'] ?? '') === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password <?= $editMech ? '(leave blank to keep)' : '<span class="text-danger">*</span>' ?></label>
                        <input type="password" name="password" class="form-control" <?= $editMech ? '' : 'required' ?>>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill">
                            <?= $editMech ? '<i class="fas fa-save me-2"></i>Update' : '<i class="fas fa-plus me-2"></i>Add Mechanic' ?>
                        </button>
                        <?php if ($editMech): ?><a href="mechanics.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Mechanics Table -->
        <div class="col-lg-8">
            <div class="custom-table">
                <table class="table">
                    <thead>
                        <tr><th>#</th><th>Mechanic</th><th>Contact</th><th>Specialization</th><th>Exp.</th><th>Jobs</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php $i=1; while ($m = $mechanics->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><strong><?= htmlspecialchars($m['full_name']) ?></strong></td>
                            <td>
                                <small><?= htmlspecialchars($m['email']) ?></small><br>
                                <small class="text-muted"><?= $m['phone'] ?></small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?= $m['specialization'] ?: 'General' ?></span></td>
                            <td><?= $m['experience_years'] ?> yr</td>
                            <td class="fw-bold"><?= $m['job_count'] ?></td>
                            <td>
                                <a href="?toggle=<?= $m['id'] ?>">
                                    <span class="badge bg-<?= $statusColors[$m['status']] ?? 'secondary' ?>"><?= ucfirst($m['status']) ?></span>
                                </a>
                            </td>
                            <td>
                                <a href="?edit=<?= $m['id'] ?>" class="btn btn-sm btn-outline-warning me-1"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></a>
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
