<?php
require_admin();
require_once '../config/database.php';

// Handle actions
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Add new consignment
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking_id = generate_tracking_id();
    $sender_name = clean_input($_POST['sender_name']);
    $sender_phone = clean_input($_POST['sender_phone']);
    $sender_address = clean_input($_POST['sender_address']);
    $sender_city = clean_input($_POST['sender_city']);
    $sender_state = clean_input($_POST['sender_state']);
    $sender_pincode = clean_input($_POST['sender_pincode']);
    $receiver_name = clean_input($_POST['receiver_name']);
    $receiver_phone = clean_input($_POST['receiver_phone']);
    $receiver_address = clean_input($_POST['receiver_address']);
    $receiver_city = clean_input($_POST['receiver_city']);
    $receiver_state = clean_input($_POST['receiver_state']);
    $receiver_pincode = clean_input($_POST['receiver_pincode']);
    $package_type = clean_input($_POST['package_type']);
    $weight = clean_input($_POST['weight']);
    $dimensions = clean_input($_POST['dimensions']);
    $description = clean_input($_POST['description']);
    $declared_value = clean_input($_POST['declared_value']);
    $delivery_type = clean_input($_POST['delivery_type']);
    $assigned_staff_id = !empty($_POST['assigned_staff_id']) ? clean_input($_POST['assigned_staff_id']) : 'NULL';
    
    $sql = "INSERT INTO consignments (
        tracking_id, sender_name, sender_phone, sender_address, sender_city, sender_state, sender_pincode,
        receiver_name, receiver_phone, receiver_address, receiver_city, receiver_state, receiver_pincode,
        package_type, weight, dimensions, description, declared_value, delivery_type, assigned_staff_id, created_by_admin_id
    ) VALUES (
        '$tracking_id', '$sender_name', '$sender_phone', '$sender_address', '$sender_city', '$sender_state', '$sender_pincode',
        '$receiver_name', '$receiver_phone', '$receiver_address', '$receiver_city', '$receiver_state', '$receiver_pincode',
        '$package_type', '$weight', '$dimensions', '$description', '$declared_value', '$delivery_type', $assigned_staff_id, {$_SESSION['user_id']}
    )";
    
    if ($conn->query($sql)) {
        // Add initial tracking history
        $conn->query("INSERT INTO tracking_history (consignment_id, status, location, description) 
                     VALUES ({$conn->insert_id}, 'pending', 'Origin', 'Consignment created and awaiting pickup')");
        redirect('consignments.php', 'Consignment created successfully with Tracking ID: ' . $tracking_id);
    } else {
        $error = 'Error creating consignment: ' . $conn->error;
    }
}

// Delete consignment
if ($action === 'delete' && $id) {
    $conn->query("DELETE FROM consignments WHERE id = $id");
    redirect('consignments.php', 'Consignment deleted successfully');
}

// Get consignments list
$consignments = $conn->query("
    SELECT c.*, s.full_name as staff_name 
    FROM consignments c 
    LEFT JOIN staff s ON c.assigned_staff_id = s.id 
    ORDER BY c.created_at DESC
");

// Get staff list for assignment
$staff_list = $conn->query("SELECT id, full_name FROM staff WHERE status = 'active' ORDER BY full_name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consignments Management - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        .btn-action {
            padding: 5px 10px;
            margin: 0 2px;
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
                            <a class="nav-link active" href="consignments.php">
                                <i class="fas fa-box me-2"></i>Consignments
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="staff.php">
                                <i class="fas fa-users me-2"></i>Staff Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reports.php">
                                <i class="fas fa-chart-bar me-2"></i>Reports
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
                    <h1 class="h2">Consignments Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addConsignmentModal">
                                <i class="fas fa-plus me-2"></i>Add Consignment
                            </button>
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
                                        <th>Staff</th>
                                        <th>Created</th>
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
                                        <td><?php echo $row['staff_name'] ?? 'Unassigned'; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <a href="view_consignment.php?id=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary btn-action" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit_consignment.php?id=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-outline-warning btn-action" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="consignments.php?action=delete&id=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger btn-action" 
                                               onclick="return confirm('Are you sure you want to delete this consignment?')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Consignment Modal -->
    <div class="modal fade" id="addConsignmentModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Consignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="consignments.php?action=add">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2 mb-3">Sender Details</h6>
                                <div class="mb-3">
                                    <label class="form-label">Name *</label>
                                    <input type="text" class="form-control" name="sender_name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone *</label>
                                    <input type="text" class="form-control" name="sender_phone" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address *</label>
                                    <textarea class="form-control" name="sender_address" rows="2" required></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">City *</label>
                                        <input type="text" class="form-control" name="sender_city" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">State *</label>
                                        <input type="text" class="form-control" name="sender_state" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Pincode *</label>
                                        <input type="text" class="form-control" name="sender_pincode" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2 mb-3">Receiver Details</h6>
                                <div class="mb-3">
                                    <label class="form-label">Name *</label>
                                    <input type="text" class="form-control" name="receiver_name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone *</label>
                                    <input type="text" class="form-control" name="receiver_phone" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address *</label>
                                    <textarea class="form-control" name="receiver_address" rows="2" required></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">City *</label>
                                        <input type="text" class="form-control" name="receiver_city" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">State *</label>
                                        <input type="text" class="form-control" name="receiver_state" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Pincode *</label>
                                        <input type="text" class="form-control" name="receiver_pincode" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2 mb-3">Package Details</h6>
                                <div class="mb-3">
                                    <label class="form-label">Package Type *</label>
                                    <select class="form-select" name="package_type" required>
                                        <option value="">Select Type</option>
                                        <option value="Document">Document</option>
                                        <option value="Package">Package</option>
                                        <option value="Fragile">Fragile</option>
                                        <option value="Electronics">Electronics</option>
                                        <option value="Clothing">Clothing</option>
                                        <option value="Food">Food</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Weight (kg) *</label>
                                        <input type="number" step="0.01" class="form-control" name="weight" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Dimensions</label>
                                        <input type="text" class="form-control" name="dimensions" placeholder="L x W x H">
                                    </div>
                                </div>
                                <div class="mb-3 mt-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="2"></textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2 mb-3">Delivery Options</h6>
                                <div class="mb-3">
                                    <label class="form-label">Declared Value</label>
                                    <input type="number" step="0.01" class="form-control" name="declared_value">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Delivery Type *</label>
                                    <select class="form-select" name="delivery_type" required>
                                        <option value="standard">Standard (3-5 days)</option>
                                        <option value="express">Express (1-2 days)</option>
                                        <option value="overnight">Overnight</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Assign to Staff</label>
                                    <select class="form-select" name="assigned_staff_id">
                                        <option value="">Select Staff (Optional)</option>
                                        <?php while ($staff = $staff_list->fetch_assoc()): ?>
                                        <option value="<?php echo $staff['id']; ?>"><?php echo $staff['full_name']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Create Consignment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
