<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'reader') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

$userId = $_SESSION['user_id'];
$myBorrows = $pdo->prepare("SELECT b.*, bk.title, a.name as author 
                            FROM borrowings b 
                            JOIN books bk ON b.book_id = bk.id 
                            LEFT JOIN authors a ON bk.author_id = a.id 
                            WHERE b.user_id = ? AND b.status='borrowed'");
$myBorrows->execute([$userId]);
$loans = $myBorrows->fetchAll();

include '../includes/header.php';
?>
<div class="container">
    <div class="mb-5 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold">My Bookshelf</h2>
            <p class="text-muted">Tracking your active loans and return dates.</p>
        </div>
        <a href="projects.php" class="btn btn-outline-primary rounded-pill px-4 fw-bold">🎓 Academic Research</a>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <?php if(empty($loans)): ?>
                <div class="card border-0 shadow-sm p-5 text-center rounded-4">
                    <div class="h1 mb-3">📭</div>
                    <h5 class="fw-bold">Your shelf is empty!</h5>
                    <p class="text-muted">Browse the catalog to find your next great read.</p>
                    <a href="books.php" class="btn btn-primary px-4 rounded-pill">Explore Library</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach($loans as $l): ?>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="bg-primary-subtle p-3 rounded-4 h1 mb-0">📖</div>
                                <div>
                                    <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($l['title']); ?></h6>
                                    <p class="text-muted small mb-2">By <?php echo htmlspecialchars($l['author'] ?? 'Unknown Author'); ?></p>
                                    <div class="badge bg-warning-subtle text-warning">Due: <?php echo date('M d, Y', strtotime($l['borrow_date'] . ' + 14 days')); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 bg-dark text-white p-4 rounded-4 shadow-lg h-100">
                <div class="mb-4">
                    <span class="h1">🎓</span>
                    <h5 class="fw-bold mt-3">Final Year Projects</h5>
                    <p class="small opacity-75">Access the full archive of research topics and documents from past students.</p>
                </div>
                <div class="d-grid mt-auto">
                    <a href="projects.php" class="btn btn-primary fw-bold py-2 rounded-3 shadow">Explore Repository</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>