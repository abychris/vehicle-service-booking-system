<?php
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL.'/login.php');
$pageTitle='My Bookings';
$uid=$_SESSION['user_id'];
$filter=sanitize($_GET['status']??'all');
$where=$filter!=='all'?"AND b.status='$filter'":'';
$bookings=$conn->query("SELECT b.*,v.vehicle_name,v.registration_no,v.vehicle_type,m.full_name as mechanic_name,r.id as review_id FROM bookings b JOIN vehicles v ON b.vehicle_id=v.id LEFT JOIN mechanics m ON b.mechanic_id=m.id LEFT JOIN reviews r ON r.booking_id=b.id WHERE b.user_id=$uid $where ORDER BY b.created_at DESC");
?>
<?php include '../includes/header.php'; ?>
<div class="inner-page-header sub">
    <div class="container">
        <h3 class="text-white mb-1" style="font-family:'Barlow',sans-serif;"><i class="fa fa-calendar-check me-2"></i>My Bookings</h3>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li><li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li><li class="breadcrumb-item active">My Bookings</li></ol></nav>
    </div>
</div>
<div class="container-xxl py-5">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <div class="d-flex flex-wrap gap-2">
                <?php foreach(['all'=>'All','pending'=>'Pending','confirmed'=>'Confirmed','in_progress'=>'In Progress','completed'=>'Completed','cancelled'=>'Cancelled'] as $k=>$v): ?>
                <a href="?status=<?= $k ?>" class="btn py-1 px-3 <?= $filter===$k?'btn-primary':'btn-outline-secondary' ?>" style="border-radius:2px;font-size:.82rem;"><?= $v ?></a>
                <?php endforeach; ?>
            </div>
            <a href="book_service.php" class="btn btn-primary py-2 px-4"><i class="fa fa-plus me-1"></i>New Booking</a>
        </div>

        <?php if($bookings->num_rows>0): ?>
        <div class="custom-table">
            <table class="table">
                <thead><tr><th>Booking No.</th><th>Vehicle</th><th>Date & Time</th><th>Mechanic</th><th>Amount</th><th>Status</th><th>Payment</th><th></th></tr></thead>
                <tbody>
                <?php while($b=$bookings->fetch_assoc()): ?>
                <tr>
                    <td><strong class="text-primary"><?= $b['booking_no'] ?></strong></td>
                    <td><?= htmlspecialchars($b['vehicle_name']) ?><br><small class="text-muted"><?= $b['registration_no'] ?></small></td>
                    <td><?= date('d M Y',strtotime($b['booking_date'])) ?><br><small class="text-muted"><?= date('h:i A',strtotime($b['booking_time'])) ?></small></td>
                    <td><?= $b['mechanic_name']?htmlspecialchars($b['mechanic_name']):'<span class="text-muted">Auto</span>' ?></td>
                    <td class="fw-bold">₹<?= number_format($b['total_amount'],0) ?></td>
                    <td><?= getStatusBadge($b['status']) ?></td>
                    <td><?= $b['payment_status']==='paid'?'<span class="badge bg-success">Paid</span>':'<span class="badge bg-warning text-dark">Unpaid</span>' ?></td>
                    <td>
                        <a href="booking_detail.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary py-1 px-2"><i class="fa fa-eye"></i></a>
                        <?php if($b['status']==='completed' && !$b['review_id']): ?>
                        <a href="booking_detail.php?id=<?= $b['id'] ?>#review" class="btn btn-sm btn-outline-warning py-1 px-2 ms-1" title="Leave Review"><i class="fa fa-star"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="dash-card text-center py-5">
            <i class="fa fa-calendar-times fa-3x text-muted mb-3 d-block"></i>
            <p class="text-muted mb-3">No bookings found.</p>
            <a href="book_service.php" class="btn btn-primary py-2 px-4">Book a Service<i class="fa fa-arrow-right ms-2"></i></a>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
