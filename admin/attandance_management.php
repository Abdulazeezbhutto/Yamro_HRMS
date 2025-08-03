<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management - Yamro Technologies HRMS</title>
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
        .btn-action {
            padding: 4px 8px;
            font-size: 14px;
        }
        .btn-edit {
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
            <a href="employee_management.php">👥 Manage Employees</a>
            <a href="attandance_management.php" class="fw-bold">📅 Attendance Management</a>
            <a href="leave_approvals.php">📝 Leave Approvals</a>
            <a href="payroll_management.php">💰 Payroll Management</a>
            <a href="reports.php">📊 Reports</a>
            <a href="settings.php">⚙️ Settings</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h3 class="mb-4">Attendance Management</h3>

            <!-- Filter Bar -->
            <div class="card p-3 mb-4 animate__animated animate__fadeIn">
                <form class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Select Date</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Select Department</label>
                        <select class="form-select">
                            <option value="">All Departments</option>
                            <option>IT</option>
                            <option>HR</option>
                            <option>Finance</option>
                            <option>Marketing</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>

            <!-- Attendance Table -->
            <div class="table-responsive animate__animated animate__fadeInUp">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Emp ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>EMP001</td>
                            <td>John Doe</td>
                            <td>IT</td>
                            <td>2025-08-01</td>
                            <td><span class="badge bg-success">Present</span></td>
                            <td>
                                <button class="btn btn-sm btn-edit btn-action" data-bs-toggle="modal" data-bs-target="#editAttendanceModal">Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <td>EMP002</td>
                            <td>Mary Smith</td>
                            <td>HR</td>
                            <td>2025-08-01</td>
                            <td><span class="badge bg-danger">Absent</span></td>
                            <td>
                                <button class="btn btn-sm btn-edit btn-action" data-bs-toggle="modal" data-bs-target="#editAttendanceModal">Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <td>EMP003</td>
                            <td>Ali Khan</td>
                            <td>Finance</td>
                            <td>2025-08-01</td>
                            <td><span class="badge bg-warning text-dark">Leave</span></td>
                            <td>
                                <button class="btn btn-sm btn-edit btn-action" data-bs-toggle="modal" data-bs-target="#editAttendanceModal">Edit</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Edit Attendance Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title">Edit Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Employee Name</label>
                        <input type="text" class="form-control" value="John Doe" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" value="2025-08-01" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" required>
                            <option value="Present">Present</option>
                            <option value="Absent">Absent</option>
                            <option value="Leave">Leave</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Attendance</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
