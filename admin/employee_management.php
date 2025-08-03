<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Employees - Yamro Technologies HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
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
        /* Table Actions */
        .btn-action {
            padding: 4px 8px;
            font-size: 14px;
        }
        /* Modal Form */
        .btn-add {
            background: linear-gradient(to right, #28a745, #5cd65c);
            color: white;
            font-weight: bold;
            border: none;
        }
        .btn-add:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.html">
            <img src="../assets/logo.png" alt="Logo" height="40"> Yamro HRMS
        </a>
        <div class="ms-auto">
            <span class="text-white me-3">Welcome, Admin</span>
            <a href="../auth/login.html" class="btn btn-warning btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <a href="admin_dashboard.php">🏠 Dashboard</a>
            <a href="employee_management.php" class="fw-bold">👥 Manage Employees</a>
            <a href="attandance_management.php">📅 Attendance Management</a>
            <a href="leave_approvals.php">📝 Leave Approvals</a>
            <a href="payroll_management.php">💰 Payroll Management</a>
            <a href="reports.php">📊 Reports</a>
            <a href="settings.php">⚙️ Settings</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Manage Employees</h3>
                <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">+ Add Employee</button>
            </div>

            <!-- Employee Table -->
            <div class="table-responsive animate__animated animate__fadeIn">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>EMP001</td>
                            <td>John Doe</td>
                            <td>IT</td>
                            <td>Software Engineer</td>
                            <td>john.doe@example.com</td>
                            <td>+92 300 1234567</td>
                            <td>
                                <button class="btn btn-primary btn-sm btn-action">Edit</button>
                                <button class="btn btn-danger btn-sm btn-action">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>EMP002</td>
                            <td>Mary Smith</td>
                            <td>HR</td>
                            <td>HR Manager</td>
                            <td>mary.smith@example.com</td>
                            <td>+92 321 7654321</td>
                            <td>
                                <button class="btn btn-primary btn-sm btn-action">Edit</button>
                                <button class="btn btn-danger btn-sm btn-action">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>EMP003</td>
                            <td>Ali Khan</td>
                            <td>Finance</td>
                            <td>Accountant</td>
                            <td>ali.khan@example.com</td>
                            <td>+92 322 9876543</td>
                            <td>
                                <button class="btn btn-primary btn-sm btn-action">Edit</button>
                                <button class="btn btn-danger btn-sm btn-action">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title">Add New Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" placeholder="Enter full name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <select class="form-select" required>
                            <option value="">Select Department</option>
                            <option>IT</option>
                            <option>HR</option>
                            <option>Finance</option>
                            <option>Marketing</option>
                            <option>Sales</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Designation</label>
                        <input type="text" class="form-control" placeholder="Enter designation" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="Enter email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" placeholder="Enter phone number" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-add">Add Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
