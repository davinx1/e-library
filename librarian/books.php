<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'librarian') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

$message = "";
$messageType = "info";

// HANDLE UPDATE BOOK
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_book'])) {
    $book_id = $_POST['book_id'];
    $title = trim($_POST['title']);
    $author_name = trim($_POST['author_name']);
    $category_id = $_POST['category_id'];
    $format_id = $_POST['format_id'];
    $section_id = !empty($_POST['section_id']) ? $_POST['section_id'] : null;
    $isbn = trim($_POST['isbn']);
    $class_code = trim($_POST['classification_code']);
    $qty = (int)$_POST['quantity'];
    $ext_link = trim($_POST['external_link'] ?? '');

    // Get current data to preserve files if not updated
    $stmt_current = $pdo->prepare("SELECT cover_image, file_path FROM books WHERE id = ?");
    $stmt_current->execute([$book_id]);
    $current = $stmt_current->fetch();

    $uploaded_pdf = $current['file_path'];
    $cover_image_path = $current['cover_image'];

    // 1. Process Cover Image
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $img_ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
        if (in_array($img_ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $img_name = "cover_" . time() . "_" . uniqid() . "." . $img_ext;
            $img_dir = "../uploads/covers/";
            if (!is_dir($img_dir)) mkdir($img_dir, 0777, true);
            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $img_dir . $img_name)) {
                $cover_image_path = "uploads/covers/" . $img_name;
            }
        }
    }

    // 2. Process PDF Asset
    if (isset($_FILES['book_file']) && $_FILES['book_file']['error'] == 0) {
        $file_ext = strtolower(pathinfo($_FILES['book_file']['name'], PATHINFO_EXTENSION));
        if ($file_ext == 'pdf') {
            $new_pdf_name = "asset_" . time() . "_" . uniqid() . ".pdf";
            $pdf_dir = "../uploads/books/";
            if (!is_dir($pdf_dir)) mkdir($pdf_dir, 0777, true);
            if (move_uploaded_file($_FILES['book_file']['tmp_name'], $pdf_dir . $new_pdf_name)) {
                $uploaded_pdf = "uploads/books/" . $new_pdf_name;
            }
        }
    }

    // 3. Author Logic
    $stmt_author = $pdo->prepare("SELECT id FROM authors WHERE LOWER(name) = LOWER(?)");
    $stmt_author->execute([$author_name]);
    $author_id = $stmt_author->fetchColumn();
    if (!$author_id) {
        $stmt_new_author = $pdo->prepare("INSERT INTO authors (name) VALUES (?)");
        $stmt_new_author->execute([$author_name]);
        $author_id = $pdo->lastInsertId();
    }

    // 4. Execute Update
    try {
        $stmt = $pdo->prepare("UPDATE books SET title=?, author_id=?, category_id=?, format_id=?, section_id=?, isbn=?, classification_code=?, quantity=?, file_path=?, external_link=?, cover_image=? WHERE id=?");
        if($stmt->execute([$title, $author_id, $category_id, $format_id, $section_id, $isbn, $class_code, $qty, $uploaded_pdf, $ext_link, $cover_image_path, $book_id])) {
            logActivity($pdo, $_SESSION['user_id'], 'Resource Modified', "Updated '$title' (ID: $book_id)");
            $message = "Registry Synchronized: Book record updated successfully.";
            $messageType = "success";
        }
    } catch (PDOException $e) {
        $message = "Modification Error: " . $e->getMessage();
        $messageType = "danger";
    }
}

// HANDLE ADD BOOK
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_book'])) {
    $title = trim($_POST['title']);
    $author_name = trim($_POST['author_name']);
    $category_id = $_POST['category_id'];
    $format_id = $_POST['format_id'];
    $section_id = !empty($_POST['section_id']) ? $_POST['section_id'] : null;
    $isbn = trim($_POST['isbn']);
    $class_code = trim($_POST['classification_code']);
    $qty = (int)$_POST['quantity'];
    $ext_link = trim($_POST['external_link'] ?? '');
    
    $uploaded_pdf = null;
    $cover_image_path = null;

    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $img_ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
        if (in_array($img_ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $img_name = "cover_" . time() . "_" . uniqid() . "." . $img_ext;
            $img_dir = "../uploads/covers/";
            if (!is_dir($img_dir)) mkdir($img_dir, 0777, true);
            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $img_dir . $img_name)) {
                $cover_image_path = "uploads/covers/" . $img_name;
            }
        }
    }

    if (isset($_FILES['book_file']) && $_FILES['book_file']['error'] == 0) {
        $file_ext = strtolower(pathinfo($_FILES['book_file']['name'], PATHINFO_EXTENSION));
        if ($file_ext == 'pdf') {
            $new_pdf_name = "asset_" . time() . "_" . uniqid() . ".pdf";
            $pdf_dir = "../uploads/books/";
            if (!is_dir($pdf_dir)) mkdir($pdf_dir, 0777, true);
            if (move_uploaded_file($_FILES['book_file']['tmp_name'], $pdf_dir . $new_pdf_name)) {
                $uploaded_pdf = "uploads/books/" . $new_pdf_name;
            }
        }
    }

    $stmt_author = $pdo->prepare("SELECT id FROM authors WHERE LOWER(name) = LOWER(?)");
    $stmt_author->execute([$author_name]);
    $author_id = $stmt_author->fetchColumn();
    if (!$author_id) {
        $stmt_new_author = $pdo->prepare("INSERT INTO authors (name) VALUES (?)");
        $stmt_new_author->execute([$author_name]);
        $author_id = $pdo->lastInsertId();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO books (title, author_id, category_id, format_id, section_id, isbn, classification_code, quantity, available, file_path, external_link, cover_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if($stmt->execute([$title, $author_id, $category_id, $format_id, $section_id, $isbn, $class_code, $qty, $qty, $uploaded_pdf, $ext_link, $cover_image_path])) {
            logActivity($pdo, $_SESSION['user_id'], 'Resource Indexed', "Added '$title' (Visual + Content) to library");
            $message = "Registry Updated: Resource and assets stored successfully.";
            $messageType = "success";
        }
    } catch (PDOException $e) {
        $message = "Database Conflict: " . $e->getMessage();
        $messageType = "danger";
    }
}

// Data Fetching
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$formats = $pdo->query("SELECT * FROM formats ORDER BY id ASC")->fetchAll();
$sections = $pdo->query("SELECT * FROM sections ORDER BY name ASC")->fetchAll();
$books = $pdo->query("SELECT b.*, a.name as author_name, f.name as format_name, c.name as dept_name 
                      FROM books b 
                      LEFT JOIN authors a ON b.author_id = a.id 
                      LEFT JOIN formats f ON b.format_id = f.id 
                      LEFT JOIN categories c ON b.category_id = c.id 
                      ORDER BY b.id DESC")->fetchAll();

include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="mb-5 d-flex justify-content-between align-items-end">
        <div>
            <h1 class="h2 fw-black tracking-tighter text-slate-900 mb-1">Asset Inventory</h1>
            <p class="text-slate-500 font-medium small uppercase tracking-widest">Repository management & content ingestion</p>
        </div>
        <button class="btn btn-primary rounded-pill px-5 fw-bold shadow-lg" data-bs-toggle="modal" data-bs-target="#addBookModal">
            + CATALOG NEW RESOURCE
        </button>
    </div>

    <?php if($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> border-0 shadow-sm rounded-4 mb-5 p-4 fw-bold">
            <?php echo ($messageType == 'success' ? '✅' : '⚠️'); ?> <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-slate-50">
                    <tr class="smallest fw-black text-slate-400 text-uppercase tracking-[0.2em]">
                        <th class="px-4 py-4">Preview</th>
                        <th>Resource Identifier</th>
                        <th>Access Path</th>
                        <th>Stock / Availability</th>
                        <th class="text-end px-4">Management</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach($books as $b): 
                        $hasPDF = !empty($b['file_path']);
                        $hasLink = !empty($b['external_link']);
                        $isDigital = $hasPDF || $hasLink;
                        $cover = !empty($b['cover_image']) ? "../" . $b['cover_image'] : "https://api.dicebear.com/7.x/initials/svg?seed=" . urlencode($b['title']);
                        
                        // Prep JSON for modify button
                        $bookJson = json_encode($b);
                    ?>
                    <tr>
                        <td class="px-4 py-3">
                            <img src="<?php echo $cover; ?>" class="rounded-lg shadow-sm border bg-slate-50" style="width: 44px; height: 60px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold text-slate-900"><?php echo htmlspecialchars($b['title']); ?></div>
                            <div class="smallest text-indigo-500 fw-black uppercase tracking-widest mt-1">
                                <?php echo $b['classification_code'] ?: 'UNCATALOGED'; ?> • <?php echo htmlspecialchars($b['author_name']); ?>
                            </div>
                        </td>
                        <td>
                            <?php if($isDigital): ?>
                                <div class="flex gap-2">
                                    <?php if($hasPDF): ?> <span class="badge bg-emerald-50 text-emerald-600 border border-emerald-100 smallest fw-black">📄 PDF READY</span> <?php endif; ?>
                                    <?php if($hasLink): ?> <span class="badge bg-indigo-50 text-indigo-600 border border-indigo-100 smallest fw-black">🌐 CLOUD LINK</span> <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span class="badge bg-slate-50 text-slate-400 border smallest fw-black uppercase">OFFLINE (PHYSICAL)</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="small fw-bold <?php echo $b['available'] > 0 ? 'text-slate-600' : 'text-rose-500'; ?>">
                                <?php echo $isDigital ? 'UNLIMITED' : $b['available'] . ' of ' . $b['quantity'] . ' Units'; ?>
                            </div>
                        </td>
                        <td class="text-end px-4">
                            <button class="btn btn-light btn-sm rounded-3 px-3 smallest fw-black uppercase text-indigo-600 btn-modify" 
                                    data-book='<?php echo htmlspecialchars($bookJson, ENT_QUOTES); ?>'
                                    data-author='<?php echo htmlspecialchars($b['author_name'], ENT_QUOTES); ?>'>
                                Modify
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- UPLOAD MODAL -->
<div class="modal fade" id="addBookModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 rounded-[2.5rem] shadow-2xl overflow-hidden">
            <div class="modal-header bg-slate-900 text-white border-0 p-5">
                <div>
                    <h5 class="fw-black mb-1">Catalog New Resource</h5>
                    <p class="mb-0 smallest text-slate-400 uppercase tracking-widest">Indexing Faculty Assets</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form method="POST" enctype="multipart/form-data" class="p-5">
                <input type="hidden" name="add_book" value="1">
                
                <div class="row g-4">
                    <div class="col-12">
                        <h6 class="smallest fw-black text-indigo-500 uppercase tracking-widest mb-3">1. Resource Identity</h6>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Resource Title</label>
                                <input type="text" name="title" class="form-control rounded-2xl py-3 bg-slate-50 border-0 shadow-none focus:bg-white focus:ring-2 focus:ring-indigo-500" required>
                            </div>
                            <div class="col-md-4">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Cover Image (Thumbnail)</label>
                                <input type="file" name="cover_image" class="form-control form-control-sm rounded-xl py-2 bg-slate-50 border-0" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Author / Creator</label>
                                <input type="text" name="author_name" class="form-control rounded-2xl py-3 bg-slate-50 border-0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">ISBN / Registry ID</label>
                                <input type="text" name="isbn" class="form-control rounded-2xl py-3 bg-slate-50 border-0" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <h6 class="smallest fw-black text-indigo-500 uppercase tracking-widest mb-3">2. Access & Classification</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Format Type</label>
                                <select name="format_id" class="form-select rounded-2xl py-3 bg-slate-50 border-0 formatTrigger" required>
                                    <?php foreach($formats as $f): ?>
                                        <option value="<?php echo $f['id']; ?>"><?php echo $f['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Academic Department</label>
                                <select name="category_id" class="form-select rounded-2xl py-3 bg-slate-50 border-0" required>
                                    <?php foreach($categories as $c): ?>
                                        <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 p-4 bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200 transition-all digitalAssetPanel">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white text-sm">☁️</div>
                            <div>
                                <h6 class="fw-black text-slate-900 mb-0">Cloud Resource Assets</h6>
                                <p class="smallest text-slate-500 mb-0 uppercase tracking-widest">Ingest actual book content</p>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Upload Full Content (PDF)</label>
                                <input type="file" name="book_file" class="form-control rounded-xl py-2.5 bg-white border-slate-200" accept=".pdf">
                            </div>
                            <div class="col-md-6">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">External Access Link (URL)</label>
                                <input type="url" name="external_link" class="form-control rounded-xl py-2.5 bg-white border-slate-200" placeholder="https://...">
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Catalog Code (LCC/DDC)</label>
                                <input type="text" name="classification_code" class="form-control rounded-2xl py-3 bg-slate-50 border-0" placeholder="e.g. LAW/001">
                            </div>
                            <div class="col-md-4">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Storage Section</label>
                                <select name="section_id" class="form-select rounded-2xl py-3 bg-slate-50 border-0">
                                    <option value="">N/A (Virtual Shelf)</option>
                                    <?php foreach($sections as $s): ?>
                                        <option value="<?php echo $s['id']; ?>"><?php echo $s['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Initial Stock</label>
                                <input type="number" name="quantity" class="form-control rounded-2xl py-3 bg-slate-50 border-0 text-center" value="1" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" class="btn btn-indigo w-100 py-4 rounded-3xl bg-indigo-600 text-white fw-black uppercase tracking-[0.2em] shadow-xl shadow-indigo-600/20 hover:bg-indigo-700 transition-all">
                        Commit Resource to Catalog
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODIFY MODAL -->
<div class="modal fade" id="editBookModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 rounded-[2.5rem] shadow-2xl overflow-hidden">
            <div class="modal-header bg-slate-900 text-white border-0 p-5">
                <div>
                    <h5 class="fw-black mb-1">Modify Existing Resource</h5>
                    <p class="mb-0 smallest text-slate-400 uppercase tracking-widest">Update Registry Metadata</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form method="POST" enctype="multipart/form-data" class="p-5">
                <input type="hidden" name="update_book" value="1">
                <input type="hidden" name="book_id" id="edit_book_id">
                
                <div class="row g-4">
                    <div class="col-12">
                        <h6 class="smallest fw-black text-indigo-500 uppercase tracking-widest mb-3">1. Resource Identity</h6>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Resource Title</label>
                                <input type="text" name="title" id="edit_title" class="form-control rounded-2xl py-3 bg-slate-50 border-0 shadow-none focus:bg-white focus:ring-2 focus:ring-indigo-500" required>
                            </div>
                            <div class="col-md-4">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Update Cover (Optional)</label>
                                <input type="file" name="cover_image" class="form-control form-control-sm rounded-xl py-2 bg-slate-50 border-0" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Author / Creator</label>
                                <input type="text" name="author_name" id="edit_author_name" class="form-control rounded-2xl py-3 bg-slate-50 border-0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">ISBN / Registry ID</label>
                                <input type="text" name="isbn" id="edit_isbn" class="form-control rounded-2xl py-3 bg-slate-50 border-0" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <h6 class="smallest fw-black text-indigo-500 uppercase tracking-widest mb-3">2. Access & Classification</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Format Type</label>
                                <select name="format_id" id="edit_format_id" class="form-select rounded-2xl py-3 bg-slate-50 border-0 formatTrigger" required>
                                    <?php foreach($formats as $f): ?>
                                        <option value="<?php echo $f['id']; ?>"><?php echo $f['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Academic Department</label>
                                <select name="category_id" id="edit_category_id" class="form-select rounded-2xl py-3 bg-slate-50 border-0" required>
                                    <?php foreach($categories as $c): ?>
                                        <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="editDigitalAssetPanel" class="col-12 p-4 bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200 transition-all digitalAssetPanel">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white text-sm">☁️</div>
                            <div>
                                <h6 class="fw-black text-slate-900 mb-0">Cloud Resource Assets</h6>
                                <p class="smallest text-slate-500 mb-0 uppercase tracking-widest">Replace existing content</p>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Replace Content (PDF Only)</label>
                                <input type="file" name="book_file" class="form-control rounded-xl py-2.5 bg-white border-slate-200" accept=".pdf">
                            </div>
                            <div class="col-md-6">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">External Access Link (URL)</label>
                                <input type="url" name="external_link" id="edit_external_link" class="form-control rounded-xl py-2.5 bg-white border-slate-200">
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Catalog Code (LCC/DDC)</label>
                                <input type="text" name="classification_code" id="edit_classification_code" class="form-control rounded-2xl py-3 bg-slate-50 border-0">
                            </div>
                            <div class="col-md-4">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Storage Section</label>
                                <select name="section_id" id="edit_section_id" class="form-select rounded-2xl py-3 bg-slate-50 border-0">
                                    <option value="">N/A (Virtual Shelf)</option>
                                    <?php foreach($sections as $s): ?>
                                        <option value="<?php echo $s['id']; ?>"><?php echo $s['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="smallest fw-black text-slate-400 uppercase tracking-widest mb-2 block">Physical Stock</label>
                                <input type="number" name="quantity" id="edit_quantity" class="form-control rounded-2xl py-3 bg-slate-50 border-0 text-center" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" class="btn btn-indigo w-100 py-4 rounded-3xl bg-indigo-600 text-white fw-black uppercase tracking-[0.2em] shadow-xl shadow-indigo-600/20 hover:bg-indigo-700 transition-all">
                        Update Resource Registry
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const triggers = document.querySelectorAll('.formatTrigger');
        
        function updateAssetVisibility(triggerEl) {
            const panel = triggerEl.closest('form').querySelector('.digitalAssetPanel');
            if (!triggerEl || !panel) return;
            const text = triggerEl.options[triggerEl.selectedIndex].text;
            if (text.includes('Electronic') || text.includes('E-books')) {
                panel.classList.remove('opacity-40', 'pointer-events-none');
                panel.classList.add('border-indigo-500', 'bg-indigo-50/30');
            } else {
                panel.classList.add('opacity-40', 'pointer-events-none');
                panel.classList.remove('border-indigo-500', 'bg-indigo-50/30');
            }
        }

        triggers.forEach(t => {
            t.addEventListener('change', () => updateAssetVisibility(t));
            updateAssetVisibility(t);
        });

        // MODIFY MODAL POPULATOR
        const modifyBtns = document.querySelectorAll('.btn-modify');
        const editModal = new bootstrap.Modal(document.getElementById('editBookModal'));
        
        modifyBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const book = JSON.parse(btn.getAttribute('data-book'));
                const author = btn.getAttribute('data-author');
                
                document.getElementById('edit_book_id').value = book.id;
                document.getElementById('edit_title').value = book.title;
                document.getElementById('edit_author_name').value = author;
                document.getElementById('edit_isbn').value = book.isbn;
                document.getElementById('edit_format_id').value = book.format_id;
                document.getElementById('edit_category_id').value = book.category_id;
                document.getElementById('edit_external_link').value = book.external_link || '';
                document.getElementById('edit_classification_code').value = book.classification_code || '';
                document.getElementById('edit_section_id').value = book.section_id || '';
                document.getElementById('edit_quantity').value = book.quantity;
                
                // Refresh visibility for the edit form
                updateAssetVisibility(document.getElementById('edit_format_id'));
                
                editModal.show();
            });
        });
    });
</script>

<?php include '../includes/footer.php'; ?>