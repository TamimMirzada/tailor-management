<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

$user_id = $_SESSION['user_id'];

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="clients_' . date('Y-m-d') . '.csv"');

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Output the CSV column headers
fputcsv($output, [
    'ID', 'Name', 'Height', 'Shoulder', 'Sleeve', 
    'Pants Length', 'Hem Width', 'Contact', 'Color', 'Date', 'Photo Filename'
]);

// Fetch clients for the logged-in user
$stmt = $conn->prepare("SELECT id, name, height, shoulder, sleeve, pants_length, hem_width, contact, color, created_at, photo FROM clients WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Loop over the rows, outputting them
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

$stmt->close();
fclose($output);
exit();
