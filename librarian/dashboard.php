<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'librarian') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

// Librarian-specific metrics
$stats = [
    'total_books' => $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn(),
    'active_loans' => $pdo->query("SELECT COUNT(*) FROM borrowings WHERE status='borrowed'")->fetchColumn(),
    'overdue' => $pdo->query("SELECT COUNT(*) FROM borrowings WHERE status='overdue' OR (status='borrowed' AND borrow_date < DATE_SUB(CURDATE(), INTERVAL 14 DAY))")->fetchColumn(),
    'today_borrows' => $pdo->query("SELECT COUNT(*) FROM borrowings WHERE borrow_date = CURDATE()")->fetchColumn()
];

// Recent activity
$recent = $pdo->query("SELECT b.*, u.username, bk.title 
                       FROM borrowings b 
                       JOIN users u ON b.user_id = u.id 
                       JOIN books bk ON b.book_id = bk.id 
                       ORDER BY b.id DESC LIMIT 5")->fetchAll();

include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold mb-0">Librarian Workspace</h2>
        <p class="text-muted">Monitor daily circulation and inventory health.</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-primary h1 mb-2">📑</div>
                <h3 class="fw-bold mb-0"><?php echo $stats['today_borrows']; ?></h3>
                <p class="text-muted small fw-bold mb-0">BORROWED TODAY</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-success h1 mb-2">📚</div>
                <h3 class="fw-bold mb-0"><?php echo $stats['total_books']; ?></h3>
                <p class="text-muted small fw-bold mb-0">TOTAL INVENTORY</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-warning h1 mb-2">🔄</div>
                <h3 class="fw-bold mb-0"><?php echo $stats['active_loans']; ?></h3>
                <p class="text-muted small fw-bold mb-0">ACTIVE LOANS</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-danger h1 mb-2">⚠️</div>
                <h3 class="fw-bold mb-0"><?php echo $stats['overdue']; ?></h3>
                <p class="text-muted small fw-bold mb-0">OVERDUE ITEMS</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Recent Transactions</h5>
                    <a href="borrowings.php" class="btn btn-sm btn-light px-3">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>Member</th>
                                <th>Book Title</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent as $r): ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($r['username']); ?></td>
                                <td><?php echo htmlspecialchars($r['title']); ?></td>
                                <td class="text-muted small"><?php echo $r['borrow_date']; ?></td>
                                <td>
                                    <span class="badge <?php echo $r['status'] == 'returned' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'; ?> rounded-pill">
                                        <?php echo strtoupper($r['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-primary text-white h-100">
                <h5 class="fw-bold mb-4">Management Actions</h5>
                <div class="d-grid gap-3">
                    <a href="projects.php" class="btn btn-light fw-bold py-3 text-primary">🎓 Register Research Topic</a>
                    <a href="books.php" class="btn btn-outline-light py-3 border-2">Manage Book Catalog</a>
                    <a href="borrowings.php" class="btn btn-outline-light py-3 border-2">Process Returns</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>