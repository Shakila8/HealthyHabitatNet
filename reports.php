<?php
ob_start();

include('config.php'); // Include your database configuration

// Set default filter values
$startDate = $_GET['start_date'] ?? null;
$endDate = $_GET['end_date'] ?? null;
$itemsPerPage = 10; // Number of items per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $itemsPerPage;

// Build the SQL query with optional date filter
$query = "
    SELECT p.name AS product_name, 
           p.price AS product_price, 
           IFNULL(SUM(v.vote_value = 'Yes'), 0) AS interested, 
           IFNULL(SUM(v.vote_value = 'No'), 0) AS not_interested 
    FROM product p
    LEFT JOIN vote v ON p.product_id = v.product_id";

if ($startDate && $endDate) {
    $query .= " WHERE v.vote_date BETWEEN ? AND ?";
}

$query .= " GROUP BY p.product_id LIMIT ? OFFSET ?";

// Prepare and execute query
$stmt = $conn->prepare($query);

if ($startDate && $endDate) {
    $stmt->bind_param("ssii", $startDate, $endDate, $itemsPerPage, $offset);
} else {
    $stmt->bind_param("ii", $itemsPerPage, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

$reports = [];
while ($row = $result->fetch_assoc()) {
    $reports[] = $row;
}

// Count total items for pagination
$countQuery = "
    SELECT COUNT(DISTINCT p.product_id) AS total 
    FROM product p
    LEFT JOIN vote v ON p.product_id = v.product_id";

if ($startDate && $endDate) {
    $countQuery .= " WHERE v.vote_date BETWEEN ? AND ?";
    $countStmt = $conn->prepare($countQuery);
    $countStmt->bind_param("ss", $startDate, $endDate);
} else {
    $countStmt = $conn->prepare($countQuery);
}

$countStmt->execute();
$countResult = $countStmt->get_result();
$totalItems = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalItems / $itemsPerPage);

?>


    <div class="container mt-5">
        <h1 class="mb-4">Product Reports</h1>

        <!-- Filters -->
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($startDate); ?>" class="form-control">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($endDate); ?>" class="form-control">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="reports.php" class="btn btn-secondary ms-2">Reset</a>
            </div>
        </form>

        <!-- Table -->
        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Interested Votes</th>
                    <th>Not Interested Votes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($report['product_name']); ?></td>
                        <td>£<?php echo htmlspecialchars($report['product_price']); ?></td>
                        <td><?php echo htmlspecialchars($report['interested']); ?></td>
                        <td><?php echo htmlspecialchars($report['not_interested']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav>
            <ul class="pagination d-flex justify-content-center mt-4" >
                <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&start_date=<?php echo htmlspecialchars($startDate); ?>&end_date=<?php echo htmlspecialchars($endDate); ?>"><?php echo $i; ?></a>
                    </li>
                <?php } ?>
            </ul>
        </nav>

        <!-- Chart -->
        <div class="chart-container">
            <canvas id="votesChart"></canvas>
        </div>
    </div>

    <script>
        // Prepare data for Chart.js
        const productNames = <?php echo json_encode(array_column($reports, 'product_name')); ?>;
        const interestedVotes = <?php echo json_encode(array_column($reports, 'interested')); ?>;
        const notInterestedVotes = <?php echo json_encode(array_column($reports, 'not_interested')); ?>;

        // Initialize Chart.js
        const ctx = document.getElementById('votesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: productNames,
                datasets: [
                    {
                        label: 'Interested Votes',
                        data: interestedVotes,
                        backgroundColor: 'rgba(40, 167, 69, 0.8)', // Green
                    },
                    {
                        label: 'Not Interested Votes',
                        data: notInterestedVotes,
                        backgroundColor: 'rgba(220, 53, 69, 0.8)', // Red
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    title: { display: true, text: 'Product Votes' },
                },
            },
        });
    </script>


<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>