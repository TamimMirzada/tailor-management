<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: list_clients.php");
    exit();
}

$client_id = intval($_GET['id']);

// First, fetch the photo filename and verify ownership in one step
$stmt = $conn->prepare("SELECT photo FROM clients WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $client_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $client = $result->fetch_assoc();
    $photo_to_delete = $client['photo'];

    // Now, delete the client record from the database
    $delete_stmt = $conn->prepare("DELETE FROM clients WHERE id = ? AND user_id = ?");
    $delete_stmt->bind_param("ii", $client_id, $user_id);

    if ($delete_stmt->execute()) {
        // If DB deletion is successful, delete the photo file from the server
        if (!empty($photo_to_delete) && file_exists("uploads/" . $photo_to_delete)) {
            unlink("uploads/" . $photo_to_delete);
        }
        $_SESSION['success_message'] = "Client deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Failed to delete client.";
    }
    $delete_stmt->close();
} else {
    // User is trying to delete a client that is not theirs or does not exist.
    // Set an error message for clarity, though they are just redirected.
    $_SESSION['error_message'] = "Unauthorized action or client not found.";
}
$stmt->close();

// Redirect back to the client list
header("Location: list_clients.php");
exit();
