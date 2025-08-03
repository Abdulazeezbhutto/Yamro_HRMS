<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Request - Yamro Technologies HRMS</title>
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
        /* Form Card */
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0px 4px 25px rgba(0,0,0,0.08);
            padding: 25px;
        }
        .btn-submit {
            background: linear-gradient(to right, #ff9800, #ffc107);
            color: black;
            font-weight: bold;
            border: none;
        }
        .btn-submit:hover {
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
            <a href="employee_dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
            <a href="../auth/login.php" class="btn btn-warning btn-sm">Logout</a>
        </div>
    </div>
</nav>

<!-- Leave Request Section -->
<div class="container py-5">
    <h3 class="mb-4">Leave Request</h3>

    <!-- Leave Request Form -->
    <div class="form-card mb-5 animate__animated animate__fadeInUp">
        <h5 class="mb-3">Submit a Leave Request</h5>
        <form>
            <div class="mb-3">
                <label class="form-label">Leave Type</label>
                <select class="form-select" required>
                    <option value="">Select Leave Type</option>
                    <option>Sick Leave</option>
                    <option>Casual Leave</option>
                    <option>Annual Leave</option>
                    <option>Unpaid Leave</option>
                </select>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Start Date</label>
                    <input type="date" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">End Date</label>
                    <input type="date" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Reason</label>
                <textarea class="form-control" rows="3" placeholder="Enter reason for leave" required></textarea>
            </div>
            <button type="submit" class="btn btn-submit px-4">Submit Request</button>
        </form>
    </div>

    <!-- Leave History Table -->
    <h5>My Leave Requests</h5>
    <div class="table-responsive animate__animated animate__fadeIn">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Leave Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sick Leave</td>
                    <td>2025-07-15</td>
                    <td>2025-07-17</td>
                    <td>Fever and flu</td>
                    <td><span class="badge bg-success">Approved</span></td>
                </tr>
                <tr>
                    <td>Casual Leave</td>
                    <td>2025-07-10</td>
                    <td>2025-07-10</td>
                    <td>Personal work</td>
                    <td><span class="badge bg-danger">Rejected</span></td>
                </tr>
                <tr>
                    <td>Annual Leave</td>
                    <td>2025-06-01</td>
                    <td>2025-06-05</td>
                    <td>Family trip</td>
                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
