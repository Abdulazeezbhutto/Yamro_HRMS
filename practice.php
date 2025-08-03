<?php
session_start();
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role_id'] == 1) {
        header("Location: admin/dashboard.php");
        exit();
    } elseif ($_SESSION['user']['role_id'] == 2) {
        header("Location: manager/dashboard.php");
        exit();
    } else {
        header("Location: employee/dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yamro Technologies - HR Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        /* Sticky Navbar */
        .navbar {
            background: linear-gradient(to right, #0056b3, #00bcd4);
            transition: all 0.3s ease;
        }
        .navbar-brand {
            font-weight: bold;
            color: white !important;
        }
        .navbar-brand img {
            margin-right: 8px;
        }
        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
        }
        .sticky-top {
            z-index: 1020;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.15);
        }
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('assets/images/hrms-bg.jpg') center/cover no-repeat;
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        .logo {
            max-height: 90px;
            margin-bottom: 20px;
        }
        .btn-login {
            background: linear-gradient(to right, #ff9800, #ffc107);
            color: black;
            font-weight: bold;
            padding: 12px 24px;
            border-radius: 50px;
            border: none;
            animation: pulse 2s infinite;
        }
        /* About Section */
        .about {
            padding: 60px 20px;
            background: #ffffff;
        }
        /* Service Cards */
        .service-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0px 4px 25px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0px 6px 30px rgba(0,0,0,0.12);
        }
        .service-icon {
            font-size: 40px;
            color: #0056b3;
            margin-bottom: 15px;
        }
        /* Features Section */
        .features {
            padding: 80px 20px;
            background: #f8f9fa;
        }
        /* Footer */
        .footer {
            background: linear-gradient(to right, #0056b3, #00bcd4);
            color: white;
            padding: 15px 0;
            text-align: center;
        }
        /* Animations */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="assets/logo.png" alt="Logo" height="50"> Yamro Technologies
        </a>
        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            ☰
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">HRMS Features</a></li>
                <li class="nav-item">
                    <a class="nav-link btn btn-warning text-dark ms-2 px-3" href="auth/login.php">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container animate__animated animate__fadeIn">
        <img src="assets/logo.png" alt="Yamro Technologies Logo" class="logo">
        <h1>Smart HR Management System</h1>
        <p>Streamline HR operations for modern businesses in Khairpur, Sindh</p>
        <a href="auth/login.php" class="btn btn-login mt-3">Login to HRMS</a>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about text-center">
    <div class="container">
        <h2 class="fw-bold">About Yamro Technologies</h2>
        <p class="mt-3">
            Yamro Technologies is a leading software house located in <strong>Khairpur, Sindh</strong>.
            We deliver high-quality and innovative IT solutions including software development,
            web applications, mobile apps, IT consultancy, and digital transformation services.
        </p>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="about">
    <div class="container">
        <div class="row text-center mb-4">
            <h2 class="fw-bold">Our Technology Services</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card animate__animated animate__fadeInUp">
                    <div class="service-icon">💻</div>
                    <h5>Custom Software Development</h5>
                    <p>We create scalable, secure, and tailored software solutions for businesses of all sizes.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card animate__animated animate__fadeInUp">
                    <div class="service-icon">🌐</div>
                    <h5>Web Application Development</h5>
                    <p>High-performance web apps with modern UI and robust backend systems.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card animate__animated animate__fadeInUp">
                    <div class="service-icon">📱</div>
                    <h5>Mobile App Development</h5>
                    <p>Android and iOS applications with seamless user experiences and functionality.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card animate__animated animate__fadeInUp">
                    <div class="service-icon">🛠️</div>
                    <h5>IT Consultancy</h5>
                    <p>Expert advice and strategies to optimize your IT infrastructure and operations.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card animate__animated animate__fadeInUp">
                    <div class="service-icon">☁️</div>
                    <h5>Cloud Solutions</h5>
                    <p>Secure, scalable, and cost-effective cloud infrastructure and services.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card animate__animated animate__fadeInUp">
                    <div class="service-icon">📊</div>
                    <h5>Digital Transformation</h5>
                    <p>Helping businesses modernize processes using cutting-edge digital tools.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HRMS Features Section -->
<section id="features" class="features">
    <div class="container">
        <div class="row mb-5 text-center">
            <h2 class="fw-bold">Why Choose Our HRMS?</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card">
                    <h4>👥 Employee Management</h4>
                    <p>Manage employee details, departments, and designations all in one place.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <h4>📅 Attendance Tracking</h4>
                    <p>Mark and monitor employee attendance with instant reporting features.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <h4>💰 Payroll Automation</h4>
                    <p>Generate accurate salaries and payslips automatically every month.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<div class="footer">
    <p>© <?php echo date('Y'); ?> Yamro Technologies. All rights reserved.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
