<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Management - Yamro Technologies HRMS</title>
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
        /* Buttons */
        .btn-generate {
            background: linear-gradient(to right, #28a745, #5cd65c);
            color: white;
            border: none;
        }
        .btn-download {
            background: linear-gradient(to right, #ffc107, #ffda6a);
            color: black;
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
            <a href="payroll_management.php" class="fw-bold">💰 Payroll Management</a>
            <a href="reports.php">📊 Reports</a>
            <a href="settings.php">⚙️ Settings</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Payroll Management</h3>
                <button class="btn btn-generate">+ Generate Payroll</button>
            </div>

            <!-- Payroll Table -->
            <div class="table-responsive animate__animated animate__fadeInUp">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Emp ID</th>
                            <th>Name</th>
                            <th>Month</th>
                            <th>Basic Salary</th>
                            <th>Allowances</th>
                            <th>Deductions</th>
                            <th>Net Salary</th>
                            <th>Payslip</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>EMP001</td>
                            <td>John Doe</td>
                            <td>July 2025</td>
                            <td>70,000</td>
                            <td>5,000</td>
                            <td>0</td>
                            <td><strong>75,000</strong></td>
                            <td><button class="btn btn-sm btn-download">Download</button></td>
                        </tr>
                        <tr>
                            <td>EMP002</td>
                            <td>Mary Smith</td>
                            <td>July 2025</td>
                            <td>65,000</td>
                            <td>4,000</td>
                            <td>500</td>
                            <td><strong>68,500</strong></td>
                            <td><button class="btn btn-sm btn-download">Download</button></td>
                        </tr>
                        <tr>
                            <td>EMP003</td>
                            <td>Ali Khan</td>
                            <td>July 2025</td>
                            <td>80,000</td>
                            <td>6,000</td>
                            <td>1,000</td>
                            <td><strong>85,000</strong></td>
                            <td><button class="btn btn-sm btn-download">Download</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
