<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'reader') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

$userId = $_SESSION['user_id'];

// Handle Return Action
if (isset($_GET['return_id'])) {
    $borrowId = $_GET['return_id'];
    
    // Verify ownership and status
    $check = $pdo->prepare("SELECT book_id, status FROM borrowings WHERE id = ? AND user_id = ?");
    $check->execute([$borrowId, $userId]);
    $loan = $check->fetch();
    
    if ($loan && $loan['status'] == 'borrowed') {
        // Update status
        $pdo->prepare("UPDATE borrowings SET status = 'returned', return_date = CURDATE() WHERE id = ?")->execute([$borrowId]);
        // Update book stock
        $pdo->prepare("UPDATE books SET available = available + 1 WHERE id = ?")->execute([$loan['book_id']]);
        
        logActivity($pdo, $userId, 'Book Returned', "Returned borrowing record #$borrowId");
        header("Location: borrowings.php?success=Book returned successfully");
        exit();
    }
}

// Fetch Reading History
$stmt = $pdo->prepare("SELECT b.*, bk.title, a.name as author 
                       FROM borrowings b 
                       JOIN books bk ON b.book_id = bk.id 
                       LEFT JOIN authors a ON bk.author_id = a.id 
                       WHERE b.user_id = ? 
                       ORDER BY b.borrow_date DESC");
$stmt->execute([$userId]);
$history = $stmt->fetchAll();

include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold mb-0">My Reading History</h2>
        <p class="text-muted">Track your past and current library activity.</p>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr class="small text-muted text-uppercase">
                        <th class="px-4 py-3">Book Details</th>
                        <th>Borrowed On</th>
                        <th>Returned On</th>
                        <th>Status</th>
                        <th>Fine Accrued</th>
                        <th class="text-end px-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($history)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">You haven't borrowed any books yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($history as $h): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <div class="fw-bold"><?php echo htmlspecialchars($h['title']); ?></div>
                                <div class="text-muted small">By <?php echo htmlspecialchars($h['author'] ?? 'Unknown'); ?></div>
                            </td>
                            <td class="text-muted"><?php echo date('M d, Y', strtotime($h['borrow_date'])); ?></td>
                            <td class="text-muted">
                                <?php echo $h['return_date'] ? date('M d, Y', strtotime($h['return_date'])) : '<em>Not returned</em>'; ?>
                            </td>
                            <td>
                                <?php if($h['status'] == 'borrowed'): ?>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3">ACTIVE LOAN</span>
                                <?php elseif($h['status'] == 'returned'): ?>
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3">RETURNED</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3"><?php echo strtoupper($h['status']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-danger">
                                ₦<?php echo number_format($h['fine_amount'], 2); ?>
                            </td>
                            <td class="text-end px-4">
                                <?php if($h['status'] == 'borrowed'): ?>
                                    <a href="?return_id=<?php echo $h['id']; ?>" class="btn btn-sm btn-outline-success rounded-pill px-3" onclick="return confirm('Confirm book return?')">Return Book</a>
                                <?php else: ?>
                                    <span class="text-muted small">Done</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 p-4 bg-white rounded-4 border-0 shadow-sm d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <div class="h3 mb-0 me-3">💡</div>
            <div>
                <h6 class="fw-bold mb-0">Return Tip</h6>
                <p class="small text-muted mb-0">Returning books on time helps other readers and keeps your fine balance at ₦0.00!</p>
            </div>
        </div>
        <a href="books.php" class="btn btn-primary rounded-pill px-4 fw-bold">Find More Books</a>
    </div>
</div>
<?php include '../includes/footer.php'; ?>