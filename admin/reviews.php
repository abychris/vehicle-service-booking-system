<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$success = $error = '';

// Delete review
if (isset($_POST['delete_review'])) {
    $rid = (int)$_POST['review_id'];
    $conn->query("DELETE FROM reviews WHERE id=$rid");
    $success = 'Review deleted successfully.';
}

// Edit review (admin can edit rating and text)
if (isset($_POST['save_edit'])) {
    $rid = (int)$_POST['review_id'];
    $rating = (int)$_POST['rating'];
    $text = sanitize($_POST['review_text']);
    if ($rating < 1 || $rating > 5) {
        $error = 'Rating must be between 1 and 5.';
    } else {
        $stmt = $conn->prepare("UPDATE reviews SET rating=?, review_text=? WHERE id=?");
        $stmt->bind_param("isi", $rating, $text, $rid);
        $stmt->execute();
        $success = 'Review updated successfully.';
    }
}

// Filter
$filterRating = isset($_GET['rating']) ? (int)$_GET['rating'] : 0;
$where = '';
if ($filterRating >= 1 && $filterRating <= 5) {
    $where = " AND r.rating=$filterRating";
}

$reviews = $conn->query("SELECT r.*, u.full_name, u.email, b.booking_no FROM reviews r JOIN users u ON r.user_id=u.id JOIN bookings b ON r.booking_id=b.id WHERE 1=1 $where ORDER BY r.created_at DESC");
$avgRating = $conn->query("SELECT ROUND(AVG(rating),1) as avg_r, COUNT(*) as total FROM reviews")->fetch_assoc();

// Rating distribution
$ratingDist = [];
$distResult = $conn->query("SELECT rating, COUNT(*) as cnt FROM reviews GROUP BY rating ORDER BY rating DESC");
while ($d = $distResult->fetch_assoc()) $ratingDist[$d['rating']] = $d['cnt'];
$totalReviews = $avgRating['total'] ?: 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
</head>
<body style="background:#f0f2f5">
<?php $activePage = 'reviews'; include 'sidebar.php'; ?>
<div class="admin-content">
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <h5 class="mb-0 fw-bold"><i class="fas fa-star me-2 text-warning"></i>Customer Reviews</h5>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <div class="fw-bold text-warning"><?php for($s=1;$s<=5;$s++) echo $s<=round($avgRating['avg_r']??0) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?></div>
                <small class="text-muted"><?= $avgRating['avg_r'] ?? '0' ?>/5 · <?= $avgRating['total'] ?> reviews</small>
            </div>
        </div>
    </div>
    <div class="p-4">
        <?php if ($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

        <!-- Rating Distribution & Filters -->
        <div class="row g-3 mb-4">
            <div class="col-lg-6">
                <div class="dashboard-card">
                    <h6 class="fw-bold mb-3"><i class="fas fa-chart-bar me-2 text-primary"></i>Rating Distribution</h6>
                    <?php for($star=5; $star>=1; $star--): $cnt = $ratingDist[$star] ?? 0; $pct = round(($cnt / $totalReviews) * 100); ?>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="text-nowrap small fw-semibold" style="width:40px"><?=$star?> <i class="fas fa-star text-warning" style="font-size:.7rem"></i></span>
                        <div class="progress flex-grow-1" style="height:8px">
                            <div class="progress-bar bg-warning" style="width:<?=$pct?>%"></div>
                        </div>
                        <span class="small text-muted" style="width:30px"><?=$cnt?></span>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="dashboard-card">
                    <h6 class="fw-bold mb-3"><i class="fas fa-filter me-2 text-primary"></i>Filter by Rating</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="reviews.php" class="btn btn-sm <?= $filterRating===0?'btn-primary':'btn-outline-secondary' ?>">All</a>
                        <?php for($s=5;$s>=1;$s--): ?>
                        <a href="?rating=<?=$s?>" class="btn btn-sm <?= $filterRating===$s?'btn-primary':'btn-outline-secondary' ?>">
                            <?=$s?> <i class="fas fa-star text-<?= $filterRating===$s?'white':'warning' ?>" style="font-size:.7rem"></i>
                            <span class="badge bg-<?= $filterRating===$s?'white text-primary':'light text-dark' ?> ms-1"><?=$ratingDist[$s]??0?></span>
                        </a>
                        <?php endfor; ?>
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        <div class="row text-center">
                            <div class="col-4">
                                <h4 class="fw-bold text-primary mb-0"><?=$avgRating['total']?></h4>
                                <small class="text-muted">Total</small>
                            </div>
                            <div class="col-4">
                                <h4 class="fw-bold text-warning mb-0"><?=$avgRating['avg_r']??'0'?></h4>
                                <small class="text-muted">Average</small>
                            </div>
                            <div class="col-4">
                                <h4 class="fw-bold text-success mb-0"><?=$ratingDist[5]??0?></h4>
                                <small class="text-muted">5-Star</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews List -->
        <?php if ($reviews->num_rows > 0): ?>
        <div class="row g-3">
            <?php while ($r = $reviews->fetch_assoc()): ?>
            <div class="col-lg-6">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:38px;height:38px;font-size:.85rem;font-weight:600">
                                <?= strtoupper(substr($r['full_name'],0,1)) ?>
                            </div>
                            <div>
                                <strong><?= htmlspecialchars($r['full_name']) ?></strong>
                                <div class="small text-muted"><?= htmlspecialchars($r['email']) ?></div>
                            </div>
                        </div>
                        <span class="badge bg-light text-dark border"><?= $r['booking_no'] ?></span>
                    </div>
                    <div class="mb-2">
                        <?php for($s=1;$s<=5;$s++) echo $s<=$r['rating'] ? '<i class="fas fa-star text-warning"></i>' : '<i class="far fa-star text-muted"></i>'; ?>
                        <span class="ms-1 small text-muted">(<?= $r['rating'] ?>/5)</span>
                    </div>
                    <p class="text-muted small mb-2"><?= htmlspecialchars($r['review_text']) ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="far fa-clock me-1"></i><?= timeAgo($r['created_at']) ?></small>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editModal<?=$r['id']?>" title="Edit"><i class="fas fa-edit" style="font-size:.75rem"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" data-bs-toggle="modal" data-bs-target="#deleteModal<?=$r['id']?>" title="Delete"><i class="fas fa-trash" style="font-size:.75rem"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal<?=$r['id']?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST">
                            <input type="hidden" name="review_id" value="<?=$r['id']?>">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="fas fa-edit me-2 text-primary"></i>Edit Review</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Customer</label>
                                    <p class="mb-0"><?= htmlspecialchars($r['full_name']) ?> · <?= $r['booking_no'] ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Rating</label>
                                    <div class="admin-star-rating d-flex gap-1" data-input="editRating<?=$r['id']?>">
                                        <?php for($s=1;$s<=5;$s++) echo '<i class="'.($s<=$r['rating']?'fas':'far').' fa-star fs-5" style="cursor:pointer;color:'.($s<=$r['rating']?'#ffc107':'#ddd').'" data-val="'.$s.'"></i>'; ?>
                                    </div>
                                    <input type="hidden" name="rating" id="editRating<?=$r['id']?>" value="<?=$r['rating']?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Review Text</label>
                                    <textarea name="review_text" class="form-control" rows="3"><?= htmlspecialchars($r['review_text']) ?></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" name="save_edit" class="btn btn-primary"><i class="fas fa-check me-1"></i>Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Delete Modal -->
            <div class="modal fade" id="deleteModal<?=$r['id']?>" tabindex="-1">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <form method="POST">
                            <input type="hidden" name="review_id" value="<?=$r['id']?>">
                            <div class="modal-header border-0 pb-0">
                                <h6 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Delete Review</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p class="mb-0 small">Are you sure you want to delete the review by <strong><?= htmlspecialchars($r['full_name']) ?></strong>? This cannot be undone.</p>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" name="delete_review" class="btn btn-sm btn-danger"><i class="fas fa-trash me-1"></i>Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="dashboard-card text-center py-5">
            <i class="fas fa-star fa-3x text-muted mb-3 d-block"></i>
            <p class="text-muted mb-0"><?= $filterRating ? 'No '.$filterRating.'-star reviews found.' : 'No reviews yet.' ?></p>
            <?php if($filterRating): ?><a href="reviews.php" class="btn btn-sm btn-outline-primary mt-2">Show All Reviews</a><?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<script>
// Admin star rating in edit modals
document.querySelectorAll('.admin-star-rating').forEach(function(container){
    var inputId = container.dataset.input;
    var input = document.getElementById(inputId);
    var stars = container.querySelectorAll('i');
    stars.forEach(function(star, idx){
        star.addEventListener('click', function(){
            input.value = idx + 1;
            stars.forEach(function(s, j){
                s.className = j <= idx ? 'fas fa-star fs-5' : 'far fa-star fs-5';
                s.style.color = j <= idx ? '#ffc107' : '#ddd';
            });
        });
        star.addEventListener('mouseenter', function(){
            stars.forEach(function(s, j){ s.style.color = j <= idx ? '#ffc107' : '#ddd'; });
        });
        star.addEventListener('mouseleave', function(){
            var v = parseInt(input.value || 0);
            stars.forEach(function(s, j){
                s.className = j < v ? 'fas fa-star fs-5' : 'far fa-star fs-5';
                s.style.color = j < v ? '#ffc107' : '#ddd';
            });
        });
    });
});
</script>
</body>
</html>
