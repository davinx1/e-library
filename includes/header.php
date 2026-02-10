<?php
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
$role = $_SESSION['role'];
$base_path = "../";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumina E-Library | <?php echo ucfirst($role); ?></title>
    <!-- Frameworks -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; overflow: hidden; }
        .global-sidebar { 
            background: #0f172a; 
            min-height: 100vh; 
            width: 280px;
            flex-shrink: 0;
            z-index: 100;
        }
        .nav-link { 
            color: #94a3b8 !important; 
            font-weight: 700; 
            font-size: 0.85rem;
            padding: 0.85rem 1.25rem !important;
            transition: all 0.3s;
            border-radius: 1rem;
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none !important;
        }
        .nav-link.active { 
            background: #4f46e5 !important; 
            color: white !important; 
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
        }
        .nav-link:hover:not(.active) {
            background: rgba(255,255,255,0.05);
            color: white !important;
            transform: translateX(4px);
        }
        .sidebar-logo { padding: 2.5rem 1.5rem; }
        .logo-box {
            width: 42px; height: 42px;
            background: #4f46e5;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 900; color: white; font-size: 1.4rem;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
        }
        .main-wrapper { display: flex; height: 100vh; width: 100vw; }
        .content-area {
            flex-grow: 1;
            background-color: #f8fafc;
            height: 100vh;
            overflow-y: auto;
            padding: 2rem;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <!-- PRIMARY GLOBAL SIDEBAR -->
        <aside class="global-sidebar d-none d-md-flex flex-column">
            <div class="sidebar-logo flex items-center gap-3">
                <div class="logo-box">L</div>
                <div>
                    <span class="block text-white font-black leading-none tracking-tighter text-xl">LUMINA</span>
                    <span class="block text-[10px] text-slate-500 font-bold uppercase tracking-[0.2em]">University Lib</span>
                </div>
            </div>
            
            <div class="px-3 flex-grow-1">
                <!-- READER NAVIGATION -->
                <?php if($role === 'reader'): ?>
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4 mt-2 px-3">Student Portal</p>
                    <nav class="nav flex-column">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                            <span class="text-lg">📊</span> Overview
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'books.php' ? 'active' : ''; ?>" href="books.php">
                            <span class="text-lg">📚</span> Knowledge Hub
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : ''; ?>" href="projects.php">
                            <span class="text-lg">🎓</span> Research Works
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'borrowings.php' ? 'active' : ''; ?>" href="borrowings.php">
                            <span class="text-lg">🔄</span> My Borrowings
                        </a>
                    </nav>
                <?php endif; ?>

                <!-- LIBRARIAN NAVIGATION -->
                <?php if($role === 'librarian'): ?>
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4 mt-2 px-3">Operations</p>
                    <nav class="nav flex-column">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                            <span class="text-lg">📈</span> Overview
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'books.php' ? 'active' : ''; ?>" href="books.php">
                            <span class="text-lg">📦</span> Asset Inventory
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : ''; ?>" href="projects.php">
                            <span class="text-lg">📔</span> Project Repository
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'readers.php' ? 'active' : ''; ?>" href="readers.php">
                            <span class="text-lg">🧐</span> Reader Directory
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'borrowings.php' ? 'active' : ''; ?>" href="borrowings.php">
                            <span class="text-lg">🔄</span> Circulation Desk
                        </a>
                    </nav>
                <?php endif; ?>

                <!-- ADMIN NAVIGATION -->
                <?php if($role === 'admin'): ?>
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4 mt-2 px-3">Global Admin</p>
                    <nav class="nav flex-column">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                            <span class="text-lg">📊</span> Dashboard
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'books.php' ? 'active' : ''; ?>" href="books.php">
                            <span class="text-lg">📚</span> Catalog Control
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" href="users.php">
                            <span class="text-lg">👥</span> User Directory
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
                            <span class="text-lg">📉</span> System Insights
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>" href="settings.php">
                            <span class="text-lg">⚙️</span> Configuration
                        </a>
                    </nav>
                <?php endif; ?>
            </div>

            <div class="p-4 border-t border-slate-800/50">
                <div class="flex items-center gap-3 mb-6 px-2">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600/10 text-indigo-400 flex items-center justify-center font-black">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-white truncate mb-0"><?php echo $_SESSION['username']; ?></p>
                        <p class="text-[9px] font-black text-indigo-500 uppercase tracking-widest"><?php echo $_SESSION['role']; ?></p>
                    </div>
                </div>
                <a href="<?php echo $base_path; ?>logout.php" class="flex items-center justify-center gap-3 w-full py-3 bg-rose-500/10 text-rose-400 font-black text-[11px] uppercase tracking-widest rounded-2xl hover:bg-rose-500 hover:text-white transition-all text-decoration-none shadow-lg shadow-rose-500/5">
                    🚪 Sign Out
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="content-area">
            <!-- Top Header -->
            <header class="flex justify-between items-center mb-10">
                <div class="flex-grow max-w-xl">
                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-indigo-500">🔍</span>
                        <input type="text" placeholder="Search system resources..." class="w-full pl-12 pr-4 py-3 bg-white border border-transparent rounded-2xl text-sm shadow-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all">
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <button class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center hover:bg-slate-50 transition-colors">🔔</button>
                </div>
            </header>