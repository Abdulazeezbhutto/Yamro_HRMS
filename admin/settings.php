<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Yamro Technologies HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        /* Navbar */
        .navbar {
            background: linear-gradient(to right, #0056b3, #00bcd4);
        }
        .navbar-brand, .navbar-nav .nav-link {
            color: white !important;
        }
        /* Sidebar */
        .sidebar {
            background: white;
            min-height: 100vh;
            padding-top: 20px;
            border-right: 1px solid #ddd;
        }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #333;
            text-decoration: none;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background: #f1f1f1;
        }
        /* Save Button */
        .btn-save {
            background: linear-gradient(to right, #28a745, #5cd65c);
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <img src="../assets/logo.png" alt="Logo" height="40"> Yamro HRMS
        </a>
        <div class="ms-auto">
            <span class="text-white me-3">Welcome, Admin</span>
            <a href="../auth/login.php" class="btn btn-warning btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <a href="admin_dashboard.php">🏠 Dashboard</a>
            <a href="employee_management.php">👥 Manage Employees</a>
            <a href="attandance_management.php">📅 Attendance Management</a>
            <a href="leave_approvals.php">📝 Leave Approvals</a>
            <a href="payroll_management.php">💰 Payroll Management</a>
            <a href="reports.php">📊 Reports</a>
            <a href="settings.php" class="fw-bold">⚙️ Settings</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h3 class="mb-4">Settings</h3>

            <!-- Company Info -->
            <div class="card p-4 mb-4 animate__animated animate__fadeInUp">
                <h5>Company Information</h5>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Company Name</label>
                        <input type="text" class="form-control" value="Yamro Technologies">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" value="Khairpur, Sindh, Pakistan">
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" value="+92 300 1234567">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="info@yamro.com">
                        </div>
                    </div>
                </form>
            </div>

            <!-- Logo Upload -->
            <div class="card p-4 mb-4 animate__animated animate__fadeInUp">
                <h5>Company Logo</h5>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Upload Logo</label>
                        <input type="file" class="form-control">
                    </div>
                </form>
            </div>

            <!-- Payroll & Leave Policy -->
            <div class="card p-4 mb-4 animate__animated animate__fadeInUp">
                <h5>Payroll & Leave Policy</h5>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Basic Salary Increase (%)</label>
                        <input type="number" class="form-control" value="5">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max Annual Leaves</label>
                        <input type="number" class="form-control" value="20">
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="card p-4 mb-4 animate__animated animate__fadeInUp">
                <h5>Change Admin Password</h5>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control">
                    </div>
                </form>
            </div>

            <button class="btn btn-save px-4">Save Changes</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
