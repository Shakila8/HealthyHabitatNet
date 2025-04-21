<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sme_id'])) {
    $sme_id = intval($_POST['sme_id']);

    // Check if SME has linked products (optional based on your logic)
    $product_check_query = "SELECT COUNT(*) AS product_count FROM Product WHERE business_id = ?";
    $stmt = $conn->prepare($product_check_query);
    $stmt->bind_param("i", $sme_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row['product_count'] > 0) {
        header("Location: sme_manage.php?message=Cannot delete SME: This SME is associated with {$row['product_count']} product(s).");
    }

    // Proceed with deletion if no linked products exist
    $delete_query = "DELETE FROM Business WHERE business_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $sme_id);

    if ($stmt->execute()) {
        header("Location: sme_manage.php?message=SME deleted successfully!");
    } else {
        echo "Error deleting product: " . $stmt->error;
    }

    
    $stmt->close();
$conn->close();
}
?>
