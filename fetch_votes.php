<?php
include('config.php');

// Fetch total votes per month
$query = "SELECT MONTH(vote_date) AS month, COUNT(*) AS votes FROM vote GROUP BY MONTH(vote_date)";
$result = $conn->query($query);

$data = [];
while ($row = $result->fetch_assoc()) {
    // Format month names for better visualization
    $data[] = [
        "month" => date("F", mktime(0, 0, 0, $row['month'], 1)),
        "votes" => $row['votes']
    ];
}

// Return the data as JSON
echo json_encode($data);
?>
