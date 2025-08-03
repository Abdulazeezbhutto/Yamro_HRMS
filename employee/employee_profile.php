<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile - Yamro Technologies HRMS</title>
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
        /* Profile Card */
        .profile-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0px 4px 25px rgba(0,0,0,0.08);
            padding: 30px;
            text-align: center;
        }
        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid #0056b3;
        }
        .btn-save {
            background: linear-gradient(to right, #ff9800, #ffc107);
            color: black;
            font-weight: bold;
            border: none;
        }
        .btn-save:hover {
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

<!-- Profile Section -->
<div class="container py-5">
    <div class="row g-4">
        <!-- Profile Info Card -->
        <div class="col-md-4">
            <div class="profile-card animate__animated animate__fadeInLeft">
                <img src="../assets/images/profile-sample.jpg" alt="Employee Photo" class="profile-pic">
                <h5>John Doe</h5>
                <p class="text-muted">Software Engineer</p>
                <hr>
                <p><strong>Department:</strong> Development</p>
                <p><strong>Email:</strong> john.doe@example.com</p>
                <p><strong>Phone:</strong> +92 300 1234567</p>
            </div>
        </div>

        <!-- Profile Edit Form -->
        <div class="col-md-8">
            <div class="card p-4 animate__animated animate__fadeInRight">
                <h5 class="mb-3">Edit Profile</h5>
                <form>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="John Doe">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Designation</label>
                            <input type="text" class="form-control" value="Software Engineer">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Department</label>
                            <input type="text" class="form-control" value="Development">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="john.doe@example.com">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" value="+92 300 1234567">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Profile Picture</label>
                        <input type="file" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-save px-4">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
