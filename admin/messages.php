<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$success = $error = '';

// Mark read
if (isset($_GET['read'])) {
    $conn->query("UPDATE contact_messages SET is_read=1 WHERE id=" . (int)$_GET['read']);
    redirect('messages.php');
}
// Mark unread
if (isset($_GET['unread'])) {
    $conn->query("UPDATE contact_messages SET is_read=0 WHERE id=" . (int)$_GET['unread']);
    redirect('messages.php');
}
// Delete message (POST for safety)
if (isset($_POST['delete_message'])) {
    $conn->query("DELETE FROM contact_messages WHERE id=" . (int)$_POST['msg_id']);
    $success = 'Message deleted.';
}
// Send reply
if (isset($_POST['send_reply'])) {
    $mid = (int)$_POST['msg_id'];
    $reply = sanitize($_POST['admin_reply']);
    if (empty($reply)) {
        $error = 'Reply cannot be empty.';
    } else {
        $stmt = $conn->prepare("UPDATE contact_messages SET admin_reply=?, replied_at=NOW(), is_read=1 WHERE id=?");
        $stmt->bind_param("si", $reply, $mid);
        $stmt->execute();
        // Attempt to email the reply (silent fail is fine for offline demo)
        $msg = $conn->query("SELECT * FROM contact_messages WHERE id=$mid")->fetch_assoc();
        if ($msg) {
            $to = $msg['email'];
            $subject = "Re: " . $msg['subject'] . " — VehServ Support";
            $body = "Hello " . $msg['name'] . ",\n\nThank you for contacting us. Here is our reply:\n\n" . $reply . "\n\n---\nOriginal message:\n" . $msg['message'] . "\n\nBest regards,\nVehServ Team";
            $headers = "From: support@vehserv.com\r\nReply-To: support@vehserv.com";
            @mail($to, $subject, $body, $headers);
        }
        $success = 'Reply sent successfully!';
    }
}

// Filter
$filter = $_GET['filter'] ?? 'all';
$where = '';
if ($filter === 'unread') $where = ' AND is_read=0';
elseif ($filter === 'read') $where = ' AND is_read=1 AND admin_reply IS NULL';
elseif ($filter === 'replied') $where = ' AND admin_reply IS NOT NULL';

$unreadCount = $conn->query("SELECT COUNT(*) as c FROM contact_messages WHERE is_read=0")->fetch_assoc()['c'];
$repliedCount = $conn->query("SELECT COUNT(*) as c FROM contact_messages WHERE admin_reply IS NOT NULL")->fetch_assoc()['c'];
$totalCount = $conn->query("SELECT COUNT(*) as c FROM contact_messages")->fetch_assoc()['c'];
$messages = $conn->query("SELECT * FROM contact_messages WHERE 1=1 $where ORDER BY is_read ASC, created_at DESC");

// View single message
$viewMsg = null;
if (isset($_GET['view'])) {
    $viewMsg = $conn->query("SELECT * FROM contact_messages WHERE id=" . (int)$_GET['view'])->fetch_assoc();
    if ($viewMsg && !$viewMsg['is_read']) {
        $conn->query("UPDATE contact_messages SET is_read=1 WHERE id=" . $viewMsg['id']);
        $viewMsg['is_read'] = 1;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
    <style>
        .msg-card { transition: all .2s; cursor: pointer; }
        .msg-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.1); transform: translateY(-1px); }
        .msg-unread { background: #f8f9ff; border-left: 3px solid var(--bs-primary); }
        .msg-replied { border-left: 3px solid #198754; }
        .reply-bubble { background: #e8f5e9; border-radius: 12px; padding: 15px 18px; position: relative; }
        .reply-bubble::before { content: ''; position: absolute; top: -8px; left: 20px; border-left: 8px solid transparent; border-right: 8px solid transparent; border-bottom: 8px solid #e8f5e9; }
        .original-bubble { background: #f0f2f5; border-radius: 12px; padding: 15px 18px; }
    </style>
</head>
<body style="background:#f0f2f5">
<?php $activePage = 'messages'; include 'sidebar.php'; ?>
<div class="admin-content">
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <h5 class="mb-0 fw-bold"><i class="fas fa-envelope me-2 text-primary"></i>Contact Messages</h5>
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if ($unreadCount > 0): ?><span class="badge bg-danger"><?= $unreadCount ?> unread</span><?php endif; ?>
            <span class="text-muted fw-semibold"><?= $totalCount ?> total</span>
        </div>
    </div>
    <div class="p-4">
        <?php if ($success): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

        <!-- Filters -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="messages.php" class="btn btn-sm <?= $filter==='all'?'btn-primary':'btn-outline-secondary' ?>">
                <i class="fas fa-inbox me-1"></i>All <span class="badge bg-<?= $filter==='all'?'white text-primary':'light text-dark' ?> ms-1"><?=$totalCount?></span>
            </a>
            <a href="?filter=unread" class="btn btn-sm <?= $filter==='unread'?'btn-primary':'btn-outline-secondary' ?>">
                <i class="fas fa-circle me-1" style="font-size:.5rem;vertical-align:middle"></i>Unread <span class="badge bg-<?= $filter==='unread'?'white text-primary':'danger' ?> ms-1"><?=$unreadCount?></span>
            </a>
            <a href="?filter=read" class="btn btn-sm <?= $filter==='read'?'btn-primary':'btn-outline-secondary' ?>">
                <i class="fas fa-check me-1"></i>Read
            </a>
            <a href="?filter=replied" class="btn btn-sm <?= $filter==='replied'?'btn-primary':'btn-outline-secondary' ?>">
                <i class="fas fa-reply me-1"></i>Replied <span class="badge bg-<?= $filter==='replied'?'white text-primary':'success' ?> ms-1"><?=$repliedCount?></span>
            </a>
        </div>

        <?php if ($viewMsg): ?>
        <!-- Single Message View -->
        <div class="mb-3">
            <a href="messages.php<?= $filter!=='all'?'?filter='.$filter:'' ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back to Inbox</a>
        </div>
        <div class="dashboard-card mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($viewMsg['subject']) ?></h5>
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;font-size:.8rem;font-weight:600">
                            <?= strtoupper(substr($viewMsg['name'],0,1)) ?>
                        </div>
                        <div>
                            <strong><?= htmlspecialchars($viewMsg['name']) ?></strong>
                            <div class="small text-muted"><?= htmlspecialchars($viewMsg['email']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <small class="text-muted d-block"><?= date('d M Y, h:i A', strtotime($viewMsg['created_at'])) ?></small>
                    <small class="text-muted"><?= timeAgo($viewMsg['created_at']) ?></small>
                </div>
            </div>

            <!-- Original Message -->
            <div class="original-bubble mb-3">
                <p class="mb-0"><?= nl2br(htmlspecialchars($viewMsg['message'])) ?></p>
            </div>

            <!-- Admin Reply (if exists) -->
            <?php if ($viewMsg['admin_reply']): ?>
            <div class="mt-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-reply text-success"></i>
                    <strong class="text-success small">Admin Reply</strong>
                    <small class="text-muted">· <?= date('d M Y, h:i A', strtotime($viewMsg['replied_at'])) ?></small>
                </div>
                <div class="reply-bubble">
                    <p class="mb-0"><?= nl2br(htmlspecialchars($viewMsg['admin_reply'])) ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Reply Form -->
            <div class="mt-4 pt-3 border-top">
                <form method="POST">
                    <input type="hidden" name="msg_id" value="<?= $viewMsg['id'] ?>">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-reply me-1 text-primary"></i><?= $viewMsg['admin_reply'] ? 'Update Reply' : 'Write a Reply' ?>
                    </label>
                    <textarea name="admin_reply" class="form-control mb-3" rows="4" placeholder="Type your reply to <?= htmlspecialchars($viewMsg['name']) ?>..." required><?= htmlspecialchars($viewMsg['admin_reply'] ?? '') ?></textarea>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Reply will be sent to <strong><?= htmlspecialchars($viewMsg['email']) ?></strong></small>
                        <button type="submit" name="send_reply" class="btn btn-success">
                            <i class="fas fa-paper-plane me-1"></i><?= $viewMsg['admin_reply'] ? 'Update Reply' : 'Send Reply' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Actions -->
        <div class="d-flex gap-2">
            <?php if ($viewMsg['is_read']): ?>
            <a href="?unread=<?= $viewMsg['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-undo me-1"></i>Mark Unread</a>
            <?php endif; ?>
            <form method="POST" onsubmit="return confirm('Delete this message permanently?')">
                <input type="hidden" name="msg_id" value="<?= $viewMsg['id'] ?>">
                <button type="submit" name="delete_message" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash me-1"></i>Delete</button>
            </form>
        </div>

        <?php elseif ($messages->num_rows > 0): ?>
        <!-- Messages List -->
        <div class="row g-3">
            <?php while ($m = $messages->fetch_assoc()): ?>
            <div class="col-12">
                <a href="?view=<?= $m['id'] ?>" class="text-decoration-none">
                <div class="dashboard-card msg-card <?= !$m['is_read'] ? 'msg-unread' : ($m['admin_reply'] ? 'msg-replied' : '') ?>">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <div class="bg-<?= !$m['is_read']?'primary':($m['admin_reply']?'success':'secondary') ?> text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;font-size:.75rem;font-weight:600">
                                    <?= strtoupper(substr($m['name'],0,1)) ?>
                                </div>
                                <?php if (!$m['is_read']): ?><span class="badge bg-primary" style="font-size:.6rem">NEW</span><?php endif; ?>
                                <?php if ($m['admin_reply']): ?><span class="badge bg-success" style="font-size:.6rem"><i class="fas fa-reply me-1"></i>REPLIED</span><?php endif; ?>
                                <strong class="text-dark"><?= htmlspecialchars($m['name']) ?></strong>
                                <small class="text-muted">· <?= htmlspecialchars($m['email']) ?></small>
                            </div>
                            <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($m['subject']) ?></h6>
                            <p class="text-muted small mb-1"><?= htmlspecialchars(mb_strimwidth($m['message'], 0, 150, '...')) ?></p>
                            <?php if ($m['admin_reply']): ?>
                            <div class="small text-success"><i class="fas fa-reply me-1"></i><?= htmlspecialchars(mb_strimwidth($m['admin_reply'], 0, 80, '...')) ?></div>
                            <?php endif; ?>
                            <small class="text-muted"><i class="far fa-clock me-1"></i><?= timeAgo($m['created_at']) ?></small>
                        </div>
                        <div class="d-flex align-items-center gap-2 ms-3 flex-shrink-0">
                            <span class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></span>
                        </div>
                    </div>
                </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="dashboard-card text-center py-5">
            <i class="fas fa-envelope-open fa-3x text-muted mb-3 d-block"></i>
            <p class="text-muted mb-0"><?= $filter !== 'all' ? 'No messages in this category.' : 'No messages yet.' ?></p>
            <?php if ($filter !== 'all'): ?><a href="messages.php" class="btn btn-sm btn-outline-primary mt-2">Show All Messages</a><?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
