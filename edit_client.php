<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

$errors = [];
$user_id = $_SESSION['user_id'];

// Check for client ID in URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: list_clients.php");
    exit();
}
$client_id = intval($_GET['id']);

// --- Fetch client data, ensuring it belongs to the logged-in user ---
$stmt = $conn->prepare("SELECT * FROM clients WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $client_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows != 1) {
    // Client not found or doesn't belong to the user
    header("Location: list_clients.php");
    exit();
}
$client = $result->fetch_assoc();
$stmt->close();

// --- Handle form submission ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and trim inputs
    $name = trim($_POST['name']);
    $height = trim($_POST['height']);
    $shoulder = trim($_POST['shoulder']);
    $sleeve = trim($_POST['sleeve']);
    $pants_length = trim($_POST['pants_length']);
    $hem_width = trim($_POST['hem_width']);
    $contact = trim($_POST['contact']);
    $color = trim($_POST['color']);
    $date = trim($_POST['date']);

    // Basic validation
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($contact)) $errors[] = "Contact is required.";
    if (empty($date)) $errors[] = "Date is required.";
    
    $photo_filename = $client['photo']; // Keep old photo by default

    // Handle file upload if a new file is selected
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/";
        $file_info = pathinfo($_FILES["photo"]["name"]);
        $file_ext = strtolower($file_info['extension']);
        $allowed_exts = ["jpg", "jpeg", "png", "gif"];

        if (!in_array($file_ext, $allowed_exts)) {
            $errors[] = "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        } else {
            // Create a unique filename
            $new_photo_filename = "client_" . $user_id . "_" . time() . "." . $file_ext;
            $target_file = $target_dir . $new_photo_filename;

            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                // Delete old photo if it exists
                if (!empty($photo_filename) && file_exists($target_dir . $photo_filename)) {
                    unlink($target_dir . $photo_filename);
                }
                $photo_filename = $new_photo_filename; // Set new photo name for DB update
            } else {
                $errors[] = "Sorry, there was an error uploading your file.";
            }
        }
    }

    if (empty($errors)) {
        $update_stmt = $conn->prepare("UPDATE clients SET 
            name = ?, height = ?, shoulder = ?, sleeve = ?,
            pants_length = ?, hem_width = ?, contact = ?,
            color = ?, created_at = ?, photo = ?
            WHERE id = ? AND user_id = ?");
        
        $update_stmt->bind_param("sddddsssssii", 
            $name, $height, $shoulder, $sleeve, 
            $pants_length, $hem_width, $contact, 
            $color, $date, $photo_filename, 
            $client_id, $user_id
        );

        if ($update_stmt->execute()) {
            $_SESSION['success_message'] = "Client updated successfully.";
            header("Location: list_clients.php");
            exit();
        } else {
            $errors[] = "Error updating record: " . $update_stmt->error;
        }
        $update_stmt->close();
    }
    
    // If there were errors, the form will re-display with them.
    // We need to merge POST data with the client data so the form shows the attempted changes.
    $client = array_merge($client, $_POST);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Client</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/favicon.png" />
</head>
<body>
<div class="container-scroller">
    <?php include("navbar.php"); ?>
    <div class="container-fluid page-body-wrapper">
        <?php include("sidebar.php"); ?>
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title">Edit Client</h3>
                     <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="list_clients.php">Clients</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Client</li>
                        </ol>
                    </nav>
                </div>

                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Editing Client: <?= htmlspecialchars($client['name']) ?></h4>
                            <p class="card-description"> Update the client's information below. </p>

                            <?php if(!empty($errors)): ?>
                                <div class="alert alert-danger">
                                    <?php foreach ($errors as $error): ?>
                                    <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                             <form class="forms-sample" method="post" enctype="multipart/form-data" novalidate>
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Client Name" required value="<?= htmlspecialchars($client['name']) ?>">
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="height">Height</label>
                                        <input type="number" step="0.01" class="form-control" id="height" name="height" placeholder="e.g., 5.8" value="<?= htmlspecialchars($client['height']) ?>">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="shoulder">Shoulder</label>
                                        <input type="number" step="0.01" class="form-control" id="shoulder" name="shoulder" placeholder="e.g., 18.5" value="<?= htmlspecialchars($client['shoulder']) ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                    <label for="sleeve">Sleeve Length</label>
                                    <input type="number" step="0.01" class="form-control" id="sleeve" name="sleeve" placeholder="e.g., 25" value="<?= htmlspecialchars($client['sleeve']) ?>">
                                    </div>
                                    <div class="form-group col-md-4">
                                    <label for="pants_length">Pants Length</label>
                                    <input type="number" step="0.01" class="form-control" id="pants_length" name="pants_length" placeholder="e.g., 40" value="<?= htmlspecialchars($client['pants_length']) ?>">
                                    </div>
                                    <div class="form-group col-md-4">
                                    <label for="hem_width">Hem Width</label>
                                    <input type="number" step="0.01" class="form-control" id="hem_width" name="hem_width" placeholder="e.g., 8" value="<?= htmlspecialchars($client['hem_width']) ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="contact">Contact Number</label>
                                    <input type="text" class="form-control" id="contact" name="contact" placeholder="Phone or Email" required value="<?= htmlspecialchars($client['contact']) ?>">
                                </div>
                                <div class="form-group">
                                    <label for="color">Fabric Color/Details</label>
                                    <input type="text" class="form-control" id="color" name="color" placeholder="e.g., Navy Blue, Striped" value="<?= htmlspecialchars($client['color']) ?>">
                                </div>
                                <div class="form-group">
                                    <label for="date">Date</label>
                                    <input type="date" class="form-control" id="date" name="date" required value="<?= htmlspecialchars(date('Y-m-d', strtotime($client['created_at']))) ?>">
                                </div>

                                <div class="form-group">
                                    <label>Current Photo</label><br>
                                    <?php if (!empty($client['photo'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($client['photo']) ?>" width="100" alt="Client Image" class="mb-2"><br>
                                    <?php else: ?>
                                        <p class="text-muted">No image uploaded</p>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label>Change Photo</label>
                                    <input type="file" name="photo" class="file-upload-default">
                                    <div class="input-group col-xs-12">
                                        <input type="text" class="form-control file-upload-info" disabled placeholder="Upload New Image">
                                        <span class="input-group-append">
                                            <button class="file-upload-browse btn btn-gradient-primary" type="button">Upload</button>
                                        </span>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-gradient-primary me-2">Update Client</button>
                                <a href="list_clients.php" class="btn btn-light">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php include("footer.php"); ?>
        </div>
    </div>
</div>
<script src="assets/vendors/js/vendor.bundle.base.js"></script>
<script src="assets/js/off-canvas.js"></script>
<script src="assets/js/misc.js"></script>
<script src="assets/js/file-upload.js"></script>
</body>
</html>
