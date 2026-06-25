<?php
require_once 'includes/config.php';
if (isLoggedIn()) redirect(SITE_URL.'/user/dashboard.php');
$pageTitle = 'Register';
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $pass  = $_POST['password'];
    $cpass = $_POST['confirm_password'];
    $addr  = sanitize($_POST['address'] ?? '');
    if (empty($name)||empty($email)||empty($phone)||empty($pass)) { $error='All required fields must be filled.'; }
    elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)) { $error='Invalid email address.'; }
    elseif (strlen($pass)<6 || !preg_match('/[A-Z]/', $pass) || !preg_match('/[0-9]/', $pass)) { $error='Password must be at least 6 characters, contain at least one uppercase letter, and one number.'; }
    elseif ($pass!==$cpass) { $error='Passwords do not match.'; }
    else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $dup = $stmt->get_result()->fetch_assoc();
        if ($dup) { $error='This email is already registered. <a href="login.php">Login here</a>.'; }
        else {
            $h = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name,email,phone,password,address) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $phone, $h, $addr);
            $stmt->execute();
            $success='Registration successful! <a href="login.php" class="text-primary fw-bold">Click here to login</a>.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="inner-page-header sub">
    <div class="container text-center">
        <h1 class="text-white display-5">Create Account</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
            <li class="breadcrumb-item active">Register</li>
        </ol></nav>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="wow fadeInUp" data-wow-delay="0.1s">
                    <div style="background:#fff;border-radius:4px;padding:40px;box-shadow:0 0 30px rgba(0,0,0,.1);">
                        <h4 class="mb-1" style="font-family:'Barlow',sans-serif;font-weight:700;">Create Your Account</h4>
                        <p class="text-muted mb-4">Join us and start booking vehicle services online</p>

                        <?php if ($error): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fa fa-exclamation-circle me-2"></i><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
                        <?php if ($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="fa fa-check-circle me-2"></i><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

                        <form method="POST" class="needs-validation" novalidate>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="full_name" class="form-control" style="height:50px" placeholder="Enter your full name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" style="height:50px" placeholder="your@email.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" style="height:50px" placeholder="10-digit mobile number" pattern="[0-9]{10}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Password *</label>
                                    <input type="password" name="password" class="form-control" style="height:50px" placeholder="Min. 6 characters" required minlength="6">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirm Password *</label>
                                    <input type="password" name="confirm_password" class="form-control" style="height:50px" placeholder="Repeat your password" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control" rows="2" placeholder="Your address (optional)"></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" required>
                                        <label class="form-check-label" for="terms">I agree to the <a href="#" class="text-primary">Terms &amp; Conditions</a></label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-3">Create Account<i class="fa fa-arrow-right ms-3"></i></button>
                                </div>
                            </div>
                        </form>
                        <hr class="my-4">
                        <p class="text-center mb-0">Already have an account? <a href="login.php" class="text-primary fw-bold">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
