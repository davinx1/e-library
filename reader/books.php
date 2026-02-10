<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'reader') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

$selectedDept = $_GET['dept'] ?? 'all';
$searchTerm = $_GET['search'] ?? '';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

$queryStr = "SELECT b.*, a.name as author_name, f.name as format_name, c.name as dept_name, s.name as section_name 
             FROM books b 
             LEFT JOIN authors a ON b.author_id = a.id 
             LEFT JOIN formats f ON b.format_id = f.id
             LEFT JOIN categories c ON b.category_id = c.id
             LEFT JOIN sections s ON b.section_id = s.id
             WHERE 1=1";
$params = [];

if ($selectedDept !== 'all') { $queryStr .= " AND b.category_id = ?"; $params[] = $selectedDept; }
if ($searchTerm) { 
    $queryStr .= " AND (b.title LIKE ? OR a.name LIKE ?)"; 
    $params[] = "%$searchTerm%"; $params[] = "%$searchTerm%"; 
}

$stmt = $pdo->prepare($queryStr);
$stmt->execute($params);
$bookList = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container-fluid p-0">
    <div class="mb-5">
        <h1 class="text-4xl font-black tracking-tighter text-slate-900 mb-1">Knowledge Hub</h1>
        <p class="text-slate-500 font-medium">Access digital resources instantly or reserve physical copies for offline study.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-[2rem] p-6 sticky-top" style="top: 2rem;">
                <h6 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 px-2">Departments</h6>
                <div class="space-y-1 custom-scrollbar overflow-y-auto" style="max-height: 500px;">
                    <a href="books.php?dept=all" class="flex items-center px-4 py-2.5 rounded-xl text-xs font-bold transition-all text-decoration-none <?php echo $selectedDept == 'all' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-500 hover:bg-slate-50'; ?>">All Collections</a>
                    <?php foreach($categories as $c): ?>
                        <a href="books.php?dept=<?php echo $c['id']; ?>" class="flex items-center px-4 py-2.5 rounded-xl text-xs font-bold transition-all text-decoration-none <?php echo $selectedDept == $c['id'] ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-500 hover:bg-slate-50'; ?>">
                            <span class="truncate"><?php echo $c['name']; ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="row g-4">
                <?php foreach($bookList as $b): 
                    $hasFile = !empty($b['file_path']);
                    $hasLink = !empty($b['external_link']);
                    $isDigital = $hasFile || $hasLink || stripos($b['format_name'], 'Electronic') !== false;
                ?>
                <div class="col-md-6 col-xl-4">
                    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 overflow-hidden flex flex-col h-100 group">
                        <div class="p-8 flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-6">
                                <span class="px-3 py-1 bg-slate-50 text-slate-400 text-[9px] font-black uppercase tracking-widest rounded-lg border">
                                    <?php echo $b['classification_code'] ?: 'UNC'; ?>
                                </span>
                                <?php if($isDigital): ?>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-[10px] text-cyan-500 font-bold">Cloud Ready</span>
                                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <h4 class="text-xl font-black text-slate-900 leading-tight tracking-tight mb-2 line-clamp-2"><?php echo htmlspecialchars($b['title']); ?></h4>
                            <p class="text-sm font-bold text-slate-400 italic mb-8">By <?php echo htmlspecialchars($b['author_name']); ?></p>
                            
                            <div class="mt-auto pt-6 border-t border-slate-50">
                                <?php if($isDigital): ?>
                                    <div class="flex flex-col gap-2">
                                        <?php if($hasFile): ?>
                                            <a href="../<?php echo $b['file_path']; ?>" target="_blank" class="w-full text-center py-3 bg-emerald-600 text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-600/20 text-decoration-none">📥 Download PDF</a>
                                        <?php endif; ?>
                                        <?php if($hasLink): ?>
                                            <a href="<?php echo htmlspecialchars($b['external_link']); ?>" target="_blank" class="w-full text-center py-3 bg-indigo-600 text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20 text-decoration-none">🌐 View Online</a>
                                        <?php endif; ?>
                                        <?php if(!$hasFile && !$hasLink): ?>
                                            <button disabled class="w-full py-3 bg-slate-100 text-slate-300 text-[10px] font-black uppercase tracking-widest rounded-xl">Pending Digital Copy</button>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="flex items-center justify-between">
                                        <div class="flex flex-col">
                                            <span class="text-[9px] font-black <?php echo $b['available'] > 0 ? 'text-emerald-500' : 'text-rose-500'; ?> uppercase tracking-widest">
                                                <?php echo $b['available'] > 0 ? 'Physical Stock' : 'On Loan'; ?>
                                            </span>
                                            <span class="text-[11px] font-bold text-slate-400"><?php echo $b['available']; ?> of <?php echo $b['quantity']; ?> left</span>
                                        </div>
                                        <button class="px-6 py-2.5 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-indigo-600 transition-all shadow-lg shadow-slate-900/10 <?php echo $b['available'] <= 0 ? 'opacity-50' : ''; ?>" <?php echo $b['available'] <= 0 ? 'disabled' : ''; ?>>Request</button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>