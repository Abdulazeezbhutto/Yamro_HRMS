<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance - Yamro Technologies HRMS</title>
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
        /* Attendance Card */
        .attendance-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0px 4px 25px rgba(0,0,0,0.08);
        }
        .btn-present {
            background: linear-gradient(to right, #28a745, #5cd65c);
            color: white;
            font-weight: bold;
            border: none;
        }
        .btn-absent {
            background: linear-gradient(to right, #dc3545, #ff6b6b);
            color: white;
            font-weight: bold;
            border: none;
        }
        .btn-leave {
            background: linear-gradient(to right, #ffc107, #ffda6a);
            color: black;
            font-weight: bold;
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
            <a href="employee_dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
            <a href="../auth/login.php" class="btn btn-warning btn-sm">Logout</a>
        </div>
    </div>
</nav>

<!-- My Attendance Section -->
<div class="container py-5">
    <h3 class="mb-4">My Attendance</h3>

    <!-- Attendance Marking -->
    <div class="attendance-card mb-5 animate__animated animate__fadeInUp text-center">
        <h5 class="mb-3">Mark Your Attendance</h5>
        <button class="btn btn-present px-4 py-2 me-2">Present</button>
        <button class="btn btn-absent px-4 py-2 me-2">Absent</button>
        <button class="btn btn-leave px-4 py-2">On Leave</button>
    </div>

    <!-- Attendance Table -->
    <h5>Monthly Attendance Record</h5>
    <div class="table-responsive animate__animated animate__fadeIn">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Day</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2025-08-01</td>
                    <td>Friday</td>
                    <td><span class="badge bg-success">Present</span></td>
                </tr>
                <tr>
                    <td>2025-07-31</td>
                    <td>Thursday</td>
                    <td><span class="badge bg-danger">Absent</span></td>
                </tr>
                <tr>
                    <td>2025-07-30</td>
                    <td>Wednesday</td>
                    <td><span class="badge bg-warning text-dark">Leave</span></td>
                </tr>
                <tr>
                    <td>2025-07-29</td>
                    <td>Tuesday</td>
                    <td><span class="badge bg-success">Present</span></td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
