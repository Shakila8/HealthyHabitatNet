<?php
include('config.php');

// Ensure ID is passed via GET and is valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['message'] = "Invalid area ID.";
    header("Location: manage_areas.php");
    exit;
}

$area_id = intval($_GET['id']);

// Fetch the area details
$stmt = $conn->prepare("SELECT * FROM areas WHERE id = ?");
$stmt->bind_param("i", $area_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['message'] = "Area not found.";
    header("Location: manage_areas.php");
    exit;
}

$area = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']); // Get the new name

    // Validate the name
    if (empty($name)) {
        $_SESSION['message'] = "Area name cannot be empty.";
        header("Location: edit_area.php?id=$area_id");
        exit;
    }

    // Update the area name
    $update_stmt = $conn->prepare("UPDATE areas SET name = ? WHERE id = ?");
    $update_stmt->bind_param("si", $name, $area_id);

    if ($update_stmt->execute()) {
        header("Location: manage_areas.php?message=Area updated successfully!");        
    } else {
        echo "Error updating area: " . $update_stmt->error;
    }

    $update_stmt->close();
}
?>
<h2>Edit Area</h2>
<form method="POST">
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($area['name']); ?>" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Save Changes</button>
    <a href="manage_areas.php" class="btn btn-secondary">Cancel</a>
</form>

<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>