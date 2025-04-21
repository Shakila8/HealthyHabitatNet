<?php
$page_title = "Add SME";
ob_start();
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $contact_email = $_POST['contact_email'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO Business (name, contact_email, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $contact_email, $description);

    if ($stmt->execute()) {
        header("Location: sme_manage.php?message=SME added successfully!");
    } else {
        echo "Error adding product: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
<h2>Add New SME</h2>
<form method="POST">
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" id="name" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="contact_email" class="form-label">Email</label>
        <input type="email" id="contact_email" name="contact_email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" class="form-control" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Add SME</button>
    <a href="sme_manage.php" class="btn btn-secondary">Cancel</a>
</form>

<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>