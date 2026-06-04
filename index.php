<?php
session_start();
require_once 'config/database.php';

// Redirect to appropriate panel based on session
if (isset($_SESSION['user_type'])) {
    switch ($_SESSION['user_type']) {
        case 'admin':
            header('Location: admin/');
            break;
        case 'staff':
            header('Location: staff/');
            break;
        default:
            header('Location: user/');
            break;
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .feature-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .tracking-section {
            background: #f8f9fa;
            padding: 60px 0;
        }
        .btn-login {
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-shipping-fast me-2"></i>Courier Management System
            </a>
            <div class="ms-auto">
                <a href="admin/login.php" class="btn btn-outline-light btn-login me-2">Admin Login</a>
                <a href="staff/login.php" class="btn btn-outline-light btn-login">Staff Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">Courier Management System</h1>
            <p class="lead mb-5">Track, Manage, and Streamline Your Courier Operations</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3">Track Your Courier</h5>
                            <form action="user/track.php" method="GET">
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-lg" name="tracking_id" 
                                           placeholder="Enter Tracking ID" required>
                                    <button class="btn btn-primary btn-lg" type="submit">
                                        <i class="fas fa-search me-2"></i>Track
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">System Features</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-user fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">User Panel</h5>
                            <p class="card-text">Track courier consignments by tracking ID and view shipment details with real-time delivery status.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-users fa-3x text-success"></i>
                            </div>
                            <h5 class="card-title">Staff Panel</h5>
                            <p class="card-text">Manage assigned consignments, update delivery status, and view complete handling history.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-cog fa-3x text-warning"></i>
                            </div>
                            <h5 class="card-title">Admin Panel</h5>
                            <p class="card-text">Complete control over users, staff, and consignments with comprehensive management tools.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Links Section -->
    <section class="tracking-section">
        <div class="container">
            <h2 class="text-center mb-4">Quick Access</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <a href="user/" class="btn btn-outline-primary w-100">
                                        <i class="fas fa-search me-2"></i>Track Courier
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="admin/login.php" class="btn btn-outline-success w-100">
                                        <i class="fas fa-user-shield me-2"></i>Admin Panel
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="staff/login.php" class="btn btn-outline-info w-100">
                                        <i class="fas fa-user-tie me-2"></i>Staff Panel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 Courier Management System. All rights reserved.</p>
            <p class="mb-0">Developed with PHP, MySQL, Bootstrap</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
