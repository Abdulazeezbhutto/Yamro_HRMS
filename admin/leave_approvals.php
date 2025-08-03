<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Approvals - Yamro Technologies HRMS</title>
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
        /* Action Buttons */
        .btn-approve {
            background: linear-gradient(to right, #28a745, #5cd65c);
            color: white;
            border: none;
        }
        .btn-reject {
            background: linear-gradient(to right, #dc3545, #ff6b6b);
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
            <a href="leave_approvals.php" class="fw-bold">📝 Leave Approvals</a>
            <a href="payroll_management.php">💰 Payroll Management</a>
            <a href="reports.php">📊 Reports</a>
            <a href="settings.php">⚙️ Settings</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h3 class="mb-4">Leave Approvals</h3>

            <!-- Leave Requests Table -->
            <div class="table-responsive animate__animated animate__fadeInUp">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Emp ID</th>
                            <th>Name</th>
                            <th>Leave Type</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>EMP001</td>
                            <td>John Doe</td>
                            <td>Sick Leave</td>
                            <td>2025-08-05</td>
                            <td>2025-08-07</td>
                            <td>Fever and flu</td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                            <td>
                                <button class="btn btn-sm btn-approve me-1">Approve</button>
                                <button class="btn btn-sm btn-reject">Reject</button>
                            </td>
                        </tr>
                        <tr>
                            <td>EMP002</td>
                            <td>Mary Smith</td>
                            <td>Casual Leave</td>
                            <td>2025-08-02</td>
                            <td>2025-08-02</td>
                            <td>Personal work</td>
                            <td><span class="badge bg-success">Approved</span></td>
                            <td>
                                <button class="btn btn-sm btn-approve me-1" disabled>Approve</button>
                                <button class="btn btn-sm btn-reject" disabled>Reject</button>
                            </td>
                        </tr>
                        <tr>
                            <td>EMP003</td>
                            <td>Ali Khan</td>
                            <td>Annual Leave</td>
                            <td>2025-07-20</td>
                            <td>2025-07-25</td>
                            <td>Family trip</td>
                            <td><span class="badge bg-danger">Rejected</span></td>
                            <td>
                                <button class="btn btn-sm btn-approve me-1" disabled>Approve</button>
                                <button class="btn btn-sm btn-reject" disabled>Reject</button>
                            </td>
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
