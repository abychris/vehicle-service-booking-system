<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - VehServ' : 'VehServ - Online Vehicle Service Booking' ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700&family=Ubuntu:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= SITE_URL ?>/lib/animate/animate.min.css" rel="stylesheet">
    <link href="<?= SITE_URL ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= SITE_URL ?>/css/style.css" rel="stylesheet">
    <link href="<?= SITE_URL ?>/css/custom.css?v=<?= time() ?>" rel="stylesheet">
</head>
<body>

<div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" style="width:3rem;height:3rem;" role="status"><span class="sr-only">Loading...</span></div>
</div>

<div class="container-fluid bg-light p-0">
    <div class="row gx-0 d-none d-lg-flex">
        <div class="col-lg-7 px-5 text-start">
            <div class="h-100 d-inline-flex align-items-center py-3 me-4">
                <small class="fa fa-map-marker-alt text-primary me-2"></small>
                <small>123 Street, Kalaburagi, Karnataka</small>
            </div>
            <div class="h-100 d-inline-flex align-items-center py-3">
                <small class="far fa-clock text-primary me-2"></small>
                <small>Mon - Sat : 08.00 AM - 08.00 PM</small>
            </div>
        </div>
        <div class="col-lg-5 px-5 text-end">
            <div class="h-100 d-inline-flex align-items-center py-3 me-4">
                <small class="fa fa-phone-alt text-primary me-2"></small>
                <small>+91 98765 43210</small>
            </div>
            <div class="h-100 d-inline-flex align-items-center">
                <a class="btn btn-sm-square bg-white text-primary me-1" href="#"><i class="fab fa-facebook-f"></i></a>
                <a class="btn btn-sm-square bg-white text-primary me-1" href="#"><i class="fab fa-twitter"></i></a>
                <a class="btn btn-sm-square bg-white text-primary me-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                <a class="btn btn-sm-square bg-white text-primary me-0" href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
    <a href="<?= SITE_URL ?>/index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
        <h2 class="m-0 text-primary"><i class="fa fa-car me-3"></i>VehServ</h2>
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="<?= SITE_URL ?>/index.php" class="nav-item nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>">Home</a>
            <a href="<?= SITE_URL ?>/index.php#about" class="nav-item nav-link">About</a>
            <a href="<?= SITE_URL ?>/index.php#services" class="nav-item nav-link">Services</a>
            <a href="<?= SITE_URL ?>/index.php#contact" class="nav-item nav-link">Contact</a>
            <?php if (isLoggedIn()): ?>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-user-circle me-1"></i><?= htmlspecialchars(explode(' ',$_SESSION['user_name'])[0]) ?></a>
                <div class="dropdown-menu fade-up m-0">
                    <a href="<?= SITE_URL ?>/user/dashboard.php" class="dropdown-item"><i class="fa fa-tachometer-alt me-2 text-primary"></i>Dashboard</a>
                    <a href="<?= SITE_URL ?>/user/bookings.php" class="dropdown-item"><i class="fa fa-calendar-check me-2 text-primary"></i>My Bookings</a>
                    <a href="<?= SITE_URL ?>/user/vehicles.php" class="dropdown-item"><i class="fa fa-car me-2 text-primary"></i>My Vehicles</a>
                    <a href="<?= SITE_URL ?>/user/profile.php" class="dropdown-item"><i class="fa fa-user-edit me-2 text-primary"></i>Profile</a>
                    <div class="dropdown-divider"></div>
                    <a href="<?= SITE_URL ?>/logout.php" class="dropdown-item text-danger"><i class="fa fa-sign-out-alt me-2"></i>Logout</a>
                </div>
            </div>
            <?php elseif (isMechanic()): ?>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-wrench me-1"></i><?= htmlspecialchars(explode(' ',$_SESSION['mechanic_name'])[0]) ?></a>
                <div class="dropdown-menu fade-up m-0">
                    <a href="<?= SITE_URL ?>/mechanic/dashboard.php" class="dropdown-item"><i class="fa fa-clipboard-list me-2 text-primary"></i>My Jobs</a>
                    <div class="dropdown-divider"></div>
                    <a href="<?= SITE_URL ?>/logout.php" class="dropdown-item text-danger"><i class="fa fa-sign-out-alt me-2"></i>Logout</a>
                </div>
            </div>
            <?php else: ?>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-user-circle me-1"></i>Account</a>
                <div class="dropdown-menu fade-up m-0">
                    <a href="<?= SITE_URL ?>/login.php" class="dropdown-item"><i class="fa fa-sign-in-alt me-2 text-primary"></i>Login</a>
                    <a href="<?= SITE_URL ?>/register.php" class="dropdown-item"><i class="fa fa-user-plus me-2 text-primary"></i>Register</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <a href="<?= isLoggedIn() ? SITE_URL.'/user/book_service.php' : SITE_URL.'/login.php' ?>" class="btn btn-primary py-3 py-lg-4 px-5 d-block mx-3 mx-lg-0 mb-3 mb-lg-0">
            Book Now<i class="fa fa-calendar-alt ms-3"></i>
        </a>
    </div>
</nav>
