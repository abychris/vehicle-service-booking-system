<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_NAME', 'vehicle_service_db');

define('SITE_NAME', 'VehServ - Vehicle Service Booking');
define('SITE_URL', 'http://localhost/vehicle_service');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Connect to Database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper Functions
function sanitize($data) {
    global $conn;
    return strip_tags(trim($conn->real_escape_string($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']);
}

function isMechanic() {
    return isset($_SESSION['mechanic_id']);
}

function generateBookingNo() {
    return 'BK' . strtoupper(substr(md5(uniqid()), 0, 8));
}

function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

function getStatusBadge($status) {
    $badges = [
        'pending'     => 'warning',
        'confirmed'   => 'info',
        'in_progress' => 'primary',
        'completed'   => 'success',
        'cancelled'   => 'danger',
    ];
    $color = $badges[$status] ?? 'secondary';
    return "<span class='badge bg-$color'>" . ucfirst(str_replace('_', ' ', $status)) . "</span>";
}

function timeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    if ($diff->y > 0) return $diff->y . ' year(s) ago';
    if ($diff->m > 0) return $diff->m . ' month(s) ago';
    if ($diff->d > 0) return $diff->d . ' day(s) ago';
    if ($diff->h > 0) return $diff->h . ' hour(s) ago';
    if ($diff->i > 0) return $diff->i . ' minute(s) ago';
    return 'Just now';
}

function sendBookingEmail($booking_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT b.*, u.email, u.full_name FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $b = $stmt->get_result()->fetch_assoc();
    
    if ($b) {
        $to = $b['email'];
        $subject = "Booking Confirmed - " . $b['booking_no'];
        $message = "Hello " . $b['full_name'] . ",\n\nYour vehicle service booking (" . $b['booking_no'] . ") has been confirmed for " . date('d M Y', strtotime($b['booking_date'])) . " at " . date('h:i A', strtotime($b['booking_time'])) . ".\n\nThank you for choosing VehServ!";
        $headers = "From: no-reply@vehicleservice.com";
        @mail($to, $subject, $message, $headers);
    }
}

function sendPaymentEmail($booking_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT b.*, u.email, u.full_name FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $b = $stmt->get_result()->fetch_assoc();
    
    if ($b) {
        $to = $b['email'];
        $subject = "Payment Successful - " . $b['booking_no'];
        $message = "Hello " . $b['full_name'] . ",\n\nWe have successfully received your online payment of Rs." . number_format($b['total_amount'], 2) . " for booking " . $b['booking_no'] . ".\n\nThank you for choosing VehServ!";
        $headers = "From: billing@vehicleservice.com";
        @mail($to, $subject, $message, $headers);
    }
}
?>
