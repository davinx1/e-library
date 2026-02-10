<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'librarian') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

// Handle Return Action
if(isset($_GET['return_id'])) {
    $id = $_GET['return_id'];
    $borrow = $pdo->prepare("SELECT book_id FROM borrowings WHERE id = ?");
    $borrow->execute([$id]);
    $bookId = $borrow->fetchColumn();
    
    $pdo->prepare("UPDATE borrowings SET status='returned', return_date=CURDATE() WHERE id = ?")->execute([$id]);
    $pdo->prepare("UPDATE books SET available = available + 1 WHERE id = ?")->execute([$bookId]);
    logActivity($pdo, $_SESSION['user_id'], 'Book Return', "Librarian processed return for record #$id");
    header("Location: borrowings.php?success=Book returned successfully");
    exit();
}

$borrows = $pdo->query("SELECT b.*, u.username, bk.title 
                       FROM borrowings b 
                       JOIN users u ON b.user_id = u.id 
                       JOIN books bk ON b.book_id = bk.id 
                       ORDER BY borrow_date DESC")->fetchAll();

include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold">Circulation Desk</h2>
        <p class="text-muted">Manage active book loans and process returns.</p>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4"><?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr class="small text-muted text-uppercase">
                    <th class="px-4 py-3">Member</th>
                    <th>Book</th>
                    <th>Date Borrowed</th>
                    <th>Status</th>
                    <th>Late Fee</th>
                    <th class="text-end px-4">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($borrows as $b): ?>
                <tr>
                    <td class="px-4 py-3 fw-bold"><?php echo htmlspecialchars($b['username']); ?></td>
                    <td><?php echo htmlspecialchars($b['title']); ?></td>
                    <td class="text-muted small"><?php echo $b['borrow_date']; ?></td>
                    <td>
                        <span class="badge <?php echo $b['status'] == 'returned' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'; ?>">
                            <?php echo strtoupper($b['status']); ?>
                        </span>
                    </td>
                    <td class="fw-bold text-danger">₦<?php echo number_format($b['fine_amount'], 2); ?></td>
                    <td class="text-end px-4">
                        <?php if($b['status'] == 'borrowed'): ?>
                            <a href="?return_id=<?php echo $b['id']; ?>" class="btn btn-sm btn-success px-3 rounded-pill">Mark Returned</a>
                        <?php else: ?>
                            <span class="text-muted small">Completed</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>