<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Yamro Technologies HRMS</title>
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
        /* Cards */
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 4px 25px rgba(0,0,0,0.05);
            text-align: center;
        }
        .stat-icon {
            font-size: 40px;
            margin-bottom: 10px;
            color: #0056b3;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">
            <img src="../assets/logo.png" alt="Logo" height="40"> Yamro HRMS
        </a>
        <div class="ms-auto">
            <span class="text-white me-3">Welcome, Employee</span>
            <a href="../auth/login.php" class="btn btn-warning btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <a href="employee_dashboard.php">🏠 Dashboard</a>
            <a href="employee_attandance.php">📅 My Attendance</a>
            <a href="leave_request.php">📝 Leave Requests</a>
            <a href="employee_payroll.php">💰 My Payroll</a>
            <a href="employee_profile.php">👤 Profile</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h3 class="mb-4">Employee Dashboard</h3>

            <!-- Stats -->
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stat-card animate__animated animate__fadeInUp">
                        <div class="stat-icon">📅</div>
                        <h5>Attendance</h5>
                        <p>Present: 20 / Absent: 2</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card animate__animated animate__fadeInUp">
                        <div class="stat-icon">📝</div>
                        <h5>Leave Requests</h5>
                        <p>Pending: 1 / Approved: 3</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card animate__animated animate__fadeInUp">
                        <div class="stat-icon">💰</div>
                        <h5>Latest Salary</h5>
                        <p>PKR 75,000</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="mt-5">
                <h5>Recent Activities</h5>
                <table class="table table-bordered table-striped mt-3">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Activity</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2025-08-01</td>
                            <td>Marked Attendance</td>
                            <td><span class="badge bg-success">Present</span></td>
                        </tr>
                        <tr>
                            <td>2025-07-29</td>
                            <td>Leave Request Submitted</td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                        </tr>
                        <tr>
                            <td>2025-07-25</td>
                            <td>Salary Credited</td>
                            <td><span class="badge bg-info text-dark">Completed</span></td>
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
