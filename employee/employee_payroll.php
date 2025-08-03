<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll - Yamro Technologies HRMS</title>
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
        /* Payroll Card */
        .payroll-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0px 4px 25px rgba(0,0,0,0.08);
            text-align: center;
        }
        .payroll-icon {
            font-size: 40px;
            color: #0056b3;
            margin-bottom: 10px;
        }
        .btn-payslip {
            background: linear-gradient(to right, #ff9800, #ffc107);
            color: black;
            font-weight: bold;
            border: none;
        }
        .btn-payslip:hover {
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

<!-- Payroll Section -->
<div class="container py-5">
    <h3 class="mb-4">Payroll</h3>

    <!-- Latest Payroll Card -->
    <div class="payroll-card mb-5 animate__animated animate__fadeInUp">
        <div class="payroll-icon">💰</div>
        <h5>Latest Salary</h5>
        <p><strong>Month:</strong> July 2025</p>
        <p><strong>Basic Salary:</strong> PKR 70,000</p>
        <p><strong>Allowances:</strong> PKR 5,000</p>
        <p><strong>Deductions:</strong> PKR 0</p>
        <h4 class="mt-3">Net Salary: <span class="text-success">PKR 75,000</span></h4>
        <button class="btn btn-payslip mt-3">Download Payslip</button>
    </div>

    <!-- Salary History Table -->
    <h5>Salary History</h5>
    <div class="table-responsive animate__animated animate__fadeIn">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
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
                    <td>June 2025</td>
                    <td>PKR 70,000</td>
                    <td>PKR 4,000</td>
                    <td>PKR 500</td>
                    <td>PKR 73,500</td>
                    <td><button class="btn btn-sm btn-primary">Download</button></td>
                </tr>
                <tr>
                    <td>May 2025</td>
                    <td>PKR 70,000</td>
                    <td>PKR 3,500</td>
                    <td>PKR 0</td>
                    <td>PKR 73,500</td>
                    <td><button class="btn btn-sm btn-primary">Download</button></td>
                </tr>
                <tr>
                    <td>April 2025</td>
                    <td>PKR 70,000</td>
                    <td>PKR 3,000</td>
                    <td>PKR 0</td>
                    <td>PKR 73,000</td>
                    <td><button class="btn btn-sm btn-primary">Download</button></td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
