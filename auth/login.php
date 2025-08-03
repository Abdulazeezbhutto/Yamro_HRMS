<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Yamro Technologies HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #0056b3, #00bcd4);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0px 4px 25px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            animation: fadeInUp 0.8s ease-in-out;
        }
        .login-card img {
            max-height: 80px;
            margin-bottom: 15px;
        }
        .btn-login {
            background: linear-gradient(to right, #ff9800, #ffc107);
            color: black;
            font-weight: bold;
            border: none;
        }
        .btn-login:hover {
            opacity: 0.9;
        }
        .toggle-password {
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="login-card text-center animate__animated animate__fadeInUp">
    <img src="../assets/logo.png" alt="Yamro Logo">
    <h4 class="mb-4">Login to HRMS</h4>
    <form method = "POST" action = "../process/login_process.php">
        <div class="mb-3 text-start">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter your username" required autofocus>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label">Password</label>
            <div class="input-group">
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                <span class="input-group-text toggle-password" onclick="togglePassword()">👁</span>
            </div>
        </div>
        <button type="submit" class="btn btn-login w-100 py-2" name = "submit" value = "login">Login</button>
    </form>
    <p class="mt-3"><a href="../practice.php" class="text-decoration-none">← Back to Home</a></p>
</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById("password");
    passwordField.type = passwordField.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
