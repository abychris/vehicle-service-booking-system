<?php
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL.'/login.php');
$pageTitle='My Vehicles'; $uid=$_SESSION['user_id']; $error=$success='';
if (isset($_GET['msg'])&&$_GET['msg']==='add_first') $error='Please add a vehicle before booking.';
if (isset($_POST['action'])&&$_POST['action']==='add') {
    $name=sanitize($_POST['vehicle_name']); $type=sanitize($_POST['vehicle_type']); $brand=sanitize($_POST['brand']);
    $model=sanitize($_POST['model']); $year=(int)$_POST['year']; $reg=sanitize($_POST['registration_no']); $color=sanitize($_POST['color']??'');
    $dup=$conn->query("SELECT id FROM vehicles WHERE registration_no='$reg'")->fetch_assoc();
    if($dup){$error='Registration number already exists.';}
    else{$conn->query("INSERT INTO vehicles(user_id,vehicle_name,vehicle_type,brand,model,year,registration_no,color)VALUES($uid,'$name','$type','$brand','$model',$year,'$reg','$color')");$success='Vehicle added successfully!';}
}
if (isset($_GET['delete'])){
    $did=(int)$_GET['delete'];
    $chk=$conn->query("SELECT id FROM bookings WHERE vehicle_id=$did AND status NOT IN('completed','cancelled')")->fetch_assoc();
    if($chk){$error='Cannot delete vehicle with active bookings.';}
    else{$conn->query("DELETE FROM vehicles WHERE id=$did AND user_id=$uid");$success='Vehicle deleted.';}
}
$vehicles=$conn->query("SELECT * FROM vehicles WHERE user_id=$uid ORDER BY created_at DESC");
?>
<?php include '../includes/header.php'; ?>
<div class="inner-page-header sub">
    <div class="container">
        <h3 class="text-white mb-1" style="font-family:'Barlow',sans-serif;"><i class="fa fa-car me-2"></i>My Vehicles</h3>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li><li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li><li class="breadcrumb-item active">My Vehicles</li></ol></nav>
    </div>
</div>
<div class="container-xxl py-5">
    <div class="container">
        <?php if($error):?><div class="alert alert-danger alert-dismissible fade show"><i class="fa fa-exclamation-circle me-2"></i><?=$error?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif;?>
        <?php if($success):?><div class="alert alert-success alert-dismissible fade show"><i class="fa fa-check-circle me-2"></i><?=$success?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif;?>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="dash-card">
                    <h5 class="mb-4"><i class="fa fa-plus-circle text-primary me-2"></i>Add New Vehicle</h5>
                    <form method="POST">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3"><label class="form-label">Vehicle Name *</label><input type="text" name="vehicle_name" class="form-control" placeholder="e.g. My Honda City" required></div>
                        <div class="mb-3"><label class="form-label">Vehicle Type *</label><select name="vehicle_type" class="form-select" required><option value="">Select Type</option><option>Car</option><option>Bike</option><option>Truck</option><option>Bus</option><option>Other</option></select></div>
                        <div class="row g-2 mb-3">
                            <div class="col-6"><label class="form-label">Brand *</label><input type="text" name="brand" class="form-control" placeholder="Honda" required></div>
                            <div class="col-6"><label class="form-label">Model *</label><input type="text" name="model" class="form-control" placeholder="City" required></div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6"><label class="form-label">Year *</label><input type="number" name="year" class="form-control" min="1990" max="<?=date('Y')?>" placeholder="<?=date('Y')?>" required></div>
                            <div class="col-6"><label class="form-label">Color</label><input type="text" name="color" class="form-control" placeholder="White"></div>
                        </div>
                        <div class="mb-3"><label class="form-label">Registration No. *</label><input type="text" name="registration_no" class="form-control" placeholder="KA32AB1234" style="text-transform:uppercase" required></div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Add Vehicle<i class="fa fa-arrow-right ms-2"></i></button>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <?php if($vehicles->num_rows>0): ?>
                <div class="row g-3">
                    <?php while($v=$vehicles->fetch_assoc()):
                        $bc=$conn->query("SELECT COUNT(*) as c FROM bookings WHERE vehicle_id={$v['id']}")->fetch_assoc()['c'];
                    ?>
                    <div class="col-md-6">
                        <div class="dash-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;font-size:1.3rem;">
                                    <i class="fa <?= $v['vehicle_type']==='Bike'?'fa-motorcycle':($v['vehicle_type']==='Truck'?'fa-truck':'fa-car') ?>"></i>
                                </div>
                                <a href="?delete=<?=$v['id']?>" class="btn btn-sm btn-outline-danger py-1 px-2 btn-delete"><i class="fa fa-trash"></i></a>
                            </div>
                            <h6 class="fw-bold mb-1"><?=htmlspecialchars($v['vehicle_name'])?></h6>
                            <p class="text-muted small mb-1"><?=$v['brand'].' '.$v['model'].' ('.$v['year'].')'?></p>
                            <span class="badge bg-secondary mb-2"><?=$v['registration_no']?></span>
                            <div class="row g-2 text-center border-top pt-2 mt-1">
                                <div class="col-4"><div class="fw-bold small"><?=$v['vehicle_type']?></div><div class="text-muted" style="font-size:.72rem">Type</div></div>
                                <div class="col-4"><div class="fw-bold small"><?=$v['color']?:'N/A'?></div><div class="text-muted" style="font-size:.72rem">Color</div></div>
                                <div class="col-4"><div class="fw-bold small"><?=$bc?></div><div class="text-muted" style="font-size:.72rem">Services</div></div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="dash-card text-center py-5">
                    <i class="fa fa-car fa-3x text-muted mb-3 d-block"></i>
                    <p class="text-muted">No vehicles added yet. Add your first vehicle!</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
