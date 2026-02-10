<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

// Logic for deleting a project
if(isset($_GET['delete_id'])) {
    $pid = $_GET['delete_id'];
    $pdo->prepare("DELETE FROM projects WHERE id = ?")->execute([$pid]);
    logActivity($pdo, $_SESSION['user_id'], 'Project Deleted', "Deleted project ID #$pid");
    header("Location: projects.php?msg=Project deleted successfully");
    exit();
}

$projects = $pdo->query("SELECT p.*, u.username as added_by_user 
                        FROM projects p 
                        LEFT JOIN users u ON p.added_by = u.id 
                        ORDER BY p.id DESC")->fetchAll();

include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Project Repository Management</h2>
            <p class="text-muted">Review and oversee student research topics.</p>
        </div>
        <a href="../librarian/projects.php" class="btn btn-primary rounded-pill px-4">Register New Topic</a>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr class="small text-muted text-uppercase">
                        <th class="px-4 py-3">Research Topic</th>
                        <th>Student / Department</th>
                        <th>Year</th>
                        <th>Registered By</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($projects)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No research projects found.</td></tr>
                    <?php endif; ?>
                    <?php foreach($projects as $p): ?>
                    <tr>
                        <td class="px-4 py-3">
                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($p['title']); ?></div>
                        </td>
                        <td>
                            <div class="small fw-bold"><?php echo htmlspecialchars($p['student_name']); ?></div>
                            <div class="text-muted smallest"><?php echo htmlspecialchars($p['department']); ?></div>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?php echo $p['year']; ?></span></td>
                        <td><span class="small text-muted"><?php echo htmlspecialchars($p['added_by_user'] ?? 'System'); ?></span></td>
                        <td class="text-end px-4">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-light">Edit</button>
                                <a href="?delete_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Permanently remove this research topic?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>