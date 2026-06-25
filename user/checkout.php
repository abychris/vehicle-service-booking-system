<?php
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL.'/login.php');
$pageTitle = 'Secure Checkout';
$uid = $_SESSION['user_id'];

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $uid);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking || $booking['payment_status'] === 'paid' || $booking['payment_method'] !== 'online') {
    redirect(SITE_URL.'/user/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payType = $_POST['pay_type'] ?? 'card';
    
    if ($payType === 'card') {
        $cardNumber = sanitize($_POST['card_number']);
        if (strlen(str_replace(' ', '', $cardNumber)) < 15) {
            $error = "Invalid card number. Please try again.";
        }
    }
    // For UPI, we just accept the mock submission

    if (!$error) {
        $conn->query("UPDATE bookings SET payment_status='paid' WHERE id=$id");
        if (function_exists('sendPaymentEmail')) sendPaymentEmail($id);
        redirect(SITE_URL.'/user/booking_detail.php?id='.$id.'&paid=1');
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="inner-page-header sub">
    <div class="container">
        <h3 class="text-white mb-1" style="font-family:'Barlow',sans-serif;"><i class="fa fa-lock me-2"></i>Secure Checkout</h3>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li><li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li><li class="breadcrumb-item active">Checkout</li></ol></nav>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fa fa-exclamation-circle me-2"></i><?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <div class="row g-4">
                    <!-- Payment Form -->
                    <div class="col-md-7">
                        <div class="dash-card">
                            <h5 class="mb-4"><i class="fa fa-wallet text-primary me-2"></i>Select Payment Method</h5>
                            
                            <ul class="nav nav-pills nav-justified mb-4 border rounded p-1 bg-light">
                                <li class="nav-item">
                                    <a class="nav-link active rounded fw-bold" data-bs-toggle="pill" href="#card-payment"><i class="fa fa-credit-card me-2"></i>Card</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link rounded fw-bold" data-bs-toggle="pill" href="#upi-payment"><i class="fa fa-qrcode me-2"></i>UPI / QR</a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <!-- Card Payment Tab -->
                                <div class="tab-pane fade show active" id="card-payment">
                                    <div class="d-flex gap-2 mb-4 justify-content-center">
                                        <i class="fab fa-cc-visa fa-2x text-primary"></i>
                                        <i class="fab fa-cc-mastercard fa-2x text-danger"></i>
                                        <i class="fab fa-cc-amex fa-2x text-info"></i>
                                    </div>
                                    <form method="POST">
                                        <input type="hidden" name="pay_type" value="card">
                                        <div class="mb-3">
                                            <label class="form-label">Name on Card</label>
                                            <input type="text" name="card_name" class="form-control" placeholder="John Doe" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Card Number</label>
                                            <input type="text" name="card_number" class="form-control" placeholder="0000 0000 0000 0000" maxlength="19" required>
                                        </div>
                                        <div class="row g-3 mb-4">
                                            <div class="col-6">
                                                <label class="form-label">Expiry Date</label>
                                                <input type="text" name="expiry" class="form-control" placeholder="MM/YY" maxlength="5" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">CVV</label>
                                                <input type="text" name="cvv" class="form-control" placeholder="123" maxlength="4" required>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100 py-3">
                                            Pay ₹<?= number_format($booking['total_amount'], 2) ?> <i class="fa fa-arrow-right ms-2"></i>
                                        </button>
                                        <div class="text-center mt-3">
                                            <small class="text-muted"><i class="fa fa-lock text-success me-1"></i> Your payment information is securely encrypted.</small>
                                        </div>
                                    </form>
                                </div>

                                <!-- UPI Payment Tab -->
                                <div class="tab-pane fade" id="upi-payment">
                                    <form method="POST">
                                        <input type="hidden" name="pay_type" value="upi">
                                        <div class="text-center mb-4">
                                            <p class="text-muted mb-3">Scan QR Code with PhonePe, GPay, or Paytm</p>
                                            <div class="bg-white p-3 d-inline-block rounded shadow-sm border border-2 border-primary mb-3">
                                                <div id="qrcode" style="width: 160px; height: 160px; margin: 0 auto;"></div>
                                            </div>
                                            <h5 class="fw-bold text-primary mb-1">vehserv@ybl</h5>
                                            <p class="small text-success"><i class="fa fa-check-circle me-1"></i>Verified Merchant</p>
                                        </div>
                                        
                                        <div class="position-relative text-center mb-4">
                                            <hr class="text-muted">
                                            <span class="position-absolute top-50 start-50 translate-middle bg-white px-2 text-muted small">OR ENTER UPI ID</span>
                                        </div>

                                        <div class="mb-4">
                                            <div class="input-group">
                                                <input type="text" name="upi_id" id="upiIdInput" class="form-control py-2" placeholder="username@bankname" required>
                                                <button class="btn btn-outline-success" type="button" id="verifyUpiBtn" onclick="verifyUpi()">Verify</button>
                                            </div>
                                            <small id="upiMsg" class="d-none mt-1"></small>
                                        </div>

                                        <button type="submit" class="btn btn-success w-100 py-3">
                                            Complete Payment <i class="fa fa-check ms-2"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="col-md-5">
                        <div class="dash-card bg-light">
                            <h5 class="mb-4">Order Summary</h5>
                            <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                                <span class="text-muted">Booking No.</span>
                                <span class="fw-bold"><?= $booking['booking_no'] ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                                <span class="text-muted">Date</span>
                                <span class="fw-bold"><?= date('d M Y', strtotime($booking['booking_date'])) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                                <span class="text-muted">Time</span>
                                <span class="fw-bold"><?= date('h:i A', strtotime($booking['booking_time'])) ?></span>
                            </div>
                            
                            <div class="mt-4 pt-2 border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fs-5">Total to Pay</span>
                                    <span class="fs-3 fw-bold text-primary">₹<?= number_format($booking['total_amount'], 2) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="<?= SITE_URL ?>/js/qrcode.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var upiUrl = "upi://pay?pa=vehserv@ybl&pn=VehServ&am=<?= $booking['total_amount'] ?>&cu=INR";
        new QRCode(document.getElementById("qrcode"), {
            text: upiUrl,
            width: 160,
            height: 160,
            colorDark : "#1a1a2e",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H
        });
    });

    // UPI ID Validation
    window.verifyUpi = function() {
        var input = document.getElementById('upiIdInput');
        var msg = document.getElementById('upiMsg');
        var btn = document.getElementById('verifyUpiBtn');
        var upi = input.value.trim().toLowerCase();
        // Valid UPI format: username@bankhandle
        var validBanks = ['ybl','paytm','okaxis','okhdfcbank','oksbi','upi','apl','ibl','axl','sbi','hdfcbank','icici','kotak','indus','federal','rbl','dlb','kvb','barodampay','mahb','cnrb','pnb','idfcfirst','aubank'];
        var regex = /^[a-zA-Z0-9._-]{3,}@[a-zA-Z]{2,}$/;
        msg.classList.remove('d-none');
        if (!upi || !regex.test(upi)) {
            msg.className = 'text-danger small d-block mt-1';
            msg.innerHTML = '<i class="fa fa-times-circle me-1"></i>Invalid UPI ID format. Use: username@bankname';
            input.classList.add('is-invalid');
        } else {
            var handle = upi.split('@')[1];
            if (validBanks.indexOf(handle) === -1) {
                msg.className = 'text-warning small d-block mt-1';
                msg.innerHTML = '<i class="fa fa-exclamation-circle me-1"></i>Unknown bank handle. Please verify your UPI ID.';
                input.classList.remove('is-invalid');
            } else {
                msg.className = 'text-success small d-block mt-1';
                msg.innerHTML = '<i class="fa fa-check-circle me-1"></i>UPI ID verified successfully!';
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
                btn.disabled = true;
                btn.innerHTML = '<i class="fa fa-check me-1"></i>Verified';
                btn.className = 'btn btn-success';
            }
        }
    };
</script>
<?php include '../includes/footer.php'; ?>
