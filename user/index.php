<?php
require_once '../config/database.php';

// Handle tracking form submission
$tracking_result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['tracking_id'])) {
    $tracking_id = clean_input($_GET['tracking_id']);
    
    $sql = "SELECT c.*, s.full_name as staff_name 
            FROM consignments c 
            LEFT JOIN staff s ON c.assigned_staff_id = s.id 
            WHERE c.tracking_id = '$tracking_id'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows === 1) {
        $tracking_result = $result->fetch_assoc();
        
        // Get tracking history
        $history_sql = "SELECT * FROM tracking_history WHERE consignment_id = {$tracking_result['id']} ORDER BY created_at DESC";
        $history_result = $conn->query($history_sql);
        $tracking_history = [];
        while ($row = $history_result->fetch_assoc()) {
            $tracking_history[] = $row;
        }
        $tracking_result['history'] = $tracking_history;
    } else {
        $error = 'Tracking ID not found. Please check and try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Tracking - Courier Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }
        .tracking-header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 60px 0;
        }
        .tracking-form {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: -30px;
            position: relative;
            z-index: 10;
        }
        .result-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .status-badge {
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 20px;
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
            background: #007bff;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 25px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #007bff;
            border: 2px solid white;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.2);
        }
        .timeline-item:last-child::before {
            background: #28a745;
        }
        .info-row {
            border-bottom: 1px solid #f0f0f0;
            padding: 15px 0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 5px;
        }
        .btn-track {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-track:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.3);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">
                <i class="fas fa-shipping-fast me-2"></i>Courier Management System
            </a>
            <div class="ms-auto">
                <a href="../index.php" class="btn btn-outline-light">
                    <i class="fas fa-home me-2"></i>Home
                </a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <section class="tracking-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-search me-3"></i>Track Your Courier
            </h1>
            <p class="lead">Enter your tracking ID to get real-time updates on your shipment</p>
        </div>
    </section>

    <!-- Tracking Form -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="tracking-form">
                    <form method="GET" action="index.php">
                        <div class="input-group input-group-lg">
                            <input type="text" class="form-control" name="tracking_id" 
                                   placeholder="Enter Tracking ID (e.g., CRT2024ABC12345)" 
                                   value="<?php echo isset($_GET['tracking_id']) ? htmlspecialchars($_GET['tracking_id']) : ''; ?>"
                                   required>
                            <button class="btn btn-track" type="submit">
                                <i class="fas fa-search me-2"></i>Track Shipment
                            </button>
                        </div>
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Example tracking IDs: CRT2024ABC12345, CRT2024DEF67890, CRT2024GHI11111
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Message -->
    <?php if ($error): ?>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tracking Result -->
    <?php if ($tracking_result): ?>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Status Card -->
                <div class="result-card mb-4">
                    <div class="card-header bg-primary text-white">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h4 class="mb-0">
                                    <i class="fas fa-box me-2"></i>
                                    <?php echo $tracking_result['tracking_id']; ?>
                                </h4>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <span class="status-badge badge bg-<?php 
                                    $status_colors = [
                                        'pending' => 'warning',
                                        'picked' => 'info',
                                        'in_transit' => 'primary',
                                        'out_for_delivery' => 'secondary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    echo $status_colors[$tracking_result['status']] ?? 'secondary'; 
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $tracking_result['status'])); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-row">
                                    <div class="info-label">Sender</div>
                                    <div class="fw-bold"><?php echo $tracking_result['sender_name']; ?></div>
                                    <div class="text-muted"><?php echo $tracking_result['sender_address']; ?></div>
                                    <div class="text-muted"><?php echo $tracking_result['sender_city']; ?>, <?php echo $tracking_result['sender_state']; ?> - <?php echo $tracking_result['sender_pincode']; ?></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-label">Package Type</div>
                                    <div><?php echo $tracking_result['package_type']; ?></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-label">Weight</div>
                                    <div><?php echo $tracking_result['weight']; ?> kg</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-row">
                                    <div class="info-label">Receiver</div>
                                    <div class="fw-bold"><?php echo $tracking_result['receiver_name']; ?></div>
                                    <div class="text-muted"><?php echo $tracking_result['receiver_address']; ?></div>
                                    <div class="text-muted"><?php echo $tracking_result['receiver_city']; ?>, <?php echo $tracking_result['receiver_state']; ?> - <?php echo $tracking_result['receiver_pincode']; ?></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-label">Delivery Type</div>
                                    <div><?php echo ucfirst($tracking_result['delivery_type']); ?></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-label">Expected Delivery</div>
                                    <div>
                                        <?php 
                                        if ($tracking_result['expected_delivery_date']) {
                                            echo date('M d, Y', strtotime($tracking_result['expected_delivery_date']));
                                        } else {
                                            echo 'Not set';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($tracking_result['description']): ?>
                        <div class="info-row">
                            <div class="info-label">Description</div>
                            <div><?php echo $tracking_result['description']; ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tracking History -->
                <div class="result-card">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>Tracking History
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($tracking_result['history'])): ?>
                            <div class="timeline">
                                <?php foreach ($tracking_result['history'] as $index => $event): ?>
                                <div class="timeline-item">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1">
                                                        <?php echo ucfirst(str_replace('_', ' ', $event['status'])); ?>
                                                    </h6>
                                                    <p class="mb-1 fw-bold"><?php echo $event['location']; ?></p>
                                                    <?php if ($event['description']): ?>
                                                        <p class="text-muted mb-0"><?php echo $event['description']; ?></p>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-end">
                                                    <small class="text-muted">
                                                        <?php echo date('M d, Y', strtotime($event['created_at'])); ?><br>
                                                        <?php echo date('H:i A', strtotime($event['created_at'])); ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No tracking history available yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Current Status -->
                <?php if ($tracking_result['current_location']): ?>
                <div class="result-card mt-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6 class="mb-1">Current Location</h6>
                                <p class="mb-0 fw-bold"><?php echo $tracking_result['current_location']; ?></p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <?php if ($tracking_result['assigned_staff_id']): ?>
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i>
                                        Assigned to: <?php echo $tracking_result['staff_name']; ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 Courier Management System. All rights reserved.</p>
            <p class="mb-0">Track your shipments with ease</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
