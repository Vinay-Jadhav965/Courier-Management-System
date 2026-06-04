<?php
require_staff();
require_once '../config/database.php';

// Get filter
$filter = $_GET['filter'] ?? 'all';

// Build query based on filter
$where_clause = "WHERE assigned_staff_id = {$_SESSION['user_id']}";
switch ($filter) {
    case 'pending':
        $where_clause .= " AND status IN ('pending', 'picked')";
        break;
    case 'in_transit':
        $where_clause .= " AND status = 'in_transit'";
        break;
    case 'out_for_delivery':
        $where_clause .= " AND status = 'out_for_delivery'";
        break;
    case 'delivered':
        $where_clause .= " AND status = 'delivered'";
        break;
}

// Get consignments
$consignments = $conn->query("
    SELECT * FROM consignments 
    $where_clause
    ORDER BY created_at DESC
");

// Get statistics
$total = $conn->query("SELECT COUNT(*) as count FROM consignments WHERE assigned_staff_id = {$_SESSION['user_id']}")->fetch_assoc()['count'];
$pending = $conn->query("SELECT COUNT(*) as count FROM consignments WHERE assigned_staff_id = {$_SESSION['user_id']} AND status IN ('pending', 'picked')")->fetch_assoc()['count'];
$in_transit = $conn->query("SELECT COUNT(*) as count FROM consignments WHERE assigned_staff_id = {$_SESSION['user_id']} AND status = 'in_transit'")->fetch_assoc()['count'];
$out_for_delivery = $conn->query("SELECT COUNT(*) as count FROM consignments WHERE assigned_staff_id = {$_SESSION['user_id']} AND status = 'out_for_delivery'")->fetch_assoc()['count'];
$delivered = $conn->query("SELECT COUNT(*) as count FROM consignments WHERE assigned_staff_id = {$_SESSION['user_id']} AND status = 'delivered'")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Consignments - Staff Panel</title>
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
        .filter-btn {
            padding: 8px 16px;
            margin: 2px;
            border-radius: 20px;
            font-size: 14px;
        }
        .filter-btn.active {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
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
                            <a class="nav-link active" href="my_consignments.php">
                                <i class="fas fa-box me-2"></i>My Consignments
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="update_status.php">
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
                    <h1 class="h2">My Consignments</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="update_status.php" class="btn btn-success">
                                <i class="fas fa-edit me-2"></i>Update Status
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

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-2">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Total</h5>
                                <h3><?php echo $total; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Pending</h5>
                                <h3><?php echo $pending; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">In Transit</h5>
                                <h3><?php echo $in_transit; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Out for Delivery</h5>
                                <h3><?php echo $out_for_delivery; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Delivered</h5>
                                <h3><?php echo $delivered; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Buttons -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="card-title">Filter by Status:</h6>
                        <div class="d-flex flex-wrap">
                            <a href="my_consignments.php?filter=all" 
                               class="btn btn-outline-secondary filter-btn <?php echo $filter === 'all' ? 'active' : ''; ?>">
                                All (<?php echo $total; ?>)
                            </a>
                            <a href="my_consignments.php?filter=pending" 
                               class="btn btn-outline-warning filter-btn <?php echo $filter === 'pending' ? 'active' : ''; ?>">
                                Pending (<?php echo $pending; ?>)
                            </a>
                            <a href="my_consignments.php?filter=in_transit" 
                               class="btn btn-outline-primary filter-btn <?php echo $filter === 'in_transit' ? 'active' : ''; ?>">
                                In Transit (<?php echo $in_transit; ?>)
                            </a>
                            <a href="my_consignments.php?filter=out_for_delivery" 
                               class="btn btn-outline-info filter-btn <?php echo $filter === 'out_for_delivery' ? 'active' : ''; ?>">
                                Out for Delivery (<?php echo $out_for_delivery; ?>)
                            </a>
                            <a href="my_consignments.php?filter=delivered" 
                               class="btn btn-outline-success filter-btn <?php echo $filter === 'delivered' ? 'active' : ''; ?>">
                                Delivered (<?php echo $delivered; ?>)
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Consignments Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Tracking ID</th>
                                        <th>Sender</th>
                                        <th>Receiver</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Expected Delivery</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $consignments->fetch_assoc()): ?>
                                    <tr>
                                        <td><code><?php echo $row['tracking_id']; ?></code></td>
                                        <td>
                                            <strong><?php echo $row['sender_name']; ?></strong><br>
                                            <small class="text-muted"><?php echo $row['sender_city']; ?></small>
                                        </td>
                                        <td>
                                            <strong><?php echo $row['receiver_name']; ?></strong><br>
                                            <small class="text-muted"><?php echo $row['receiver_city']; ?></small>
                                        </td>
                                        <td><?php echo $row['package_type']; ?></td>
                                        <td>
                                            <?php
                                            $status_colors = [
                                                'pending' => 'warning',
                                                'picked' => 'info',
                                                'in_transit' => 'primary',
                                                'out_for_delivery' => 'secondary',
                                                'delivered' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                            $color = $status_colors[$row['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $color; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <?php 
                                            if ($row['expected_delivery_date']) {
                                                echo date('M d, Y', strtotime($row['expected_delivery_date']));
                                            } else {
                                                echo 'Not set';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="view_consignment.php?id=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="update_status.php?id=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-outline-success" title="Update Status">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if ($consignments->num_rows === 0): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                <h5>No consignments found</h5>
                                <p class="text-muted">No consignments match the current filter.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
