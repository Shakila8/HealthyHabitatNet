<?php
ob_start();
$page_title = "Manage Areas";
include('config.php');

// Handle success message (e.g., from add, edit, or delete operations)
$message = $_GET['message'] ?? '';

// Fetch all areas
$query = "SELECT * FROM Areas";
$result = $conn->query($query);
?>
<h2>Manage Areas</h2>
<?php if ($message): ?>
<div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<a href="add_area.php" class="btn btn-success mb-4">Add New Area</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td>
                <a href="edit_area.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="delete_area.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>"> <!-- Hidden ID -->
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this area?')">Delete</button>
                </form>
            </td>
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