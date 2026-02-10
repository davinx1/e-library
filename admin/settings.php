<?php
session_start();
if($_SESSION['role'] !== 'admin') header("Location: ../index.php");
require_once '../config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_settings'])) {
    $name = $_POST['lib_name'];
    $fine = $_POST['fine_rate'];
    $limit = $_POST['borrow_limit'];
    
    $stmt = $pdo->prepare("UPDATE settings SET library_name = ?, fine_per_day = ?, borrow_limit = ? WHERE id = 1");
    $stmt->execute([$name, $fine, $limit]);
    logActivity($pdo, $_SESSION['user_id'], 'System Update', 'Updated global library configuration');
}

$set = $pdo->query("SELECT * FROM settings WHERE id = 1")->fetch();

include '../includes/header.php';
?>
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Core Configuration</h2>
    
    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-4">Library Identification & Rules</h5>
                <form method="POST">
                    <input type="hidden" name="save_settings" value="1">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">LIBRARY NAME</label>
                        <input type="text" name="lib_name" class="form-control py-3 rounded-3" value="<?php echo $set['library_name']; ?>">
                    </div>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">FINE RATE (PER DAY)</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" name="fine_rate" class="form-control py-3" value="<?php echo $set['fine_per_day']; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">MAX BORROW LIMIT</label>
                            <input type="number" name="borrow_limit" class="form-control py-3" value="<?php echo $set['borrow_limit']; ?>">
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="small text-muted mb-0">Changes affect the entire circulation logic immediately.</p>
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-pill">Deploy Configuration</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-dark text-white mb-4">
                <h6 class="fw-bold text-uppercase opacity-50 mb-3">System Health</h6>
                <div class="d-flex justify-content-between mb-2"><span>Database</span> <span class="text-success">Connected</span></div>
                <div class="d-flex justify-content-between mb-2"><span>Storage Usage</span> <span class="text-warning">1.2GB / 10GB</span></div>
                <div class="d-flex justify-content-between"><span>PHP Version</span> <span>8.2.12</span></div>
            </div>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold text-uppercase text-muted mb-3">Backup & Recovery</h6>
                <p class="small text-muted">Generate a full SQL snapshot of the library database.</p>
                <button class="btn btn-outline-primary w-100 rounded-pill">📥 Generate Full Backup</button>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>