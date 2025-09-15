<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

$user_id = $_SESSION['user_id'];
$success_message = '';

// Check for a success message from other pages
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Clear the message
}

// Pagination setup
$limit = 10; // number of records per page
$page = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count total records for the logged-in user
$total_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM clients WHERE user_id = ?");
$total_stmt->bind_param("i", $user_id);
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_row = $total_result->fetch_assoc();
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $limit);
$total_stmt->close();

// Fetch limited clients for the logged-in user
$stmt = $conn->prepare("SELECT * FROM clients WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param("iii", $user_id, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client List</title>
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
                    <h3 class="page-title">Client List</h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Clients</a></li>
                        <li class="breadcrumb-item active" aria-current="page">View Clients</li>
                        </ol>
                    </nav>
                </div>
                <div class="card">
                    <div class="card-body">
                        
                        <?php if ($success_message): ?>
                            <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
                        <?php endif; ?>

                        <!-- Action Buttons -->
                        <div class="mb-3 d-flex justify-content-between">
                            <a href="basic_elements.php" class="btn btn-primary">
                                <i class="mdi mdi-plus-circle-outline"></i> Add New Client
                            </a>
                            <a href="export_csv.php" class="btn btn-success">
                                <i class="mdi mdi-download"></i> Download CSV
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Height</th>
                                        <th>Shoulder</th>
                                        <th>Sleeve</th>
                                        <th>Pants Length</th>
                                        <th>Hem Width</th>
                                        <th>Contact</th>
                                        <th>Color</th>
                                        <th>Date</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result->num_rows > 0): ?>
                                        <?php while($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= htmlspecialchars($row['height']) ?></td>
                                            <td><?= htmlspecialchars($row['shoulder']) ?></td>
                                            <td><?= htmlspecialchars($row['sleeve']) ?></td>
                                            <td><?= htmlspecialchars($row['pants_length']) ?></td>
                                            <td><?= htmlspecialchars($row['hem_width']) ?></td>
                                            <td><?= htmlspecialchars($row['contact']) ?></td>
                                            <td><?= htmlspecialchars($row['color']) ?></td>
                                            <td><?= htmlspecialchars(date('M d, Y', strtotime($row['created_at']))) ?></td>
                                            <td>
                                                <?php if (!empty($row['photo'])): ?>
                                                    <img src="uploads/<?= htmlspecialchars($row['photo']) ?>" alt="Client Image">
                                                <?php else: ?>
                                                    N/A
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="edit_client.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-gradient-warning btn-rounded">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <a href="delete_client.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-gradient-danger btn-rounded" onclick="return confirm('Are you sure you want to delete this client?')">
                                                    <i class="mdi mdi-delete"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="11" class="text-center">No clients found. <a href="basic_elements.php">Add one now</a>.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                        <div class="mt-4">
                            <nav>
                                <ul class="pagination justify-content-center">
                                    <?php if ($page > 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                                        </li>
                                    <?php endif; ?>

                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                        </li>
                                    <?php endfor; ?>

                                    <?php if ($page < $total_pages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        </div>
                        <?php endif; ?>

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
</body>
</html>
