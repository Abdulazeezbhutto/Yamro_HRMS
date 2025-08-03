<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Yamro Technologies HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0px 4px 25px rgba(0,0,0,0.05);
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
            <a href="reports.php" class="fw-bold">📊 Reports</a>
            <a href="settings.php">⚙️ Settings</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h3 class="mb-4">Reports</h3>

            <!-- Filters -->
            <div class="filter-card mb-4 animate__animated animate__fadeIn">
                <form class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">From Date</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">To Date</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Report Type</label>
                        <select class="form-select">
                            <option>Attendance Report</option>
                            <option>Payroll Report</option>
                            <option>Leave Report</option>
                        </select>
                    </div>
                </form>
            </div>

            <!-- Charts -->
            <div class="row">
                <div class="col-md-6 mb-4 animate__animated animate__fadeInUp">
                    <div class="card p-3">
                        <h6 class="mb-3">Attendance Overview</h6>
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6 mb-4 animate__animated animate__fadeInUp">
                    <div class="card p-3">
                        <h6 class="mb-3">Salary Distribution</h6>
                        <canvas id="salaryChart"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Charts Script -->
<script>
    // Attendance Chart
    const ctx1 = document.getElementById('attendanceChart').getContext('2d');
    new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Absent', 'On Leave'],
            datasets: [{
                data: [80, 10, 10],
                backgroundColor: ['#28a745', '#dc3545', '#ffc107']
            }]
        }
    });

    // Salary Distribution Chart
    const ctx2 = document.getElementById('salaryChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['IT', 'HR', 'Finance', 'Marketing', 'Sales'],
            datasets: [{
                label: 'Average Salary (PKR)',
                data: [75000, 60000, 70000, 65000, 62000],
                backgroundColor: '#00bcd4'
            }]
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
