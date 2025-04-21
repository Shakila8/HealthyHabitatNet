<?php
$page_title = "Manage Products";
include('config.php');
ob_start();

// Handle success message (e.g., from add, edit, or delete operations)
$message = $_GET['message'] ?? '';

// Pagination settings
$itemsPerPage = 8; // Number of items per page
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1; // Current page number
$offset = ($currentPage - 1) * $itemsPerPage;

// Fetch total product count for pagination
$countQuery = "SELECT COUNT(*) AS total_products FROM Product";
$countResult = $conn->query($countQuery);
$totalProducts = $countResult->fetch_assoc()['total_products'];
$totalPages = ceil($totalProducts / $itemsPerPage);

// Build SQL query for fetching products with filters
$sql = "SELECT p.*, b.name AS business_name 
        FROM Product p 
        JOIN Business b ON p.business_id = b.business_id 
        WHERE 1=1";

if (isset($_GET["search"])) {
    $search = "%" . $conn->real_escape_string($_GET["search"]) . "%";
    $sql .= " AND p.name LIKE '$search'";
}
if (isset($_GET["min_price"]) && !empty($_GET["min_price"])) {
    $sql .= " AND p.price >= " . $conn->real_escape_string($_GET["min_price"]);
}
if (isset($_GET["max_price"]) && !empty($_GET["max_price"])) {
    $sql .= " AND p.price <= " . $conn->real_escape_string($_GET["max_price"]);
}

// Add pagination limits to the query
$sql .= " LIMIT $itemsPerPage OFFSET $offset";

$products = $conn->query($sql);

// Fetch businesses for dropdown in the Add/Edit forms
$businesses = $conn->query("SELECT * FROM Business");

// Close the database connection
$conn->close();
?>

<h2>Manage Products</h2>

<?php if ($message): ?>
<div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<!-- Filter Form -->
<form method="GET" action="products_manage.php" class="mb-4">
    <div class="row">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Search by Name"
                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <input type="number" name="min_price" class="form-control" placeholder="Min Price (£)"
                value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <input type="number" name="max_price" class="form-control" placeholder="Max Price (£)"
                value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="products_manage.php" class="btn btn-secondary">Clear</a>
        </div>
    </div>
</form>

<!-- Add Product Button -->
<a href="add_product.php" class="btn btn-success mb-4">Add New Product</a>

<!-- Products Table -->
<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Size/Quantity</th>
            <th>Health Benefits</th>
            <th>Price (£)</th>
            <th>Price Category</th>
            <th>Certifications</th>
            <th>Available</th>
            <th>Business</th>
            <th>Image</th>
            <th>Type</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($product = $products->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td><?= htmlspecialchars($product['description']) ?></td>
            <td><?= htmlspecialchars($product['size_quantity']) ?></td>
            <td><?= htmlspecialchars($product['health_benefits']) ?></td>
            <td>£<?= number_format($product['price'], 2) ?></td>
            <td><?= htmlspecialchars($product['price_category']) ?></td>
            <td><?= htmlspecialchars($product['certifications']) ?></td>
            <td><?= $product['available'] ? 'Yes' : 'No' ?></td>
            <td><?= htmlspecialchars($product['business_name']) ?></td>
            <td>
                <?php if ($product['image']): ?>
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="Product Image" style="width: 50px;">
                <?php else: ?>
                No image
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($product['type']) ?></td>
            <td style="display: flex; gap: 10px; justify-content: center; align-items: center; min-width: 70px;">
                <a href="edit_product.php?product_id=<?= $product['product_id'] ?>" class="btn btn-warning btn-sm" style="margin-bottom: 80px;">Edit</a>
                <form action="delete_product.php" method="POST" style="display: inline-block;">
                    <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm" style="margin-bottom: 80px;"
                        onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<!-- Pagination -->
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>&search=<?= htmlspecialchars($_GET['search'] ?? '') ?>&min_price=<?= htmlspecialchars($_GET['min_price'] ?? '') ?>&max_price=<?= htmlspecialchars($_GET['max_price'] ?? '') ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
    </ul>
</nav>

<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>
