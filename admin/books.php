<?php
session_start();
if(!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'librarian')) {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';

// Logic for adding a book
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $author_id = $_POST['author_id'];
    $category_id = $_POST['category_id'];
    $isbn = $_POST['isbn'];
    $qty = $_POST['quantity'];
    
    $stmt = $pdo->prepare("INSERT INTO books (title, author_id, category_id, isbn, quantity, available) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $author_id, $category_id, $isbn, $qty, $qty]);
    logActivity($pdo, $_SESSION['user_id'], 'Book Added', "Added title: $title");
}

$authors = $pdo->query("SELECT * FROM authors ORDER BY name ASC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

include '../includes/header.php';
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Library Catalog</h2>
        <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#addBookModal">+ Register New Book</button>
    </div>

    <div class="row row-cols-1 row-cols-md-3 row-cols-xl-4 g-4">
        <?php
        $books = $pdo->query("SELECT b.*, a.name as author_name, c.name as cat_name 
                              FROM books b 
                              LEFT JOIN authors a ON b.author_id = a.id 
                              LEFT JOIN categories c ON b.category_id = c.id 
                              ORDER BY b.created_at DESC")->fetchAll();
        foreach($books as $b):
        ?>
        <div class="col">
            <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-4">
                <div class="position-relative" style="height: 250px; overflow: hidden;">
                    <?php if($b['cover_image']): ?>
                        <img src="../<?php echo $b['cover_image']; ?>" class="w-100 h-100" style="object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-primary text-white h-100 d-flex flex-column align-items-center justify-content-center p-4">
                            <span class="h1 mb-0">📖</span>
                        </div>
                    <?php endif; ?>
                    <div class="position-absolute top-0 start-0 m-3">
                        <div class="small opacity-75 text-white bg-dark bg-opacity-50 px-2 py-1 rounded"><?php echo $b['isbn']; ?></div>
                    </div>
                </div>
                <div class="card-body">
                    <h6 class="card-title fw-bold text-truncate mb-1"><?php echo $b['title']; ?></h6>
                    <p class="card-text text-muted smallest mb-2">By <?php echo $b['author_name'] ?? 'Unknown Author'; ?></p>
                    <div class="badge bg-light text-dark mb-3 small"><?php echo $b['cat_name'] ?? 'General'; ?></div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <span class="small fw-bold <?php echo $b['available'] > 0 ? 'text-success' : 'text-danger'; ?>">
                            <?php echo $b['available']; ?> / <?php echo $b['quantity']; ?> In Stock
                        </span>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-light">Edit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="modal fade" id="addBookModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 bg-primary text-white">
                <h5 class="fw-bold mb-0">New Catalog Entry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" class="p-4">
                <input type="hidden" name="add_book" value="1">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Book Title</label>
                    <input type="text" name="title" class="form-control rounded-3" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Author</label>
                        <select name="author_id" class="form-select rounded-3">
                            <?php foreach($authors as $a): ?>
                                <option value="<?php echo $a['id']; ?>"><?php echo $a['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Category</label>
                        <select name="category_id" class="form-select rounded-3">
                            <?php foreach($categories as $c): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-8">
                        <label class="form-label small fw-bold">ISBN Code</label>
                        <input type="text" name="isbn" class="form-control rounded-3" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-bold">Stock Qty</label>
                        <input type="number" name="quantity" class="form-control rounded-3" value="1" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-3 mt-2 fw-bold rounded-3 shadow-sm">Save to Library</button>
            </form>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>