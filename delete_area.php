<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $area_id = intval($_POST['id']);

    // Check if residents are linked to this area
    $resident_check_query = "SELECT COUNT(*) AS resident_count FROM Residents WHERE area_id = ?";
    $stmt = $conn->prepare($resident_check_query);
    $stmt->bind_param("i", $area_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row['resident_count'] > 0) {
        header("Location: manage_areas.php?message=Cannot delete area: {$row['resident_count']} resident(s) are associated with this area.");          
    }

    // If no residents are linked, proceed with deletion
    $delete_stmt = $conn->prepare("DELETE FROM Areas WHERE id = ?");
    $delete_stmt->bind_param("i", $area_id);

    if ($delete_stmt->execute()) {
        header("Location: manage_areas.php?message=Area deleted successfully!");        
    } else {
        echo "Error deleting product: " . $stmt->error;
    }

    $stmt->close();
$conn->close();
}
?>