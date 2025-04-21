<?php
session_start();
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'], $_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        // Query the users table
        $query = "SELECT id, name, role, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Initialize session variables
                $_SESSION['logged_in'] = true;
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

               // If the user is a Resident, fetch the corresponding resident_id using email
if ($user['role'] === 'Resident') {
    $resident_query = "SELECT id FROM residents WHERE email = ?";
    $resident_stmt = $conn->prepare($resident_query);
    $resident_stmt->bind_param("s", $email); // Use the email from the login form
    $resident_stmt->execute();
    $resident_result = $resident_stmt->get_result();

    if ($resident_result->num_rows === 1) {
        $resident = $resident_result->fetch_assoc();
        $_SESSION['resident_id'] = $resident['id']; // Store resident_id
    } else {
        $error = "Resident details not found.";
        $resident_stmt->close();
        $stmt->close();
        exit;
    }

    $resident_stmt->close();
}


                // Redirect based on role
                if ($user['role'] === 'Admin') {
                    header("Location: admin_dashboard.php");
                } else { // Resident
 // Redirect back to the stored URL
 $redirect_url = $_SESSION['redirect_url'] ?? 'index.php'; // Default to index page
 header("Location: $redirect_url");
                 }
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Account not found.";
        }

        $stmt->close();
    } else {
        $error = "Please fill in all fields.";
    }
}





// Check if the user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$user_name = $_SESSION['user_name'] ?? null;

// Handle filtering
$type = $_GET['type'] ?? 'all';
$filter_query = $type !== 'all' ? "AND type = '$type'" : "";

// Handle sorting
$sort = $_GET['sort'] ?? 'default';
$sort_query = "";
if ($sort === 'price_asc') {
    $sort_query = "ORDER BY price ASC";
} elseif ($sort === 'price_desc') {
    $sort_query = "ORDER BY price DESC";
}



// Pagination setup
$limit = 8; // Products per page
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Fetch total products for pagination
$total_query = "SELECT COUNT(*) AS total FROM product WHERE available = '1' $filter_query";
$total_result = $conn->query($total_query);
$total_products = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_products / $limit);


// Fetch products with filters and sorting
$query = "
    SELECT p.*, 
           IFNULL(SUM(v.vote_value = 'Yes'), 0) AS yes_votes, 
           IFNULL(SUM(v.vote_value = 'No'), 0) AS no_votes
    FROM product p
    LEFT JOIN vote v ON p.product_id = v.product_id
    WHERE p.available = '1' $filter_query
    GROUP BY p.product_id
    $sort_query
    LIMIT $limit OFFSET $offset";
$result = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthy Habitat Network - Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <style>
    body {
        background-color: #f8f9fa;
    }

    .header,
    .footer {
        background-color: #343a40;
        color: white;
        padding: 10px 20px;
        text-align: center;

    }

    .header .user-info {
        margin-right: 10px;
    }

    .banner {
        text-align: center;
        padding: 50px;
        background: linear-gradient(to right, #6a11cb, #2575fc);
        color: white;
    }

    .filter-bar {
        padding: 15px;
        background-color: #ffffff;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .filter-bar .form-label {
        font-weight: bold;
        margin-bottom: 5px;
    }


    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .product-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
    }

    .product-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .product-card-body {
        padding: 15px;
    }

    .pagination .page-item.active .page-link {
        background-color: #2575fc;
        color: white;
    }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header d-flex justify-content-between align-items-center">
        <div>
            <a href="index.php" class="d-flex align-items-center text-decoration-none text-white">
                <img src="logo.jpg" alt="Healthy Habitat Network Logo" style="height: 40px;">
                <span>Healthy Habitat Network</span>
            </a>
        </div>
        <div>
            <?php if ($is_logged_in): ?>
            <span class="user-info">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
            <?php else: ?>
            <a href="#" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Banner Section -->
    <div class="banner">
        <h1>Welcome to Healthy Habitat Network</h1>
        <p>Discover unique products and services that inspire healthy living!</p>
    </div>

    <!-- Filter Bar -->
    <div class="container-fluid filter-bar p-3" style="max-width: 900px;">
        <form method="GET" action="index.php" class="row g-2 align-items-center">
            <div class=" col-md-5">
                <label for="type" class="form-label">Filter by Type:</label>
                <select name="type" id="type" class="form-select">
                    <option value="all" <?php echo $type === 'all' ? 'selected' : ''; ?>>All</option>
                    <option value="Product" <?php echo $type === 'Product' ? 'selected' : ''; ?>>Products</option>
                    <option value="Service" <?php echo $type === 'Service' ? 'selected' : ''; ?>>Services</option>
                </select>
            </div>
            <div class="col-md-5">
                <label for="sort" class="form-label">Sort by Price:</label>
                <select name="sort" id="sort" class="form-select">
                    <option value="default" <?php echo $sort === 'default' ? 'selected' : ''; ?>>Default</option>
                    <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High
                    </option>
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High to
                        Low</option>
                </select>
            </div>
            <div class="col-md-2"> 
                <button type="submit" class="btn btn-primary mt-4">Apply</button> 
            <a href="index.php" class="btn btn-secondary mt-4">Clear</a> <!-- Clear filters --> </div>
        </form>
    </div>



    <!-- Product Grid -->
    <div class="container">
        <div class="product-grid">
            <?php while ($item = $result->fetch_assoc()): ?>
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($item['image']); ?>"
                    alt="<?php echo htmlspecialchars($item['name']); ?>">
                <div class="product-card-body">
                    <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                    <p>Price: £<?php echo htmlspecialchars($item['price']); ?></p>
                    <p>Category: <?php echo htmlspecialchars($item['price_category']); ?></p>
                    <a href="view_product.php?product_id=<?php echo $item['product_id']; ?>"
                        class="btn btn-primary w-100">View Details</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>


    <!-- Pagination -->
    <div class="container d-flex justify-content-center mt-4">
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                    <a class="page-link"
                        href="index.php?page=<?php echo $i; ?>&type=<?php echo $type; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>© 2025 Healthy Habitat Network. All rights reserved.</p>
    </div>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Display error message -->
                    <?php if (isset($error)) { ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php } ?>
                    <form method="POST" action="index.php">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <p class="text-center mt-3">Don't have an account?
                        <a href="register_resident.php">Register as Resident</a>
                    </p>
                </div>
            </div>
        </div>
    </div>


    <script>
    function voteProduct(productId, voteValue) {
        fetch('vote_product.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    product_id: productId,
                    vote_value: voteValue
                }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.message);
                    location.reload(); // Reload to update vote counts
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while voting. Please try again.');
            });
    }
    </script>