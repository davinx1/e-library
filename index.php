<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: " . $_SESSION['role'] . "/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lumina E-Library | Sign In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="card shadow-lg border-0 rounded-4" style="max-width: 400px; width: 100%;">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white d-inline-block px-3 py-2 rounded-3 mb-3 h2 font-weight-bold">Taraba State University</div>
                    <h3 class="fw-bold">e-Library</h3>
                    <p class="text-muted">Sign in to your account</p>
                </div>
                
                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control rounded-3" required placeholder="enter username">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control rounded-3" required placeholder="enter password">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 shadow-sm fw-bold">Sign In</button>
                </form>
                
               
            </div>
        </div>
    </div>
</body>
</html>