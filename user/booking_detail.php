<?php
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL.'/login.php');
$pageTitle='Booking Detail'; $uid=$_SESSION['user_id']; $id=(int)($_GET['id']??0); $isNew=isset($_GET['new']); $isPaid=isset($_GET['paid']);
$booking=$conn->query("SELECT b.*,v.vehicle_name,v.registration_no,v.brand,v.model,v.year,v.vehicle_type,m.full_name as mechanic_name,m.phone as mechanic_phone,m.specialization FROM bookings b JOIN vehicles v ON b.vehicle_id=v.id LEFT JOIN mechanics m ON b.mechanic_id=m.id WHERE b.id=$id AND b.user_id=$uid")->fetch_assoc();
if (!$booking) redirect(SITE_URL.'/user/bookings.php');
$svcs=$conn->query("SELECT bs.price,s.service_name,s.duration_hours FROM booking_services bs JOIN services s ON bs.service_id=s.id WHERE bs.booking_id=$id");
$review=$conn->query("SELECT * FROM reviews WHERE booking_id=$id")->fetch_assoc();
$error=$success='';
if (isset($_POST['cancel'])&&in_array($booking['status'],['pending','confirmed'])){ $conn->query("UPDATE bookings SET status='cancelled' WHERE id=$id"); redirect(SITE_URL."/user/booking_detail.php?id=$id"); }
if (isset($_POST['submit_review'])&&$booking['status']==='completed'&&!$review){
    $rating=(int)$_POST['rating']; $text=sanitize($_POST['review_text']);
    if($rating<1||$rating>5){$error='Please select a rating.';}
    else{$conn->query("INSERT INTO reviews(booking_id,user_id,rating,review_text)VALUES($id,$uid,$rating,'$text')");$success='Review submitted! Thank you.';$review=$conn->query("SELECT * FROM reviews WHERE booking_id=$id")->fetch_assoc();}
}
if (isset($_POST['edit_review'])&&$booking['status']==='completed'&&$review){
    $rating=(int)$_POST['rating']; $text=sanitize($_POST['review_text']);
    if($rating<1||$rating>5){$error='Please select a valid rating.';}
    else{
        $stmt=$conn->prepare("UPDATE reviews SET rating=?, review_text=? WHERE id=? AND user_id=?");
        $stmt->bind_param("isii",$rating,$text,$review['id'],$uid);
        $stmt->execute();
        $success='Review updated successfully!';
        $review=$conn->query("SELECT * FROM reviews WHERE booking_id=$id")->fetch_assoc();
    }
}
$editMode = isset($_GET['edit_review']) && $review;
?>
<?php include '../includes/header.php'; ?>
<div class="inner-page-header sub">
    <div class="container">
        <h3 class="text-white mb-1" style="font-family:'Barlow',sans-serif;"><?=$booking['booking_no']?></h3>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?=SITE_URL?>">Home</a></li><li class="breadcrumb-item"><a href="bookings.php">Bookings</a></li><li class="breadcrumb-item active">Detail</li></ol></nav>
    </div>
</div>
<div class="container-xxl py-5">
    <div class="container">
        <?php if($isNew):?><div class="alert alert-success alert-dismissible fade show"><i class="fa fa-check-circle fa-lg me-2"></i><strong>Booking Confirmed!</strong> Your booking <strong><?=$booking['booking_no']?></strong> was placed successfully.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif;?>
        <?php if($isPaid):?><div class="alert alert-success alert-dismissible fade show"><i class="fa fa-check-circle fa-lg me-2"></i><strong>Payment Successful!</strong> Your online payment has been securely processed.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif;?>
        <?php if($error):?><div class="alert alert-danger"><?=$error?></div><?php endif;?>
        <?php if($success):?><div class="alert alert-success"><?=$success?></div><?php endif;?>
        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Services -->
                <div class="dash-card mb-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div><h5 class="mb-1"><i class="fa fa-tools text-primary me-2"></i>Services Booked</h5><small class="text-muted">Booked on <?=date('d M Y, h:i A',strtotime($booking['created_at']))?></small></div>
                        <div class="text-end"><?=getStatusBadge($booking['status'])?><br><small><?=$booking['payment_status']==='paid'?'<span class="badge bg-success mt-1">Paid</span>':'<span class="badge bg-warning text-dark mt-1">Unpaid</span>'?></small></div>
                    </div>
                    <table class="table table-borderless">
                        <thead class="table-light"><tr><th>Service</th><th>Duration</th><th class="text-end">Price</th></tr></thead>
                        <tbody>
                        <?php while($s=$svcs->fetch_assoc()): ?>
                        <tr><td><?=htmlspecialchars($s['service_name'])?></td><td><?=$s['duration_hours']?> hr</td><td class="text-end fw-bold">₹<?=number_format($s['price'],0)?></td></tr>
                        <?php endwhile; ?>
                        </tbody>
                        <tfoot class="table-light"><tr><th colspan="2" class="text-end">Total Amount:</th><th class="text-end text-primary fs-5">₹<?=number_format($booking['total_amount'],0)?></th></tr></tfoot>
                    </table>
                    <?php if($booking['notes']):?><div class="bg-light p-3 rounded mb-3"><strong><i class="fa fa-sticky-note text-warning me-2"></i>Notes:</strong><p class="mb-0 mt-1 text-muted"><?=htmlspecialchars($booking['notes'])?></p></div><?php endif;?>
                    <div class="d-flex gap-2 flex-wrap">
                        <button onclick="window.print()" class="btn btn-outline-secondary py-1 px-3"><i class="fa fa-print me-1"></i>Print</button>
                        <?php if(in_array($booking['status'],['pending','confirmed'])): ?>
                        <form method="POST" onsubmit="return confirm('Cancel this booking?')">
                            <button type="submit" name="cancel" class="btn btn-outline-danger py-1 px-3"><i class="fa fa-times me-1"></i>Cancel</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Review -->
                <?php if($booking['status']==='completed'): ?>
                <div class="dash-card" id="review">
                    <h6 class="mb-3"><i class="fa fa-star text-warning me-2"></i><?=$review ? ($editMode ? 'Edit Your Review' : 'Your Review') : 'Leave a Review'?></h6>
                    <?php if($review && !$editMode): ?>
                    <div class="bg-light p-3 rounded">
                        <?php for($i=1;$i<=5;$i++) echo '<i class="fa fa-star '.($i<=$review['rating']?'text-warning':'text-muted').'"></i>'; ?>
                        <span class="ms-1 small text-muted">(<?=$review['rating']?>/5)</span>
                        <p class="mb-0 mt-2 text-muted"><?=htmlspecialchars($review['review_text'])?></p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted"><?=timeAgo($review['created_at'])?></small>
                            <a href="?id=<?=$id?>&edit_review=1#review" class="btn btn-sm btn-outline-primary py-0 px-3"><i class="fa fa-edit me-1"></i>Edit</a>
                        </div>
                    </div>
                    <?php elseif($review && $editMode): ?>
                    <form method="POST">
                        <div class="mb-3"><label class="form-label">Your Rating</label>
                            <div class="star-rating d-flex gap-1 mb-2">
                                <?php for($i=1;$i<=5;$i++) echo '<i class="'.($i<=$review['rating']?'fas':'far').' fa-star fs-4" style="cursor:pointer;color:'.($i<=$review['rating']?'#ffc107':'#ddd').'"></i>'; ?>
                            </div>
                            <input type="hidden" name="rating" id="ratingInput" value="<?=$review['rating']?>">
                        </div>
                        <div class="mb-3"><label class="form-label">Review</label><textarea name="review_text" class="form-control" rows="3" placeholder="Share your experience..."><?=htmlspecialchars($review['review_text'])?></textarea></div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="edit_review" class="btn btn-primary py-2 px-4">Update Review<i class="fa fa-check ms-2"></i></button>
                            <a href="?id=<?=$id?>#review" class="btn btn-outline-secondary py-2 px-4">Cancel</a>
                        </div>
                    </form>
                    <?php else: ?>
                    <form method="POST">
                        <div class="mb-3"><label class="form-label">Your Rating</label>
                            <div class="star-rating d-flex gap-1 mb-2">
                                <?php for($i=1;$i<=5;$i++) echo '<i class="far fa-star fs-4" style="cursor:pointer;color:#ddd"></i>'; ?>
                            </div>
                            <input type="hidden" name="rating" id="ratingInput" value="0">
                        </div>
                        <div class="mb-3"><label class="form-label">Review</label><textarea name="review_text" class="form-control" rows="3" placeholder="Share your experience..."></textarea></div>
                        <button type="submit" name="submit_review" class="btn btn-primary py-2 px-4">Submit Review<i class="fa fa-arrow-right ms-2"></i></button>
                    </form>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-4">
                <div class="dash-card mb-3">
                    <h6 class="mb-3"><i class="fa fa-car text-primary me-2"></i>Vehicle</h6>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:46px;height:46px;font-size:1.2rem;"><i class="fa <?=$booking['vehicle_type']==='Bike'?'fa-motorcycle':'fa-car'?>"></i></div>
                        <div><div class="fw-bold"><?=htmlspecialchars($booking['vehicle_name'])?></div><div class="text-muted small"><?=$booking['brand'].' '.$booking['model'].' ('.$booking['year'].')'?></div><span class="badge bg-secondary"><?=$booking['registration_no']?></span></div>
                    </div>
                </div>
                <div class="dash-card mb-3">
                    <h6 class="mb-3"><i class="fa fa-calendar text-primary me-2"></i>Schedule</h6>
                    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted small">Date</span><span class="fw-semibold small"><?=date('d M Y',strtotime($booking['booking_date']))?></span></div>
                    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted small">Time</span><span class="fw-semibold small"><?=date('h:i A',strtotime($booking['booking_time']))?></span></div>
                    <div class="d-flex justify-content-between py-2"><span class="text-muted small">Payment</span><span class="fw-semibold small"><?=ucfirst($booking['payment_method'])?></span></div>
                </div>
                <?php if($booking['mechanic_name']): ?>
                <div class="dash-card">
                    <h6 class="mb-3"><i class="fa fa-user-cog text-primary me-2"></i>Your Mechanic</h6>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:44px;height:44px;"><?=strtoupper(substr($booking['mechanic_name'],0,1))?></div>
                        <div><div class="fw-bold"><?=htmlspecialchars($booking['mechanic_name'])?></div><div class="text-muted small"><?=htmlspecialchars($booking['specialization'])?></div><div class="text-muted small"><i class="fa fa-phone me-1"></i><?=$booking['mechanic_phone']?></div></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $extraJs='<script>
var stars=document.querySelectorAll(".star-rating i"),ri=document.getElementById("ratingInput");
if(stars.length&&ri){
    var initVal=parseInt(ri.value||0);
    stars.forEach(function(s,i){
        s.addEventListener("click",function(){ri.value=i+1;stars.forEach(function(x,j){x.className=j<=i?"fas fa-star fs-4":"far fa-star fs-4";x.style.color=j<=i?"#ffc107":"#ddd";});});
        s.addEventListener("mouseenter",function(){stars.forEach(function(x,j){x.style.color=j<=i?"#ffc107":"#ddd";});});
        s.addEventListener("mouseleave",function(){var v=parseInt(ri.value||0);stars.forEach(function(x,j){x.className=j<v?"fas fa-star fs-4":"far fa-star fs-4";x.style.color=j<v?"#ffc107":"#ddd";});});
    });
}
</script>'; ?>
<?php include '../includes/footer.php'; ?>
