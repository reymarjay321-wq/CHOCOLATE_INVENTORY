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

/* BODY FULL WIDTH */
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f5f1eb;
}

/* FULL SCREEN CONTAINER */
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
}

.header h1 {
    font-size: 3rem;
}

.header p {
    margin-top: 10px;
}

/* CONTENT CENTERED */
.content {
    max-width: 1400px;
    margin: auto;
    padding: 40px;
}

/* CONTROLS */
.controls {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.search-input {
    flex: 1;
    padding: 12px 20px;
    border-radius: 30px;
    border: 1px solid #ddd;
}

/* BUTTONS */
.btn {
    padding: 10px 20px;
    border-radius: 30px;
    border: none;
    cursor: pointer;
    color: white;
}

.btn-add { background: #ff9800; }
.btn-primary { background: #2196f3; }
.btn-danger { background: #e53935; }
.btn-success { background: #43a047; }

/* TABLE */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #6d4c41;
    color: white;
    padding: 15px;
}

td {
    padding: 15px;
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f9f6f3;
}

/* IMAGE */
.product-img {
    width: 50px;
    height: 50px;
    border-radius: 8px;
}

/* ALERT */
.alert {
    background: #e8f5e9;
    padding: 15px;
    margin-bottom: 20px;
}

/* EMPTY */
.no-data {
    text-align: center;
    padding: 50px;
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

    <div class="header-content">
        <h1>🍫 R & G Chocolate Inventory</h1>
        <p>Total Items: <?= $totalRecords ?></p>
    </div>
</div>

<div class="content">

<?php if (isset($_GET['success'])): ?>
<div class="alert">Action successful!</div>
<?php endif; ?>

<!-- CONTROLS -->
<div class="controls">

<form method="GET" style="flex:1;">
    <input type="text" name="search" class="search-input"
        placeholder="Search chocolates..."
        value="<?= htmlspecialchars($search) ?>">
</form>

<a href="create.php" class="btn btn-add">Add</a>

<?php if ($totalRecords > 0): ?>
<form method="POST">
    <button name="delete_all" class="btn btn-danger">Delete All</button>
</form>
<?php endif; ?>

<?php if ($search): ?>
<a href="index.php" class="btn btn-success">Reset</a>
<?php endif; ?>

</div>

<!-- TABLE -->
<?php if ($totalRecords > 0): ?>
<div class="table-wrapper">
<table>
<thead>
<tr>
<th>Photos</th>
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
<img src="uploads/<?= htmlspecialchars($img['image']) ?>" class="product-img">
<?php else: ?>
No Image
<?php endif; ?>
</td>

<td>#<?= $row['id'] ?></td>
<td><strong><?= htmlspecialchars($row['product_name']) ?></strong></td>
<td><?= htmlspecialchars($row['brand']) ?></td>
<td><?= htmlspecialchars($row['category']) ?></td>
<td>₱<?= number_format($row['price'],2) ?></td>
<td><?= $row['expiration_date'] ?></td>
<td><?= htmlspecialchars($row['supplier_name']) ?></td>
<td><?= $row['quantity'] ?></td>

<td>
<a href="update.php?id=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
<a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger">Delete</a>
</td>

</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<?php else: ?>
<div class="no-data">
<h3>No inventory found</h3>
</div>
<?php endif; ?>

</div>
</div>

</body>
</html>