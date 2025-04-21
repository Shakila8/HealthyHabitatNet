<?php
include('config.php');

// Fetch interest distribution
$query = "SELECT interests, COUNT(*) AS count FROM residents GROUP BY interests";
$result = $conn->query($query);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        "interest" => $row['interests'],
        "count" => $row['count']
    ];
}

// Return the data as JSON
echo json_encode($data);
?>
