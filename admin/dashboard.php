<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

try {
    // Fetch Global Statistics
    $stats = [
        'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
        'books' => $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn(),
        'borrows' => $pdo->query("SELECT COUNT(*) FROM borrowings WHERE status='borrowed'")->fetchColumn(),
        'overdue' => $pdo->query("SELECT COUNT(*) FROM borrowings WHERE status='overdue'")->fetchColumn()
    ];

    $catData = $pdo->query("SELECT c.name, COUNT(b.id) as count 
                            FROM categories c 
                            LEFT JOIN books b ON c.id = b.category_id 
                            GROUP BY c.id")->fetchAll();
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="mb-4 d-flex justify-content-between align-items-end">
        <div>
            <h2 class="fw-bold mb-0">Admin Overview</h2>
            <p class="text-muted">System metrics and catalog health.</p>
        </div>
        <button class="btn btn-primary rounded-3 shadow-sm px-4">Export Status Report</button>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="bg-primary-subtle text-primary p-3 rounded-4 d-inline-block mb-3">👥</div>
                <h3 class="fw-bold mb-0"><?php echo $stats['users']; ?></h3>
                <p class="text-muted small fw-bold mb-0">TOTAL MEMBERS</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="bg-success-subtle text-success p-3 rounded-4 d-inline-block mb-3">📚</div>
                <h3 class="fw-bold mb-0"><?php echo $stats['books']; ?></h3>
                <p class="text-muted small fw-bold mb-0">TOTAL BOOKS</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="bg-warning-subtle text-warning p-3 rounded-4 d-inline-block mb-3">🔄</div>
                <h3 class="fw-bold mb-0"><?php echo $stats['borrows']; ?></h3>
                <p class="text-muted small fw-bold mb-0">ACTIVE LOANS</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="bg-danger-subtle text-danger p-3 rounded-4 d-inline-block mb-3">⚠️</div>
                <h3 class="fw-bold mb-0"><?php echo $stats['overdue']; ?></h3>
                <p class="text-muted small fw-bold mb-0">OVERDUE ITEMS</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-4">Books per Category</h5>
                <div style="height: 300px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-4">Quick Links</h5>
                <div class="d-grid gap-2">
                    <a href="users.php" class="btn btn-light text-start py-3 rounded-3 border">Manage User Roles</a>
                    <a href="projects.php" class="btn btn-light text-start py-3 rounded-3 border">🎓 Research Repository</a>
                    <a href="books.php" class="btn btn-light text-start py-3 rounded-3 border">Add to Catalog</a>
                    <a href="settings.php" class="btn btn-light text-start py-3 rounded-3 border">System Configuration</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_column($catData, 'name')); ?>,
            datasets: [{
                label: 'Volume',
                data: <?php echo json_encode(array_column($catData, 'count')); ?>,
                backgroundColor: '#3b82f6',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
<?php include '../includes/footer.php'; ?>