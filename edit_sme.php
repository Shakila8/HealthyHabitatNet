<?php
$page_title = "Edit SME";
ob_start();
include('config.php');

// Validate ID passed via GET parameter
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Redirect to index page if ID is invalid
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $contact_email = $_POST['contact_email'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE Business SET name = ?, contact_email = ?, description = ? WHERE business_id = ?");
    $stmt->bind_param("sssi", $name, $contact_email, $description, $id);

    if ($stmt->execute()) {
        header("Location: sme_manage.php?message=SME updated successfully!");
    } else {
        echo "Error updating product: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}

$query = "SELECT * FROM Business WHERE business_id = $id";
$result = $conn->query($query);
$sme = $result->fetch_assoc();
?>
<h2>Edit SME</h2>
<form method="POST">
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" id="name" name="name" class="form-control" value="<?php echo $sme['name']; ?>" required>
    </div>
    <div class="mb-3">
        <label for="contact_email" class="form-label">Email</label>
        <input type="email" id="contact_email" name="contact_email" class="form-control" value="<?php echo $sme['contact_email']; ?>" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" class="form-control" required><?php echo $sme['description']; ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update SME</button>
    <a href="sme_manage.php" class="btn btn-secondary">Cancel</a>

</form>

<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>