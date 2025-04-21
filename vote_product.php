<?php
session_start();
include('config.php');

// Ensure the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'You must log in to vote.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $resident_id = $_SESSION['resident_id']; // Retrieve resident_id from session
    $product_id = intval($data['product_id']);
    $vote_value = $data['vote_value']; // 'Yes' or 'No'
    $vote_date = date('Y-m-d');

    // Validate vote_value
    if (!in_array($vote_value, ['Yes', 'No'])) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid vote value.']);
        exit;
    }

    // Check if the resident has already voted for this product
    $vote_check_query = "SELECT * FROM vote WHERE resident_id = ? AND product_id = ?";
    $stmt = $conn->prepare($vote_check_query);
    $stmt->bind_param("ii", $resident_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // If a vote exists, update it
        $vote_update_query = "UPDATE vote SET vote_value = ?, vote_date = ? WHERE resident_id = ? AND product_id = ?";
        $update_stmt = $conn->prepare($vote_update_query);
        $update_stmt->bind_param("ssii", $vote_value, $vote_date, $resident_id, $product_id);

        if ($update_stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Your vote has been voted successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error updating vote: ' . $update_stmt->error]);
        }

        $update_stmt->close();
    } else {
        // If no vote exists, insert a new vote
        $vote_insert_query = "INSERT INTO vote (resident_id, product_id, vote_value, vote_date) VALUES (?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($vote_insert_query);
        $insert_stmt->bind_param("iiss", $resident_id, $product_id, $vote_value, $vote_date);

        if ($insert_stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Your vote has been recorded successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error recording vote: ' . $insert_stmt->error]);
        }

        $insert_stmt->close();
    }

    $stmt->close();
    $conn->close();
}


?>
