<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

$errors = [];
$success_message = '';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form values
    $name = trim($_POST['name']);
    $height = trim($_POST['height']);
    $shoulder = trim($_POST['shoulder']);
    $sleeve = trim($_POST['sleeve']);
    $pants_length = trim($_POST['pants_length']);
    $hem_width = trim($_POST['hem_width']);
    $contact = trim($_POST['contact']);
    $color = trim($_POST['color']);
    $date = trim($_POST['date']);
    $user_id = $_SESSION['user_id'];

    // Basic validation
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($contact)) $errors[] = "Contact is required.";
    if (empty($date)) $errors[] = "Date is required.";

    // Handle file upload
    $photo_filename = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $file_info = pathinfo($_FILES["photo"]["name"]);
        $file_ext = strtolower($file_info['extension']);
        $allowed_exts = ["jpg", "jpeg", "png", "gif"];

        if (!in_array($file_ext, $allowed_exts)) {
            $errors[] = "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        } else {
            // Create a unique filename to prevent overwriting and security issues
            $photo_filename = "client_" . $user_id . "_" . time() . "." . $file_ext;
            $target_file = $target_dir . $photo_filename;

            if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $errors[] = "Sorry, there was an error uploading your file.";
                $photo_filename = null; // reset on failure
            }
        }
    }

    if (empty($errors)) {
        // Insert data into the database
        $stmt = $conn->prepare("INSERT INTO clients (user_id, name, height, shoulder, sleeve, pants_length, hem_width, contact, color, created_at, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        // Note: Assuming 'height', 'shoulder', 'sleeve', 'pants_length', 'hem_width' are decimals/floats. Adjust types if they are strings.
        $stmt->bind_param("isddddsssss", $user_id, $name, $height, $shoulder, $sleeve, $pants_length, $hem_width, $contact, $color, $date, $photo_filename);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Client data saved successfully!";
            header("Location: list_clients.php");
            exit();
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purple Admin</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/vendors/select2/select2.min.css">
    <link rel="stylesheet" href="assets/vendors/select2-bootstrap-theme/select2-bootstrap.min.css">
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
              <h3 class="page-title"> Add New Client </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Clients</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Add Client</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Client Measurement Details</h4>
                    <p class="card-description"> Enter the client's information below. </p>

                    <?php if (!empty($errors)): ?>
                      <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                          <p class="mb-0"><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>

                    <form class="forms-sample" method="post" enctype="multipart/form-data" novalidate>
                      <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Client Name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                      </div>
                      <div class="row">
                        <div class="form-group col-md-6">
                            <label for="height">Height</label>
                            <input type="number" step="0.01" class="form-control" id="height" name="height" placeholder="e.g., 5.8" value="<?php echo isset($_POST['height']) ? htmlspecialchars($_POST['height']) : ''; ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="shoulder">Shoulder</label>
                            <input type="number" step="0.01" class="form-control" id="shoulder" name="shoulder" placeholder="e.g., 18.5" value="<?php echo isset($_POST['shoulder']) ? htmlspecialchars($_POST['shoulder']) : ''; ?>">
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group col-md-4">
                          <label for="sleeve">Sleeve Length</label>
                          <input type="number" step="0.01" class="form-control" id="sleeve" name="sleeve" placeholder="e.g., 25" value="<?php echo isset($_POST['sleeve']) ? htmlspecialchars($_POST['sleeve']) : ''; ?>">
                        </div>
                        <div class="form-group col-md-4">
                          <label for="pants_length">Pants Length</label>
                          <input type="number" step="0.01" class="form-control" id="pants_length" name="pants_length" placeholder="e.g., 40" value="<?php echo isset($_POST['pants_length']) ? htmlspecialchars($_POST['pants_length']) : ''; ?>">
                        </div>
                        <div class="form-group col-md-4">
                          <label for="hem_width">Hem Width</label>
                          <input type="number" step="0.01" class="form-control" id="hem_width" name="hem_width" placeholder="e.g., 8" value="<?php echo isset($_POST['hem_width']) ? htmlspecialchars($_POST['hem_width']) : ''; ?>">
                        </div>
                      </div>
                       <div class="form-group">
                        <label for="contact">Contact Number</label>
                        <input type="text" class="form-control" id="contact" name="contact" placeholder="Phone or Email" required value="<?php echo isset($_POST['contact']) ? htmlspecialchars($_POST['contact']) : ''; ?>">
                      </div>
                      <div class="form-group">
                        <label for="color">Fabric Color/Details</label>
                        <input type="text" class="form-control" id="color" name="color" placeholder="e.g., Navy Blue, Striped" value="<?php echo isset($_POST['color']) ? htmlspecialchars($_POST['color']) : ''; ?>">
                      </div>
                       <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" class="form-control" id="date" name="date" required value="<?php echo isset($_POST['date']) ? htmlspecialchars($_POST['date']) : date('Y-m-d'); ?>">
                      </div>
                      <div class="form-group">
                        <label>Client Photo</label>
                        <input type="file" name="photo" class="file-upload-default">
                        <div class="input-group col-xs-12">
                          <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image">
                          <span class="input-group-append">
                            <button class="file-upload-browse btn btn-gradient-primary" type="button">Upload</button>
                          </span>
                        </div>
                      </div>
                      <button type="submit" class="btn btn-gradient-primary me-2">Save Client</button>
                      <a href="list_clients.php" class="btn btn-light">Cancel</a>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php include("footer.php"); ?>
        </div>
      </div>
    </div>
    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="assets/vendors/select2/select2.min.js"></script>
    <script src="assets/vendors/typeahead.js/typeahead.bundle.min.js"></script>
    <script src="assets/js/off-canvas.js"></script>
    <script src="assets/js/misc.js"></script>
    <script src="assets/js/settings.js"></script>
    <script src="assets/js/todolist.js"></script>
    <script src="assets/js/jquery.cookie.js"></script>
    <script src="assets/js/file-upload.js"></script>
    <script src="assets/js/typeahead.js"></script>
    <script src="assets/js/select2.js"></script>
  </body>
</html>