<?php
include('config.php');
ob_start();

$product_id = $_POST['product_id'] ?? null;

if (!$product_id) {
    die("Invalid product ID.");
}

// Fetch the image path to delete the file
$stmt = $conn->prepare("SELECT image FROM Product WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$stmt->bind_result($image_path);
$stmt->fetch();
$stmt->close();

if ($image_path && file_exists($image_path)) {
    unlink($image_path); // Delete the image file
}

// Delete the product from the database
$stmt = $conn->prepare("DELETE FROM Product WHERE product_id = ?");
$stmt->bind_param("i", $product_id);

if ($stmt->execute()) {
    header("Location: products_manage.php?message=Product deleted successfully!");
} else {
    echo "Error deleting product: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>
