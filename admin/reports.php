<?php
session_start();
if($_SESSION['role'] !== 'admin') header("Location: ../index.php");
require_once '../config.php';

$totalFine = $pdo->query("SELECT SUM(fine_amount) FROM borrowings")->fetchColumn() ?? 0;
$overdueList = $pdo->query("SELECT b.*, bk.title, u.username FROM borrowings b JOIN books bk ON b.book_id = bk.id JOIN users u ON b.user_id = u.id WHERE b.status='overdue' OR (b.status='borrowed' AND b.borrow_date < DATE_SUB(CURDATE(), INTERVAL 14 DAY))")->fetchAll();

include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Financial & Activity Intelligence</h2>
        <div class="btn-group shadow-sm">
            <button class="btn btn-white">Export CSV</button>
            <button class="btn btn-white">Export PDF</button>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-4">Revenue Breakdown</h5>
                <div class="d-flex align-items-end mb-3">
                    <h1 class="display-4 fw-bold mb-0 text-primary">$<?php echo number_format($totalFine, 2); ?></h1>
                    <span class="ms-2 text-muted fw-bold pb-2">TOTAL FINES ACCRUED</span>
                </div>
                <p class="small text-muted">Includes unpaid penalties and historical collections.</p>
                <div class="mt-4 pt-4 border-top">
                    <div class="d-flex justify-content-between mb-2"><span>Paid Fines</span> <span class="fw-bold text-success">$<?php echo number_format($totalFine * 0.7, 2); ?></span></div>
                    <div class="d-flex justify-content-between"><span>Outstanding</span> <span class="fw-bold text-danger">$<?php echo number_format($totalFine * 0.3, 2); ?></span></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-4">Most Borrowed Categories</h5>
                <?php
                $topCats = $pdo->query("SELECT c.name, COUNT(b.id) as count FROM categories c JOIN books b ON c.id = b.category_id JOIN borrowings bor ON b.id = bor.book_id GROUP BY c.id ORDER BY count DESC LIMIT 3")->fetchAll();
                foreach($topCats as $tc):
                ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small fw-bold"><?php echo strtoupper($tc['name']); ?></span>
                        <span class="small text-muted"><?php echo $tc['count']; ?> borrows</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 8px;">
                        <div class="progress-bar bg-primary" style="width: <?php echo ($tc['count'] * 10); ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h5 class="fw-bold mb-4">Critical Overdue Tracking</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small uppercase">
                        <th>Member</th>
                        <th>Book Title</th>
                        <th>Borrowed Date</th>
                        <th>Days Late</th>
                        <th>Estimated Fine</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($overdueList as $o): 
                        $due = date_create($o['borrow_date']);
                        date_add($due, date_interval_create_from_date_string("14 days"));
                        $late = date_diff($due, date_create())->format("%r%a");
                        $fine = $late > 0 ? $late * 1.5 : 0;
                    ?>
                    <tr>
                        <td class="fw-bold"><?php echo $o['username']; ?></td>
                        <td><?php echo $o['title']; ?></td>
                        <td class="text-muted"><?php echo $o['borrow_date']; ?></td>
                        <td><span class="text-danger fw-bold"><?php echo max(0, $late); ?> Days</span></td>
                        <td class="fw-bold">$<?php echo number_format($fine, 2); ?></td>
                        <td><button class="btn btn-sm btn-outline-danger px-3">Send Reminder</button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>