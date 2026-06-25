<?php
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL.'/login.php');
$pageTitle = 'My Profile';
$uid = $_SESSION['user_id'];
$error = $success = '';

$user = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $addr  = sanitize($_POST['address'] ?? '');

    if (empty($name) || empty($phone)) {
        $error = 'Name and phone are required.';
    } else {
        $conn->query("UPDATE users SET full_name='$name', phone='$phone', address='$addr' WHERE id=$uid");
        $_SESSION['user_name'] = $name;
        $success = 'Profile updated successfully!';
        $user = $conn->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
    }

    // Password change
    if (!empty($_POST['new_password'])) {
        $curr = $_POST['current_password'];
        $newp = $_POST['new_password'];
        $conf = $_POST['confirm_password'];
        if (!password_verify($curr, $user['password'])) {
            $error = 'Current password is incorrect.';
        } elseif ($newp !== $conf) {
            $error = 'New passwords do not match.';
        } elseif (strlen($newp) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            $hash = password_hash($newp, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password='$hash' WHERE id=$uid");
            $success = 'Password changed successfully!';
        }
    }
}

$totalBookings = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE user_id=$uid")->fetch_assoc()['c'];
$totalVehicles = $conn->query("SELECT COUNT(*) as c FROM vehicles WHERE user_id=$uid")->fetch_assoc()['c'];
$memberSince = date('d M Y', strtotime($user['created_at']));
?>
<?php include '../includes/header.php'; ?>

<div class="inner-page-header sub">
    <div class="container">
        <h3 class="text-white mb-1" style="font-family:'Barlow',sans-serif;"><i class="fa fa-user-edit me-2"></i>My Profile</h3>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li><li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li><li class="breadcrumb-item active">Profile</li></ol></nav>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <?php if($error):?><div class="alert alert-danger alert-dismissible fade show"><i class="fa fa-exclamation-circle me-2"></i><?=$error?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif;?>
        <?php if($success):?><div class="alert alert-success alert-dismissible fade show"><i class="fa fa-check-circle me-2"></i><?=$success?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif;?>

        <div class="row g-4">
            <!-- Profile Info -->
            <div class="col-lg-4">
                <div class="dash-card text-center">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold" style="width:80px;height:80px;font-size:2rem;">
                        <?= strtoupper(substr($user['full_name'],0,1)) ?>
                    </div>
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($user['full_name']) ?></h5>
                    <p class="text-muted small mb-3"><?= htmlspecialchars($user['email']) ?></p>
                    <div class="row g-2 text-center border-top pt-3">
                        <div class="col-4">
                            <div class="fw-bold text-primary"><?= $totalBookings ?></div>
                            <div class="text-muted" style="font-size:.75rem">Bookings</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-primary"><?= $totalVehicles ?></div>
                            <div class="text-muted" style="font-size:.75rem">Vehicles</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-success"><?= $user['status'] === 'active' ? 'Active' : 'Inactive' ?></div>
                            <div class="text-muted" style="font-size:.75rem">Status</div>
                        </div>
                    </div>
                    <p class="text-muted small mt-3 mb-0"><i class="fa fa-calendar me-1"></i>Member since <?= $memberSince ?></p>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="col-lg-8">
                <div class="dash-card mb-4">
                    <h5 class="mb-4"><i class="fa fa-user text-primary me-2"></i>Edit Profile</h5>
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                                <small class="text-muted">Email cannot be changed.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary py-2 px-4">Update Profile<i class="fa fa-arrow-right ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="dash-card">
                    <h5 class="mb-4"><i class="fa fa-lock text-primary me-2"></i>Change Password</h5>
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-control" minlength="6" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-outline-primary py-2 px-4">Change Password<i class="fa fa-key ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
