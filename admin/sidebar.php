<?php
// Badge counts
if (!isset($pendingBookings)) $pendingBookings = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE status='pending'")->fetch_assoc()['c'];
if (!isset($newMessages)) $newMessages = $conn->query("SELECT COUNT(*) as c FROM contact_messages WHERE is_read=0")->fetch_assoc()['c'];
$_p = $activePage ?? '';
?>
<div class="admin-sidebar">
    <div class="sidebar-brand"><i class="fas fa-car-side me-2"></i>VehServ</div>
    <nav class="mt-3">
        <a href="dashboard.php" class="nav-link <?= $_p==='dashboard'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
        <a href="bookings.php" class="nav-link <?= $_p==='bookings'||$_p==='booking_detail'?'active':'' ?>"><i class="fas fa-calendar-check"></i>Bookings <?= $pendingBookings>0?'<span class="badge bg-danger ms-auto">'.$pendingBookings.'</span>':'' ?></a>
        <a href="users.php" class="nav-link <?= $_p==='users'?'active':'' ?>"><i class="fas fa-users"></i>Users</a>
        <a href="vehicles.php" class="nav-link <?= $_p==='vehicles'?'active':'' ?>"><i class="fas fa-car"></i>Vehicles</a>
        <a href="services.php" class="nav-link <?= $_p==='services'?'active':'' ?>"><i class="fas fa-tools"></i>Services</a>
        <a href="mechanics.php" class="nav-link <?= $_p==='mechanics'?'active':'' ?>"><i class="fas fa-user-cog"></i>Mechanics</a>
        <a href="reviews.php" class="nav-link <?= $_p==='reviews'?'active':'' ?>"><i class="fas fa-star"></i>Reviews</a>
        <a href="messages.php" class="nav-link <?= $_p==='messages'?'active':'' ?>"><i class="fas fa-envelope"></i>Messages <?= $newMessages>0?'<span class="badge bg-warning text-dark ms-auto">'.$newMessages.'</span>':'' ?></a>
        <hr style="border-color:rgba(255,255,255,0.1);margin:15px 20px">
        <a href="<?= SITE_URL ?>" class="nav-link" target="_blank"><i class="fas fa-external-link-alt"></i>View Website</a>
        <a href="<?= SITE_URL ?>/logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i>Logout</a>
    </nav>
</div>
