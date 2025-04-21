<?php
$page_title = "Manage SMEs";
ob_start();
include('config.php');
// Handle success message (e.g., from add, edit, or delete operations)
$message = $_GET['message'] ?? '';

// Fetch all SMEs
$query = "SELECT * FROM Business";
$result = $conn->query($query);
?>

<h2>SME Management</h2>

<?php if ($message): ?>
<div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<!-- Add Product Button -->
<a href="add_sme.php" class="btn btn-success mb-4">Add New SME</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['contact_email']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td>
                <a href="edit_sme.php?id=<?php echo $row['business_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="delete_sme.php" style="display:inline;">
                    <input type="hidden" name="sme_id" value="<?php echo $row['business_id']; ?>"> <!-- Hidden ID -->
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure you want to delete this SME?')">Delete</button>
                </form>

        </tr>
        <?php } ?>
    </tbody>
</table>



<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>