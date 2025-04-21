<?php
// admin Layout Template
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: index.php"); // Redirect if not authorized
    exit;
}

// Check if the user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$user_name = $_SESSION['user_name'] ?? null;

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        display: flex;
            flex-direction: column;
            min-height: 100vh; /* Ensure body is at least the height of the viewport */
            margin: 0;
    }

    .header {
        background-color: #343a40;
        color: white;
        padding: 10px 20px;
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .sidebar {
        width: 200px;
        /* Full width when expanded */
        background-color: #343a40;
        /* CoreUI-inspired dark grey */
        color: #ecf0f1;
        /* Light grey text for visibility */
        position: fixed;
        height: 100vh;
        overflow-y: auto;
        transition: width 0.3s ease;
        top: 60px;
        /* Aligns the sidebar with the static header */
    }

    .sidebar.collapsed {
        width: 70px;
        /* Narrow width when collapsed */
    }

    #sidebar-toggle-btn {
        position: fixed;
        /* Ensures it stays on the left edge */
        top: 20px;
        /* Adjusts vertical placement */
        left: 12px;
        /* Aligns to the left side */
        z-index: 1000;
        /* Places it above other content */
        background-color: #343a40;
        /* Matches sidebar hover effect */
        color: #ecf0f1;
        /* Ensures contrast with the background */
        border: none;
        /* Removes borders */
        padding: 10px;
        cursor: pointer;
        /* Adds pointer cursor on hover */
        transition: background-color 0.3s ease;
        top: 70px;

    }

    #sidebar-toggle-btn:hover {
        background-color: #343a40;
        /* Slightly darker hover effect */
    }

    .logo-icon {
        width: 24px;
        height: 24px;
        fill: #ecf0f1;
        /* Ensures the logo icon stands out against dark background */
    }

    .logo-text {
        font-size: 18px;
        font-weight: bold;
        display: block;
        /* Ensures text is visible when expanded */
    }

    .sidebar.collapsed .logo-text {
        display: none;
        /* Hidden when collapsed */
    }

    .sidebar-menu {
        padding-left: 15px;
        margin-top: 60px;
        /* Ensures the menu starts below the toggle button */
    }

    .menu-item {
        display: flex;
        align-items: center;
        padding: 10px 0;
        cursor: pointer;
        transition: background-color 0.3s ease;
        /* Smooth hover effect */
    }

    .menu-item .menu-icon {
        width: 24px;
        height: 24px;
        fill: #ecf0f1;
        /* Light grey icon color for visibility */
    }

    .menu-item .menu-text {
        font-size: 16px;
        margin-left: 10px;
        color: #ecf0f1;
        /* Matches the light grey text style */
    }

    .sidebar.collapsed .menu-text {
        display: none;
        /* Text hidden when collapsed */
    }

    .menu-item:hover {
        background-color: #495057;
        /* Slightly darker hover effect */
        color: #ecf0f1;
        /* Ensures text remains visible on hover */
    }

    .menu-item:hover .menu-icon {
        fill: #ecf0f1;
        /* Ensures icon color doesn't change on hover */
    }


    .content {
        margin-left: 200px;
        padding: 20px;
        margin-top: 70px;
        transition: margin-left 0.3s ease;
        padding: 20px;
        flex: 1;
        /* Adds space below the static header */
    }

    .content.collapsed {
        margin-left: 70px;
    }

    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border: none;
    }

    main {
            flex: 1; /* Take up remaining space when content is short */
        }
      
    .footer {
        background-color: #343a40;
        color: white;
        text-align: center;
        padding: 10px 20px;
        margin-top: 20px;
    }

    .user-dropdown {
        position: relative;
    }

    .user-dropdown-menu {
        display: none;
        position: absolute;
        top: 40px;
        right: 0;
        background-color: white;
        border: 1px solid #ddd;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        z-index: 1000;
    }

    .user-dropdown-menu a {
        display: block;
        padding: 10px;
        color: #343a40;
        /* Dark text for visibility */
        text-decoration: none;
        background-color: white;
        /* Default background color */
        transition: background-color 0.3s ease;
        /* Smooth hover transition */
    }

    .user-dropdown-menu a:hover {
        background-color: #f0f0f0;
        /* Light grey for better contrast on hover */
        color: #343a40;
        /* Ensures text remains visible */
    }

    .chart-container {
            margin: 20px 0;
            width: 100%;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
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

    <div class="sidebar" id="sidebar">
        <!-- Left-Aligned Toggle Button -->
        <button id="sidebar-toggle-btn" class="btn btn-light toggle-btn" onclick="toggleSidebar()">
            ☰
        </button>
        <!-- Menu Items -->
        <ul class="sidebar-menu list-unstyled">
            <li class="menu-item d-flex align-items-center">
                <a href="admin_dashboard.php" class="d-flex align-items-center text-decoration-none">
                🏠
                    <span class="menu-text ms-2">Dashboard</span>
                </a>
            </li>
            <li class="menu-item d-flex align-items-center">
                <a href="products_manage.php" class="d-flex align-items-center text-decoration-none">
                📦
                    <span class="menu-text ms-2">Products</span>
                </a>
            </li>
            <li class="menu-item d-flex align-items-center">
                <a href="sme_manage.php" class="d-flex align-items-center text-decoration-none">
                🏢
                    <span class="menu-text ms-2">SMEs</span>
                </a>
            </li>
            <li class="menu-item d-flex align-items-center">
                <a href="manage_areas.php" class="d-flex align-items-center text-decoration-none">
                🌍
                    <span class="menu-text ms-2">Areas</span>
                </a>
            </li>
            <li class="menu-item d-flex align-items-center">
                <a href="reports.php" class="d-flex align-items-center text-decoration-none">
                📊
                    <span class="menu-text ms-2">Reports</span>
                </a>
            </li>
        </ul>
    </div>



    <!-- Main Content -->
    <div class="content" id="content">
        <?= $page_content ?? '' ?>
    </div>





    <div class="footer text-center">
        <p>© 2025 Admin Dashboard. All rights reserved.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    function toggleDropdown() {
        const menu = document.querySelector('.user-dropdown-menu');
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const menu = document.querySelector('.user-dropdown-menu');
        const button = document.querySelector('.user-dropdown button');
        if (menu && !button.contains(event.target) && !menu.contains(event.target)) {
            menu.style.display = 'none';
        }
    });




    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById("content");
        sidebar.classList.toggle('collapsed');
        content.classList.toggle("collapsed");
    }
    </script>
</body>

</html>