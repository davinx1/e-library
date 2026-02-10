<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'librarian') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

$readers = $pdo->query("SELECT u.*, 
                       (SELECT COUNT(*) FROM borrowings WHERE user_id = u.id AND status='borrowed') as active_loans 
                       FROM users u WHERE role='reader'")->fetchAll();

include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold">Member Directory</h2>
        <p class="text-muted">Manage reader accounts and track their library engagement.</p>
    </div>

    <div class="row g-4">
        <?php foreach($readers as $r): ?>
        <div class="col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center">
                <div class="bg-secondary-subtle rounded-circle d-inline-block p-3 mx-auto mb-3" style="width: 64px; height: 64px;">
                    <span class="h4 text-secondary mb-0"><?php echo strtoupper(substr($r['username'], 0, 1)); ?></span>
                </div>
                <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($r['username']); ?></h5>
                <p class="text-muted small mb-3"><?php echo htmlspecialchars($r['email']); ?></p>
                
                <div class="bg-light rounded-3 p-3 mb-3 d-flex justify-content-between">
                    <div class="text-start">
                        <div class="small text-muted">Active Loans</div>
                        <div class="fw-bold"><?php echo $r['active_loans']; ?></div>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Status</div>
                        <span class="badge <?php echo $r['status'] == 'active' ? 'bg-success' : 'bg-danger'; ?> rounded-pill">
                            <?php echo strtoupper($r['status']); ?>
                        </span>
                    </div>
                </div>
                
                <button class="btn btn-outline-primary w-100 rounded-pill btn-sm">View Activity Log</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>