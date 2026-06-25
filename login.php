<?php
require_once 'includes/config.php';
if (isLoggedIn()) redirect(SITE_URL.'/user/dashboard.php');
if (isAdmin()) redirect(SITE_URL.'/admin/dashboard.php');
$pageTitle = 'Login';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $pass  = $_POST['password'];
    $type  = $_POST['account_type'] ?? 'user';
    if ($type === 'admin') {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result && password_verify($pass, $result['password'])) {
            $_SESSION['admin_id']=$result['id']; $_SESSION['admin_name']=$result['full_name'];
            redirect(SITE_URL.'/admin/dashboard.php');
        } else { $error = 'Invalid admin credentials.'; }
    } elseif ($type === 'mechanic') {
        $stmt = $conn->prepare("SELECT * FROM mechanics WHERE email=? AND status!='inactive'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result && password_verify($pass, $result['password'])) {
            $_SESSION['mechanic_id']=$result['id']; $_SESSION['mechanic_name']=$result['full_name'];
            redirect(SITE_URL.'/mechanic/dashboard.php');
        } else { $error = 'Invalid mechanic credentials.'; }
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND status='active'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result && password_verify($pass, $result['password'])) {
            $_SESSION['user_id']=$result['id']; $_SESSION['user_name']=$result['full_name']; $_SESSION['user_email']=$result['email'];
            redirect(SITE_URL.'/user/dashboard.php');
        } else { $error = 'Invalid email or password.'; }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="inner-page-header sub">
    <div class="container text-center">
        <h1 class="text-white display-5">Login</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
            <li class="breadcrumb-item active">Login</li>
        </ol></nav>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="wow fadeInUp" data-wow-delay="0.1s">
                    <div style="background:#fff;border-radius:4px;padding:40px;box-shadow:0 0 30px rgba(0,0,0,.1);">
                        <h4 class="mb-1" style="font-family:'Barlow',sans-serif;font-weight:700;">Welcome Back!</h4>
                        <p class="text-muted mb-4">Login to manage your vehicle services</p>

                        <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><i class="fa fa-exclamation-circle me-2"></i><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                        <?php endif; ?>

                        <!-- Account type tabs -->
                        <div class="d-flex gap-2 mb-4">
                            <button class="btn btn-secondary flex-fill active" id="tabUser" onclick="setType('user')"><i class="fa fa-user me-2"></i>User</button>
                            <button class="btn btn-outline-secondary flex-fill" id="tabMechanic" onclick="setType('mechanic')"><i class="fa fa-wrench me-2"></i>Mechanic</button>
                            <button class="btn btn-outline-secondary flex-fill" id="tabAdmin" onclick="setType('admin')"><i class="fa fa-user-shield me-2"></i>Admin</button>
                        </div>

                        <form method="POST">
                            <input type="hidden" name="account_type" id="accountType" value="user">
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary border-primary text-white"><i class="fa fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary border-primary text-white"><i class="fa fa-lock"></i></span>
                                    <input type="password" name="password" id="pwField" class="form-control" placeholder="Your password" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePw()"><i class="fa fa-eye" id="eyeIco"></i></button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3"><i class="fa fa-sign-in-alt me-2"></i>Login<i class="fa fa-arrow-right ms-3"></i></button>
                        </form>
                        <hr class="my-4">
                        <p class="text-center mb-1">Don't have an account? <a href="register.php" class="text-primary fw-bold">Register Now</a></p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $extraJs = '<script>
function setType(t){
    document.getElementById("accountType").value=t;
    document.getElementById("tabUser").className="btn btn-"+(t=="user"?"secondary":"outline-secondary")+" flex-fill";
    document.getElementById("tabMechanic").className="btn btn-"+(t=="mechanic"?"secondary":"outline-secondary")+" flex-fill";
    document.getElementById("tabAdmin").className="btn btn-"+(t=="admin"?"secondary":"outline-secondary")+" flex-fill";
}
function togglePw(){
    var f=document.getElementById("pwField"),i=document.getElementById("eyeIco");
    f.type=f.type=="password"?"text":"password";
    i.className=f.type=="password"?"fa fa-eye":"fa fa-eye-slash";
}
</script>'; ?>
<?php include 'includes/footer.php'; ?>
