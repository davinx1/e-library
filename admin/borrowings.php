<?php
session_start();
if($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'librarian') header("Location: ../index.php");
require_once '../config.php';

if(isset($_GET['return'])) {
    $id = $_GET['return'];
    // Logic to mark as returned and update book availability
    $borrow = $pdo->prepare("SELECT book_id FROM borrowings WHERE id = ?");
    $borrow->execute([$id]);
    $bookId = $borrow->fetchColumn();
    
    $pdo->prepare("UPDATE borrowings SET status='returned', return_date=CURDATE() WHERE id = ?")->execute([$id]);
    $pdo->prepare("UPDATE books SET available = available + 1 WHERE id = ?")->execute([$bookId]);
    logActivity($pdo, $_SESSION['user_id'], 'Book Return', "Processed return for borrowing #$id");
    header("Location: borrowings.php");
}

include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Circulation Desk</h2>
        <div class="input-group w-auto">
            <input type="text" class="form-control rounded-start-3" placeholder="Search loans by user/book...">
            <button class="btn btn-primary rounded-end-3">Filter</button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr class="small text-muted uppercase">
                    <th class="px-4 py-3">Member</th>
                    <th>Book</th>
                    <th>Borrow Date</th>
                    <th>Status</th>
                    <th>Accrued Fine</th>
                    <th class="text-end px-4">Management</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $borrows = $pdo->query("SELECT b.*, u.username, bk.title FROM borrowings b JOIN users u ON b.user_id = u.id JOIN books bk ON b.book_id = bk.id ORDER BY borrow_date DESC")->fetchAll();
                foreach($borrows as $b):
                ?>
                <tr>
                    <td class="px-4 py-3 fw-bold text-primary"><?php echo $b['username']; ?></td>
                    <td><?php echo $b['title']; ?></td>
                    <td class="text-muted"><?php echo $b['borrow_date']; ?></td>
                    <td>
                        <span class="badge <?php echo $b['status'] == 'returned' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'; ?>">
                            <?php echo strtoupper($b['status']); ?>
                        </span>
                    </td>
                    <td class="fw-bold">$<?php echo number_format($b['fine_amount'], 2); ?></td>
                    <td class="text-end px-4">
                        <?php if($b['status'] == 'borrowed'): ?>
                            <a href="?return=<?php echo $b['id']; ?>" class="btn btn-sm btn-success px-3 rounded-pill">Process Return</a>
                        <?php else: ?>
                            <span class="text-muted small">Returned on <?php echo $b['return_date']; ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>