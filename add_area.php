<?php
ob_start();
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];

    $stmt = $conn->prepare("INSERT INTO Areas (name) VALUES (?)");
    $stmt->bind_param("s", $name);

    if ($stmt->execute()) {
        header("Location: manage_areas.php?message=Area added successfully!");        
    } else {
        echo "Error adding area: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
<h2>Add New Area</h2>
<form method="POST">
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" id="name" name="name" class="form-control" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Add Area</button>
    <a href="manage_areas.php" class="btn btn-secondary">Cancel</a>
</form>

<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>