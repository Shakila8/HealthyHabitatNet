<?php
include('config.php');

ob_start();
// Validate ID passed via GET parameter
if (!isset($_GET['product_id']) || !is_numeric($_GET['product_id'])) {
    // Redirect to index page if ID is invalid
    header("Location: index.php");
    exit;
}

$product_id = $_GET['product_id'] ?? null;
if (!$product_id) {
    die("Invalid product ID.");
}

$stmt = $conn->prepare("SELECT * FROM Product WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $description = $_POST["description"];
    $size_quantity = $_POST["size_quantity"];
    $health_benefits = $_POST["health_benefits"];
    $price_category = $_POST["price_category"];
    $price = $_POST["price"];
    $certifications = $_POST["certifications"];
    $available = $_POST["available"];
    $business_id = $_POST["business_id"];
    $type = $_POST["type"];

    // Handle image upload
    $image_path = $product['image'];
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $image_name = basename($_FILES["image"]["name"]);
        $image_tmp = $_FILES["image"]["tmp_name"];
        $image_path = "uploads/" . uniqid() . "_" . $image_name;

        if (move_uploaded_file($image_tmp, $image_path)) {
            if (file_exists($product['image'])) {
                unlink($product['image']); // Delete old image
            }
        }
    }

    $stmt = $conn->prepare("UPDATE Product SET name=?, description=?, size_quantity=?, health_benefits=?, price_category=?, price=?, certifications=?, available=?, business_id=?, type=?, image=? WHERE product_id=?");
    $stmt->bind_param("sssssssisssi", $name, $description, $size_quantity, $health_benefits, $price_category, $price, $certifications, $available, $business_id, $type, $image_path, $product_id);

    if ($stmt->execute()) {
        header("Location: products_manage.php?message=Product updated successfully!");
    } else {
        echo "Error updating product: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>


<h2>Edit Product</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
    <div class="mb-3"><label>Name</label><input type="text" name="name" value="<?= $product['name'] ?>"
            class="form-control" required></div>
    <div class="mb-3"><label>Description</label><textarea name="description"
            class="form-control"><?= $product['description'] ?></textarea></div>
    <div class="mb-3"><label>Size/Quantity</label><input type="text" name="size_quantity"
            value="<?= $product['size_quantity'] ?>" class="form-control"></div>
    <div class="mb-3"><label>Health Benefits</label><textarea name="health_benefits"
            class="form-control"><?= $product['health_benefits'] ?></textarea></div>
    <div class="mb-3"><label>Price (£)</label><input type="number" name="price" value="<?= $product['price'] ?>"
            class="form-control" step="0.01" required></div>
    <div class="mb-3"><label>Price Category</label>
        <select name="price_category" class="form-control">
            <option value="Affordable" <?= $product['price_category'] == 'Affordable' ? 'selected' : '' ?>>Affordable
            </option>
            <option value="Moderate" <?= $product['price_category'] == 'Moderate' ? 'selected' : '' ?>>Moderate</option>
            <option value="Premium" <?= $product['price_category'] == 'Premium' ? 'selected' : '' ?>>Premium</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Certifications</label>
        <input type="text" name="certifications" value="<?= htmlspecialchars($product['certifications']) ?>"
            class="form-control">
    </div>
    <div class="mb-3">
        <label>Available</label>
        <select name="available" class="form-control">
            <option value="1" <?= $product['available'] == 1 ? 'selected' : '' ?>>Yes</option>
            <option value="0" <?= $product['available'] == 0 ? 'selected' : '' ?>>No</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Business</label>
        <select name="business_id" class="form-control">
            <?php
                    $businesses = $conn->query("SELECT * FROM Business");
                    while ($business = $businesses->fetch_assoc()) {
                        $selected = $product['business_id'] == $business['business_id'] ? 'selected' : '';
                        echo "<option value='" . $business['business_id'] . "' $selected>" . $business['name'] . "</option>";
                    }
                    ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Type</label>
        <select name="type" class="form-control">
            <option value="Product" <?= $product['type'] == 'Product' ? 'selected' : '' ?>>Product</option>
            <option value="Service" <?= $product['type'] == 'Service' ? 'selected' : '' ?>>Service</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Image</label><br>
        <?php if ($product['image']): ?>
        <img src="<?= htmlspecialchars( $product['image']) ?>" alt="Current Image"
            style="max-width: 150px; height: auto;"><br>
        <?php endif; ?>
        <input type="file" name="image" class="form-control">
        <small class="text-muted">Max file size: 2MB. Accepted formats: JPG, PNG.</small>
    </div>
    <button type="submit" class="btn btn-primary">Update Product</button>
    <a href="products_manage.php" class="btn btn-secondary">Cancel</a>
</form>
</div>


<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>