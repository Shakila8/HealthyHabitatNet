<?php
session_start();
$_SESSION['redirect_url'] = $_SERVER['REQUEST_URI']; // Save the current page URL
include('config.php');

// Check if product ID is provided
$product_id = $_GET['product_id'] ?? null;
if (!$product_id) {
    die("Invalid product ID.");
}

// Fetch product details along with vote counts
$query = "
    SELECT p.*, 
           IFNULL(SUM(v.vote_value = 'Yes'), 0) AS yes_votes, 
           IFNULL(SUM(v.vote_value = 'No'), 0) AS no_votes 
    FROM product p
    LEFT JOIN vote v ON p.product_id = v.product_id
    WHERE p.product_id = ?
    GROUP BY p.product_id";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    die("Product not found.");
}

// Check login status
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$resident_id = $_SESSION['resident_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? null;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Product Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        /* Ensure body is at least the height of the viewport */
        margin: 0;
    }

    .container {
        flex: 1;
        max-width: 1000px;
        margin: auto;
    }

    .footer {
        background-color: #343a40;
        color: white;
        text-align: center;
        padding: 10px 20px;
        margin-top: 20px;
    }

    .header {
        background-color: #343a40;
        color: white;
        padding: 10px 20px;
    }

    .header .user-info {
        font-weight: bold;
    }

    .product-details {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .product-image {
        flex: 1;
        max-width: 400px;
        margin-right: 20px;
    }

    .product-image img {
        width: 100%;
        border-radius: 10px;
    }

    .product-info {
        margin-left: 40px;
        flex: 2;
    }

    .product-info h1 {
        font-size: 32px;
        font-weight: bold;
        color: #343a40;
    }

    .product-info p {
        font-size: 16px;
        margin-bottom: 10px;
    }

    .votes {
        font-size: 18px;
        font-weight: bold;
    }

    .footer {
        text-align: center;
        margin-top: 20px;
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

    <!-- Product Details Section -->
    <div class="container mt-5">
        <div class="product-details">
            <!-- Product Image -->
            <div class="product-image">
                <img src="<?php echo htmlspecialchars($product['image']); ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>

            <!-- Product Info -->
            <div class="product-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p><strong>Description:</strong> <?php echo htmlspecialchars($product['description']); ?></p>
                <p><strong>Size/Quantity:</strong> <?php echo htmlspecialchars($product['size_quantity']); ?></p>
                <p><strong>Health Benefits:</strong> <?php echo htmlspecialchars($product['health_benefits']); ?></p>
                <p><strong>Certifications:</strong> <?php echo htmlspecialchars($product['certifications']); ?></p>
                <p><strong>Price:</strong> £<?php echo htmlspecialchars($product['price']); ?></p>
                <p class="votes">Interested: <?php echo $product['yes_votes']; ?> | Not Interested:
                    <?php echo $product['no_votes']; ?></p>



                <!-- Voting Buttons -->
                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && $_SESSION['user_role'] && $_SESSION['user_role'] === 'Resident'): ?>
                <button class="btn btn-success w-30 mb-3"
                    onclick="voteProduct(<?php echo $product_id; ?>, 'Yes')">Interested</button>
                <button class="btn btn-danger w-30 mb-3" onclick="voteProduct(<?php echo $product_id; ?>, 'No')"> Not
                    interested</button>
                <?php elseif (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Admin'): ?>
                <p class="text-muted">Voting is not available for admin users.</p>
                <?php else: ?>
                <button class="btn btn-primary w-30" data-bs-toggle="modal" data-bs-target="#loginModal">Vote</button>
                <?php endif; ?>
            </div>
        </div>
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

    <!-- JavaScript -->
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
                    location.reload(); // Reload page to update vote counts
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while processing your vote.');
            });
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>