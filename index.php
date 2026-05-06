<?php
include 'db.php';

// Search Logic
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);

    $stmt = $conn->prepare("SELECT * FROM chocolates 
        WHERE product_name LIKE ? 
        OR brand LIKE ? 
        OR category LIKE ? 
        OR supplier_name LIKE ?
        ORDER BY date_added DESC");

    $like = "%$search%";
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM chocolates ORDER BY date_added DESC");
}

$totalRecords = $result ? $result->num_rows : 0;

// Delete All
if (isset($_POST['delete_all'])) {
    $conn->query("TRUNCATE TABLE chocolates");
    header("Location: index.php?success=deleted");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>R & G Chocolate Inventory</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* BODY */
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f5f1eb;
}

/* CONTAINER */
.container {
    width: 100%;
    min-height: 100vh;
}

/* HEADER */
.header {
    position: relative;
    height: 250px;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    overflow: hidden;
}

.header-video {
    position: absolute;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.header-overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(45,23,15,0.7), rgba(0,0,0,0.6));
}

.header-content {
    position: relative;
    text-align: center;
    z-index: 2;
}

.header h1 {
    font-size: 3rem;
}

.header p {
    margin-top: 10px;
}

/* ABOUT BUTTON - UPPER RIGHT */
.about-btn {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 50px;
    padding: 12px 20px;
    color: white;
    font-weight: 600;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    z-index: 10;
}

.about-btn:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* CONTENT */
.content {
    max-width: 1400px;
    margin: auto;
    padding: 40px;
}

/* FIXED PERFECT BIG SEARCH BAR */
.search-wrapper {
    position: relative;
    flex: 3;
    min-width: 450px;
    margin-right: 20px;
}

.search-form {
    position: relative;
    width: 100%;
}

.search-input {
    width: 100%;
    height: 65px;
    padding: 0 80px 0 25px !important;
    font-size: 18px;
    border: 3px solid #e0e0e0;
    border-radius: 40px;
    background: white;
    outline: none;
    transition: all 0.4s ease;
    font-weight: 500;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    box-sizing: border-box;
}

.search-input:focus {
    border-color: #ff9800;
    box-shadow: 0 12px 40px rgba(255,152,0,0.25);
    transform: translateY(-3px);
}

.search-input::placeholder {
    color: #888;
    font-weight: 500;
    font-size: 18px;
}

.search-button {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 48px;
    height: 48px;
    border: none;
    border-radius: 50%;
    background: linear-gradient(135deg, #ff9800, #f57c00);
    color: white;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(255,152,0,0.4);
    transition: all 0.3s ease;
    z-index: 5;
}

.search-button:hover {
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 6px 20px rgba(255,152,0,0.5);
}

.search-button:active {
    transform: translateY(-48%) scale(0.95);
}

/* BUTTONS */
.btn {
    position: relative;
    padding: 15px 28px;
    border-radius: 30px;
    border: none;
    cursor: pointer;
    color: white;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 15px;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    min-width: 140px;
    justify-content: center;
}

.btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.5s;
}

.btn:hover::before {
    left: 100%;
}

.btn:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 12px 30px rgba(0,0,0,0.3);
}

.btn:active {
    transform: translateY(-1px) scale(1.02);
}

.btn-add { background: linear-gradient(135deg, #ff9800, #f57c00); }
.btn-primary { background: linear-gradient(135deg, #2196f3, #1976d2); }
.btn-danger { background: linear-gradient(135deg, #e53935, #c62828); }
.btn-success { background: linear-gradient(135deg, #43a047, #2e7d32); }

/* CONTROLS */
.controls {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 30px;
    align-items: center;
}

@media (max-width: 1200px) {
    .search-wrapper {
        flex: 1;
        min-width: 350px;
        margin-right: 0;
        margin-bottom: 15px;
    }
}

@media (max-width: 768px) {
    .controls {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-wrapper {
        min-width: 100%;
        margin-right: 0;
        margin-bottom: 15px;
    }
    
    .search-input {
        height: 60px;
        padding: 0 75px 0 20px !important;
        font-size: 16px;
    }
    
    .about-btn {
        top: 15px;
        right: 15px;
        padding: 10px 16px;
        font-size: 13px;
    }
}

/* TABLE & OTHER STYLES */
.table-wrapper {
    overflow-x: auto;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 15px;
    overflow: hidden;
}

th {
    background: linear-gradient(135deg, #6d4c41, #5d4037);
    color: white;
    padding: 18px;
    font-weight: 600;
}

td {
    padding: 18px;
    border-bottom: 1px solid #eee;
}

tr:hover { background: #f9f6f3; }

.product-img {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    object-fit: cover;
}

.alert {
    background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
    padding: 20px 25px;
    margin-bottom: 25px;
    border-radius: 15px;
    border-left: 6px solid #43a047;
    animation: slideIn 0.5s ease;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(-30px); }
    to { opacity: 1; transform: translateX(0); }
}

.no-data {
    text-align: center;
    padding: 60px 40px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.category-badge, .qty-badge {
    padding: 6px 16px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 13px;
}

.category-badge {
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    color: #1976d2;
}

.qty-badge {
    background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
    color: #2e7d32;
}

/* ABOUT MODAL */
.about-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    z-index: 1000;
    backdrop-filter: blur(5px);
}

.modal-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 40px;
    border-radius: 20px;
    max-width: 500px;
    width: 90%;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translate(-50%, -50%) scale(0.8);
    }
    to {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }
}

.close-modal {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    color: #666;
    transition: color 0.3s ease;
}

.close-modal:hover {
    color: #ff9800;
}
</style>
</head>

<body>

<div class="container">

<!-- HEADER -->
<div class="header">
    <video autoplay muted loop class="header-video">
        <source src="uploads/ssstik.io_@maximumraw_1776216849081.mp4">
    </video>
    <div class="header-overlay"></div>

    <!-- ABOUT BUTTON UPPER RIGHT -->
    <a href="#" class="about-btn" onclick="openAbout()">
        <i class="fas fa-info-circle"></i> About
    </a>

    <div class="header-content">
        <h1>🍫 R & G Chocolate Inventory</h1>
        <p>Total Items: <?= $totalRecords ?></p>
    </div>
</div>

<div class="content">

<?php if (isset($_GET['success'])): ?>
<div class="alert">
    <i class="fas fa-check-circle" style="font-size: 24px; margin-right: 10px;"></i>
    Action successful! 🎉
</div>
<?php endif; ?>

<!-- CONTROLS -->
<div class="controls">

<!-- PERFECT FIXED SEARCH BAR -->
<div class="search-wrapper">
    <form method="GET" class="search-form">
        <input type="text" 
               name="search" 
               class="search-input"
               placeholder="🔍 Search by name, brand, category, supplier..." 
               value="<?= htmlspecialchars($search) ?>"
               autocomplete="off">
        <button type="submit" class="search-button" title="Search">
            <i class="fas fa-search"></i>
        </button>
    </form>
</div>

<a href="create.php" class="btn btn-add">
    <i class="fas fa-plus"></i> Add New
</a>

<?php if ($totalRecords > 0): ?>
<form method="POST" style="display: contents;">
    <button type="submit" name="delete_all" class="btn btn-danger" 
            onclick="return confirm('⚠️ Delete ALL <?= $totalRecords ?> items? This action cannot be undone!')">
        <i class="fas fa-trash-alt"></i> Delete All
    </button>
</form>
<?php endif; ?>

<?php if ($search): ?>
<a href="index.php" class="btn btn-success">
    <i class="fas fa-sync-alt"></i> Reset
</a>
<?php endif; ?>

</div>

<!-- TABLE CONTENT (same as before) -->
<?php if ($totalRecords > 0): ?>
<div class="table-wrapper">
<table>
<thead>
<tr>
<th><i class="fas fa-image"></i></th>
<th>ID</th>
<th>Name</th>
<th>Brand</th>
<th>Category</th>
<th>Price</th>
<th>Expiry</th>
<th>Supplier</th>
<th>Qty</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td>
<?php
$imgStmt = $conn->prepare("SELECT image FROM chocolate_images WHERE chocolate_id=? LIMIT 1");
$imgStmt->bind_param("i", $row['id']);
$imgStmt->execute();
$img = $imgStmt->get_result()->fetch_assoc();
?>
<?php if ($img): ?>
<img src="uploads/<?= htmlspecialchars($img['image']) ?>" class="product-img" alt="Product">
<?php else: ?>
<span style="color: #999; font-size: 12px;">No Image</span>
<?php endif; ?>
</td>
<td><strong>#<?= $row['id'] ?></strong></td>
<td><strong><?= htmlspecialchars($row['product_name']) ?></strong></td>
<td><?= htmlspecialchars($row['brand']) ?></td>
<td><span class="category-badge"><?= htmlspecialchars($row['category']) ?></span></td>
<td><strong>₱<?= number_format($row['price'],2) ?></strong></td>
<td><?= date('M j, Y', strtotime($row['expiration_date'])) ?></td>
<td><?= htmlspecialchars($row['supplier_name']) ?></td>
<td><span class="qty-badge"><?= $row['quantity'] ?></span></td>
<td>
    <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-primary" style="padding: 10px 18px; font-size: 13px; min-width: auto;">
        <i class="fas fa-edit"></i>
    </a>
    <a href="delete.php?id=<?= $row['id'] ?>" 
       class="btn btn-danger" 
       style="padding: 10px 18px; font-size: 13px; min-width: auto;"
       onclick="return confirm('🗑️ Delete <?= htmlspecialchars($row['product_name']) ?>?')">
        <i class="fas fa-trash"></i>
    </a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<?php else: ?>
<div class="no-data">
    <i class="fas fa-inbox" style="font-size: 5rem; color: #ddd; margin-bottom: 25px;"></i>
    <h3>No chocolates found</h3>
    <p style="color: #666; margin-bottom: 30px;">Try using the search above or add your first chocolate!</p>
    <a href="create.php" class="btn btn-add" style="padding: 18px 40px; font-size: 18px;">
        <i class="fas fa-plus"></i> Add First Chocolate
    </a>
</div>
<?php endif; ?>

</div>
</div>

<!-- ABOUT MODAL -->
<div id="aboutModal" class="about-modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeAbout()">&times;</span>
        <div style="margin-bottom: 20px;">
            <i class="fas fa-chocolate-bar" style="font-size: 4rem; color: #ff9800;"></i>
        </div>
        <h2>R & G Chocolate Inventory</h2>
        <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">
            Professional inventory management system for R & G Chocolate business. 
            Track products, manage stock, monitor expiry dates, and more!
        </p>
        <div style="background: #f5f5f5; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
            <h4><i class="fas fa-rocket"></i> Features:</h4>
            <ul style="text-align: left; color: #555;