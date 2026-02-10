<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

// Logic for adding a user
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $uname = $_POST['username'];
    $uemail = $_POST['email'];
    $upass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $urole = $_POST['role'];
    $ustatus = $_POST['status'];
    $expiry = $_POST['expiry'];

    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role, status, membership_expiry) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$uname, $upass, $uemail, $urole, $ustatus, $expiry]);
    logActivity($pdo, $_SESSION['user_id'], 'User Created', "Account $uname created as $urole");
}

include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Personnel Registry</h2>
            <p class="text-muted">Manage roles, statuses, and membership lifecycle.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary rounded-3" data-bs-toggle="modal" data-bs-target="#importModal">📥 Bulk Import</button>
            <button class="btn btn-primary rounded-3 px-4" data-bs-toggle="modal" data-bs-target="#addUserModal">+ New User</button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="p-3 bg-white border-bottom">
            <div class="row g-2">
                <div class="col-md-4"><input type="text" class="form-control rounded-3" placeholder="Search by name or email..."></div>
                <div class="col-md-2">
                    <select class="form-select rounded-3">
                        <option value="">All Roles</option>
                        <option>Reader</option>
                        <option>Librarian</option>
                    </select>
                </div>
            </div>
        </div>
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr class="small text-muted uppercase">
                    <th class="px-4 py-3">User Profile</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Membership Expiry</th>
                    <th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $users = $pdo->query("SELECT * FROM users")->fetchAll();
                foreach($users as $u):
                ?>
                <tr>
                    <td class="px-4 py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-secondary-subtle rounded-circle p-2 me-3 fw-bold text-secondary">
                                <?php echo strtoupper(substr($u['username'], 0, 1)); ?>
                            </div>
                            <div>
                                <div class="fw-bold"><?php echo $u['username']; ?></div>
                                <div class="text-muted small"><?php echo $u['email']; ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border"><?php echo strtoupper($u['role']); ?></span></td>
                    <td>
                        <span class="badge <?php echo $u['status'] == 'active' ? 'bg-success' : ($u['status'] == 'suspended' ? 'bg-danger' : 'bg-secondary'); ?>">
                            <?php echo strtoupper($u['status']); ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?php echo $u['membership_expiry'] ?? 'LIFETIME'; ?></td>
                    <td class="text-end px-4">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-light">Manage</button>
                            <button class="btn btn-sm btn-light text-danger">Suspend</button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-primary text-white">
                <h5 class="fw-bold mb-0">Register New Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" class="p-4">
                <input type="hidden" name="add_user" value="1">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control rounded-3" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control rounded-3" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control rounded-3" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Role</label>
                        <select name="role" class="form-select rounded-3">
                            <option value="reader">Reader</option>
                            <option value="librarian">Librarian</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Initial Status</label>
                        <select name="status" class="form-select rounded-3">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Membership Expiry</label>
                        <input type="date" name="expiry" class="form-control rounded-3">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-4 py-3 fw-bold rounded-3 shadow-sm">Save Member Profile</button>
            </form>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header"><h5>Bulk Member Import</h5></div>
            <div class="modal-body">
                <p class="text-muted small">Upload a .CSV file with columns: <code>username, email, password, role</code></p>
                <input type="file" class="form-control mb-3">
                <button class="btn btn-primary w-100">Processing simulation...</button>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>