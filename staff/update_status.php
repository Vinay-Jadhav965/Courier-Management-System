<?php
require_staff();
require_once '../config/database.php';

$consignment_id = $_GET['id'] ?? null;

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $consignment_id) {
    $new_status = clean_input($_POST['status']);
    $location = clean_input($_POST['location']);
    $description = clean_input($_POST['description']);
    
    // Verify this consignment belongs to current staff
    $check_sql = "SELECT id FROM consignments WHERE id = $consignment_id AND assigned_staff_id = {$_SESSION['user_id']}";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows === 1) {
        // Update consignment status
        $update_sql = "UPDATE consignments SET status = '$new_status', current_location = '$location'";
        
        // Set actual delivery date if delivered
        if ($new_status === 'delivered') {
            $update_sql .= ", actual_delivery_date = CURDATE()";
        }
        
        $update_sql .= " WHERE id = $consignment_id";
        
        if ($conn->query($update_sql)) {
            // Add to tracking history
            $conn->query("INSERT INTO tracking_history (consignment_id, status, location, description, updated_by_staff_id) 
                         VALUES ($consignment_id, '$new_status', '$location', '$description', {$_SESSION['user_id']})");
            
            redirect('my_consignments.php', 'Status updated successfully');
        } else {
            $error = 'Error updating status: ' . $conn->error;
        }
    } else {
        $error = 'You do not have permission to update this consignment';
    }
}

// Get consignment details
$consignment = null;
if ($consignment_id) {
    $sql = "SELECT * FROM consignments WHERE id = $consignment_id AND assigned_staff_id = {$_SESSION['user_id']}";
    $result = $conn->query($sql);
    $consignment = $result->fetch_assoc();
}

// Get all my consignments for dropdown
$my_consignments = $conn->query("
    SELECT id, tracking_id, sender_name, receiver_name, status 
    FROM consignments 
    WHERE assigned_staff_id = {$_SESSION['user_id']} 
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status - Staff Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        .status-card {
            border-left: 4px solid #28a745;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #28a745;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 5px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #28a745;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center text-white mb-4">
                        <h4><i class="fas fa-shipping-fast me-2"></i>Courier System</h4>
                        <small>Welcome, <?php echo $_SESSION['full_name']; ?></small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my_consignments.php">
                                <i class="fas fa-box me-2"></i>My Consignments
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="update_status.php">
                                <i class="fas fa-edit me-2"></i>Update Status
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="history.php">
                                <i class="fas fa-history me-2"></i>History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">
                                <i class="fas fa-user-cog me-2"></i>Profile
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a class="nav-link text-danger" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Update Consignment Status</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="my_consignments.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to My Consignments
                            </a>
                        </div>
                    </div>
                </div>

                <?php $message = display_message(); ?>
                <?php if ($message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Select Consignment -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Select Consignment</h5>
                        <form method="GET" action="update_status.php">
                            <div class="row">
                                <div class="col-md-8">
                                    <select class="form-select" name="id" onchange="this.form.submit()">
                                        <option value="">Select a consignment...</option>
                                        <?php while ($row = $my_consignments->fetch_assoc()): ?>
                                        <option value="<?php echo $row['id']; ?>" 
                                                <?php echo ($consignment_id == $row['id']) ? 'selected' : ''; ?>>
                                            <?php echo $row['tracking_id']; ?> - 
                                            <?php echo $row['sender_name']; ?> → 
                                            <?php echo $row['receiver_name']; ?> 
                                            (<?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?>)
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-search me-2"></i>Select
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if ($consignment): ?>
                <!-- Consignment Details -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-box me-2"></i>Consignment Details
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Tracking ID:</strong> <code><?php echo $consignment['tracking_id']; ?></code></p>
                                <p><strong>Sender:</strong> <?php echo $consignment['sender_name']; ?></p>
                                <p><strong>Receiver:</strong> <?php echo $consignment['receiver_name']; ?></p>
                                <p><strong>Package Type:</strong> <?php echo $consignment['package_type']; ?></p>
                                <p><strong>Weight:</strong> <?php echo $consignment['weight']; ?> kg</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Current Status:</strong> 
                                    <span class="badge bg-<?php 
                                        $status_colors = [
                                            'pending' => 'warning',
                                            'picked' => 'info',
                                            'in_transit' => 'primary',
                                            'out_for_delivery' => 'secondary',
                                            'delivered' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                        echo $status_colors[$consignment['status']] ?? 'secondary'; 
                                    ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $consignment['status'])); ?>
                                    </span>
                                </p>
                                <p><strong>Current Location:</strong> <?php echo $consignment['current_location'] ?? 'Not set'; ?></p>
                                <p><strong>Expected Delivery:</strong> 
                                    <?php echo $consignment['expected_delivery_date'] ? date('M d, Y', strtotime($consignment['expected_delivery_date'])) : 'Not set'; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Update Status Form -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-edit me-2"></i>Update Status
                        </h5>
                        <form method="POST">
                            <input type="hidden" name="consignment_id" value="<?php echo $consignment['id']; ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">New Status *</label>
                                        <select class="form-select" name="status" required>
                                            <option value="">Select Status</option>
                                            <option value="pending" <?php echo $consignment['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="picked" <?php echo $consignment['status'] === 'picked' ? 'selected' : ''; ?>>Picked Up</option>
                                            <option value="in_transit" <?php echo $consignment['status'] === 'in_transit' ? 'selected' : ''; ?>>In Transit</option>
                                            <option value="out_for_delivery" <?php echo $consignment['status'] === 'out_for_delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                                            <option value="delivered" <?php echo $consignment['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                            <option value="cancelled" <?php echo $consignment['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Current Location *</label>
                                        <input type="text" class="form-control" name="location" 
                                               value="<?php echo $consignment['current_location'] ?? ''; ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description/Notes</label>
                                <textarea class="form-control" name="description" rows="3" 
                                          placeholder="Add any additional information about this status update..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i>Update Status
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Tracking History -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-history me-2"></i>Tracking History
                        </h5>
                        <?php
                        $history = $conn->query("
                            SELECT * FROM tracking_history 
                            WHERE consignment_id = {$consignment['id']} 
                            ORDER BY created_at DESC
                        ");
                        ?>
                        <?php if ($history->num_rows > 0): ?>
                            <div class="timeline">
                                <?php while ($row = $history->fetch_assoc()): ?>
                                <div class="timeline-item">
                                    <div class="status-card p-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    <?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?>
                                                </h6>
                                                <p class="mb-1"><?php echo $row['location']; ?></p>
                                                <?php if ($row['description']): ?>
                                                    <p class="text-muted mb-0"><?php echo $row['description']; ?></p>
                                                <?php endif; ?>
                                            </div>
                                            <small class="text-muted">
                                                <?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No tracking history available.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
