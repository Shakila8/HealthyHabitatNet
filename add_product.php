<?php
include('config.php');

ob_start();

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
    $image_path = null;

    // Handle image upload
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $image_name = basename($_FILES["image"]["name"]);
        $image_tmp = $_FILES["image"]["tmp_name"];
        $image_path = "uploads/" . uniqid() . "_" . $image_name;

        if (!move_uploaded_file($image_tmp, $image_path)) {
            die("Error uploading the image.");
        }
    }

    $stmt = $conn->prepare("INSERT INTO Product (name, description, size_quantity, health_benefits, price_category, price, certifications, available, business_id, type, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssisss", $name, $description, $size_quantity, $health_benefits, $price_category, $price, $certifications, $available, $business_id, $type, $image_path);

    if ($stmt->execute()) {
        header("Location: products_manage.php?message=Product added successfully!");
    } else {
        echo "Error adding product: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>

<h2>Add Product</h2>
<form method="POST" enctype="multipart/form-data">
    <!-- Form fields -->
    <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
    <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
    <div class="mb-3"><label>Size/Quantity</label><input type="text" name="size_quantity" class="form-control"></div>
    <div class="mb-3"><label>Health Benefits</label><textarea name="health_benefits" class="form-control"></textarea>
    </div>
    <div class="mb-3"><label>Price (£)</label><input type="number" name="price" class="form-control" step="0.01"
            required></div>
    <div class="mb-3"><label>Price Category</label>
        <select name="price_category" class="form-control">
            <option value="Affordable">Affordable</option>
            <option value="Moderate">Moderate</option>
            <option value="Premium">Premium</option>
        </select>
    </div>
    <div class="mb-3"><label>Certifications</label><input type="text" name="certifications" class="form-control"></div>
    <div class="mb-3"><label>Available</label>
        <select name="available" class="form-control">
            <option value="1">Yes</option>
            <option value="0">No</option>
        </select>
    </div>
    <div class="mb-3"><label>Business</label>
        <select name="business_id" class="form-control">
            <?php
                    $businesses = $conn->query("SELECT * FROM Business");
                    while ($business = $businesses->fetch_assoc()) {
                        echo "<option value='" . $business['business_id'] . "'>" . $business['name'] . "</option>";
                    }
                    ?>
        </select>
    </div>
    <div class="mb-3"><label>Type</label>
        <select name="type" class="form-control">
            <option value="Product">Product</option>
            <option value="Service">Service</option>
        </select>
    </div>
    <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
    <button type="submit" class="btn btn-success">Add Product</button>
    <a href="products_manage.php" class="btn btn-secondary">Cancel</a>
</form>
</div>


<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>