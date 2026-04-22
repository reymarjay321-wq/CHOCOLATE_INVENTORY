<?php
include 'db.php';

$error = "";

if (isset($_POST['submit'])) {

    $product_name = trim($_POST['product_name']);
    $brand = trim($_POST['brand']);
    $category = trim($_POST['category']);
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];
    $expiration_date = !empty($_POST['expiration_date']) ? $_POST['expiration_date'] : null;
    $manufacturer = trim($_POST['manufacturer']);
    $supplier_name = trim($_POST['supplier_name']);

    if (empty($product_name)) {
        $error = "Product name is required!";
    } else {

        // INSERT PRODUCT
        $stmt = $conn->prepare("INSERT INTO chocolates 
        (product_name, brand, category, quantity, price, expiration_date, manufacturer, supplier_name)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "sssidsss",
            $product_name,
            $brand,
            $category,
            $quantity,
            $price,
            $expiration_date,
            $manufacturer,
            $supplier_name
        );

        if ($stmt->execute()) {

            // =========================
            // ✅ IMAGE INSERT (FIXED)
            // =========================

            $product_id = $conn->insert_id;

            if (!$product_id) {
                die("ERROR: No product ID generated");
            }

            if (!empty($_FILES['images']['name'][0])) {

                $targetDir = "uploads/";

                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                foreach ($_FILES['images']['name'] as $key => $name) {

                    $tmp = $_FILES['images']['tmp_name'][$key];

                    if (!file_exists($tmp)) continue;

                    $newName = time() . "_" . uniqid() . "_" . basename($name);

                    if (move_uploaded_file($tmp, $targetDir . $newName)) {

                        $stmtImg = $conn->prepare("
                            INSERT INTO chocolate_images (chocolate_id, image)
                            VALUES (?, ?)
                        ");

                        $stmtImg->bind_param("is", $product_id, $newName);
                        $stmtImg->execute();
                    }
                }
            }

            header("Location: index.php?added=1");
            exit();

        } else {
            $error = "Insert failed!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Chocolate</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f5f1eb;
    margin: 0;
}

.container {
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    overflow: hidden;
}

.header {
    background: linear-gradient(135deg, #4e342e, #8d6e63);
    color: #fff;
    padding: 20px;
    text-align: center;
}

.content {
    padding: 30px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.full {
    grid-column: span 2;
}

input, select {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #ccc;
}

.btn {
    padding: 12px 18px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: #6d4c41;
    color: #fff;
}

.btn-secondary {
    background: #ccc;
}

.alert {
    background: #f8d7da;
    color: #721c24;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 8px;
}
</style>

</head>
<body>

<div class="container">

<div class="header">
    <h2>🍫 Add New Chocolate</h2>
</div>

<div class="content">

<?php if (!empty($error)): ?>
<div class="alert"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<div class="form-grid">

<div class="full">
<label>Product Name</label>
<input type="text" name="product_name" required>
</div>

<div>
<label>Brand</label>
<input type="text" name="brand">
</div>

<div>
<label>Category</label>
<select name="category" required>
    <option value="">Select</option>
    <option value="Milk Chocolate">Milk Chocolate</option>
    <option value="Dark Chocolate">Dark Chocolate</option>
    <option value="White Chocolate">White Chocolate</option>
</select>
</div>

<div>
<label>Quantity</label>
<input type="number" name="quantity" required>
</div>

<div>
<label>Price</label>
<input type="number" step="0.01" name="price" required>
</div>

<div>
<label>Expiration Date</label>
<input type="date" name="expiration_date">
</div>

<div class="full">
<label>Manufacturer</label>
<input type="text" name="manufacturer">
</div>

<div class="full">
<label>Supplier</label>
<input type="text" name="supplier_name">
</div>

<div class="full">
<label>Images</label>
<input type="file" name="images[]" multiple accept="image/*">
</div>

</div>

<br>

<button type="submit" name="submit" class="btn btn-primary">
Add Chocolate
</button>

<a href="index.php" class="btn btn-secondary">Cancel</a>

</form>

</div>
</div>

</body>
</html>