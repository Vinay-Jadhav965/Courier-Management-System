<?php
require_staff();
require_once '../config/database.php';

// Get staff statistics
$my_consignments = $conn->query("SELECT COUNT(*) as count FROM consignments WHERE assigned_staff_id = {$_SESSION['user_id']}")->fetch_assoc()['count'];
$pending_consignments = $conn->query("SELECT COUNT(*) as count FROM consignments WHERE assigned_staff_id = {$_SESSION['user_id']} AND status IN ('pending', 'picked')")->fetch_assoc()['count'];
$delivered_consignments = $conn->query("SELECT COUNT(*) as count FROM consignments WHERE assigned_staff_id = {$_SESSION['user_id']} AND status = 'delivered'")->fetch_assoc()['count'];

// Get my recent consignments
$recent_consignments = $conn->query("
    SELECT * FROM consignments 
    WHERE assigned_staff_id = {$_SESSION['user_id']} 
    ORDER BY created_at DESC 
    LIMIT 5
");

// Get today's pickups
$today_pickups = $conn->query("
    SELECT COUNT(*) as count FROM consignments 
    WHERE assigned_staff_id = {$_SESSION['user_id']} 
    AND DATE(created_at) = CURDATE()
")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Courier Management System</title>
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
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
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
                            <a class="nav-link active" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my_consignments.php">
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
                    <h1 class="h2">Staff Dashboard</h1>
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
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon bg-success text-white me-3">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-0">My Consignments</h6>
                                        <h3 class="mb-0"><?php echo $my_consignments; ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon bg-warning text-white me-3">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-0">Pending</h6>
                                        <h3 class="mb-0"><?php echo $pending_consignments; ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon bg-info text-white me-3">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-0">Delivered</h6>
                                        <h3 class="mb-0"><?php echo $delivered_consignments; ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon bg-primary text-white me-3">
                                        <i class="fas fa-calendar-day"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-0">Today's Pickups</h6>
                                        <h3 class="mb-0"><?php echo $today_pickups; ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Consignments -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>My Recent Consignments
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tracking ID</th>
                                        <th>Sender</th>
                                        <th>Receiver</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $recent_consignments->fetch_assoc()): ?>
                                    <tr>
                                        <td><code><?php echo $row['tracking_id']; ?></code></td>
                                        <td><?php echo $row['sender_name']; ?></td>
                                        <td><?php echo $row['receiver_name']; ?></td>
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
                                            <a href="view_consignment.php?id=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="update_status.php?id=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="my_consignments.php" class="btn btn-success">
                                View All My Consignments
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-bolt me-2"></i>Quick Actions
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <a href="update_status.php" class="btn btn-success w-100">
                                            <i class="fas fa-edit me-2"></i>Update Status
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="my_consignments.php?filter=pending" class="btn btn-warning w-100">
                                            <i class="fas fa-clock me-2"></i>View Pending
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="my_consignments.php?filter=delivered" class="btn btn-info w-100">
                                            <i class="fas fa-check-circle me-2"></i>View Delivered
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="history.php" class="btn btn-primary w-100">
                                            <i class="fas fa-history me-2"></i>View History
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
