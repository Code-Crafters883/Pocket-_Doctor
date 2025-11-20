<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pocket Doctor - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <?php
    // Include database connection
    include 'db.php';
    
    // Handle login form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user_type = $_POST['user_type'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        // Admin login logic
        if ($user_type == 'admin') {
            // Check admin credentials (from your Java code: admin/admin123)
            if ($email === 'admin@hospital.com' && $password === 'admin123') {
                // Start session and redirect to admin page
                session_start();
                $_SESSION['admin_id'] = 1;
                $_SESSION['admin_name'] = 'System Admin';
                $_SESSION['admin_email'] = $email;
                
                header("Location: admin.php");
                exit();
            } else {
                $error_message = "Invalid admin credentials. Please try again.";
            }
        }
        // Patient login logic
        else if ($user_type == 'patient') {
            // For demo purposes, allow any patient login
            session_start();
            $_SESSION['patient_id'] = 1;
            $_SESSION['patient_name'] = "Demo Patient";
            $_SESSION['patient_email'] = $email;
            
            header("Location: patient.php");
            exit();
        }
        // Doctor login logic  
        else if ($user_type == 'doctor') {
            // Check if doctor exists in database
            $doctor_sql = "SELECT * FROM doctors WHERE email = '$email'";
            $doctor_result = $conn->query($doctor_sql);
            
            if ($doctor_result->num_rows > 0) {
                // For demo, accept any password for doctors
                $doctor = $doctor_result->fetch_assoc();
                
                session_start();
                $_SESSION['doctor_id'] = $doctor['id'];
                $_SESSION['doctor_name'] = $doctor['name'];
                $_SESSION['doctor_email'] = $email;
                $_SESSION['doctor_department'] = $doctor['department'];
                
                header("Location: doctor.php");
                exit();
            } else {
                $error_message = "Doctor not found. Please check your email.";
            }
        }
    }
    ?>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            min-height: 650px;
        }
        
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #4a90e2 0%, #63b3ed 100%);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .logo i {
            font-size: 36px;
            margin-right: 15px;
        }
        
        .logo h1 {
            font-size: 28px;
            font-weight: 700;
        }
        
        .welcome-text {
            margin-bottom: 40px;
        }
        
        .welcome-text h2 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .welcome-text p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .illustration {
            text-align: center;
            margin-top: 30px;
        }
        
        .illustration i {
            font-size: 180px;
            opacity: 0.8;
        }
        
        .right-panel {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .user-type-selection {
            margin-bottom: 30px;
        }
        
        .user-type-selection h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #2d3748;
            display: flex;
            align-items: center;
        }
        
        .user-type-selection h3 i {
            margin-right: 10px;
            color: #4a90e2;
        }
        
        .user-types {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        .user-type {
            flex: 1;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .user-type:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .user-type.active {
            border-color: #4a90e2;
            background: #edf2f7;
        }
        
        .user-type i {
            font-size: 24px;
            margin-bottom: 10px;
            color: #4a90e2;
        }
        
        .user-type h4 {
            font-size: 16px;
            margin-bottom: 5px;
            color: #2d3748;
        }
        
        .user-type p {
            font-size: 12px;
            color: #718096;
        }
        
        .login-form {
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2d3748;
            display: flex;
            align-items: center;
        }
        
        .form-group label i {
            margin-right: 10px;
            color: #4a90e2;
        }
        
        .form-control {
            width: 100%;
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #4a90e2;
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2);
        }
        
        .login-btn {
            background: linear-gradient(135deg, #4a90e2 0%, #63b3ed 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-btn i {
            margin-right: 10px;
        }
        
        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(74, 144, 226, 0.3);
        }
        
        .demo-credentials {
            background: #f8fafc;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
        }
        
        .demo-credentials h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #2d3748;
            display: flex;
            align-items: center;
        }
        
        .demo-credentials h3 i {
            margin-right: 10px;
            color: #4a90e2;
        }
        
        .credential-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .credential-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .credential-item strong {
            display: block;
            margin-bottom: 5px;
            color: #2d3748;
            display: flex;
            align-items: center;
        }
        
        .credential-item strong i {
            margin-right: 8px;
        }
        
        .credential-item span {
            font-size: 14px;
            color: #718096;
            display: block;
            margin-left: 26px;
        }
        
        .additional-links {
            display: flex;
            justify-content: space-between;
        }
        
        .additional-links a {
            color: #4a90e2;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .additional-links a i {
            margin-right: 8px;
        }
        
        .additional-links a:hover {
            color: #2c5282;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .login-card {
                flex-direction: column;
            }
            
            .left-panel {
                padding: 30px;
            }
            
            .illustration i {
                font-size: 120px;
            }
            
            .user-types {
                flex-direction: column;
            }
        }
        
        .error-message {
            background: #fed7d7;
            color: #c53030;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .error-message i {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Left Panel -->
            <div class="left-panel">
                <div class="logo">
                    <i class="fas fa-heartbeat"></i>
                    <h1>Pocket Doctor</h1>
                </div>
                <div class="welcome-text">
                    <h2>Welcome Back</h2>
                    <p>Sign in to access your account</p>
                </div>
                <div class="illustration">
                    <i class="fas fa-stethoscope"></i>
                </div>
            </div>
            
            <!-- Right Panel -->
            <div class="right-panel">
                <?php if (isset($error_message)): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <!-- User Type Selection -->
                <div class="user-type-selection">
                    <h3><i class="fas fa-users"></i> Select User Type:</h3>
                    <div class="user-types">
                        <div class="user-type active" onclick="selectUserType('patient')">
                            <i class="fas fa-user-injured"></i>
                            <h4>Patient</h4>
                            <p>Book appointments & manage health</p>
                        </div>
                        <div class="user-type" onclick="selectUserType('doctor')">
                            <i class="fas fa-user-md"></i>
                            <h4>Doctor</h4>
                            <p>Manage appointments & patients</p>
                        </div>
                        <div class="user-type" onclick="selectUserType('admin')">
                            <i class="fas fa-user-shield"></i>
                            <h4>Admin</h4>
                            <p>System administration</p>
                        </div>
                    </div>
                </div>
                
                <!-- Login Form -->
                <form method="POST" action="login.php" class="login-form">
                    <input type="hidden" name="user_type" id="userType" value="patient" required>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock"></i> Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    
                    <button type="submit" class="login-btn" id="loginButton">
                        <i class="fas fa-sign-in-alt"></i> Sign In as Patient
                    </button>
                </form>
                
                <!-- Demo Credentials -->
                <div class="demo-credentials">
                    <h3><i class="fas fa-key"></i> Demo Credentials</h3>
                    <div class="credential-item">
                        <strong><i class="fas fa-user-injured"></i> Patient</strong>
                        <span>Email: patient@example.com</span>
                        <span>Password: any password</span>
                    </div>
                    <div class="credential-item">
                        <strong><i class="fas fa-user-md"></i> Doctor</strong>
                        <span>Email: dr.jinnah@hospital.com</span>
                        <span>Password: any password</span>
                    </div>
                    <div class="credential-item">
                        <strong><i class="fas fa-user-shield"></i> Admin</strong>
                        <span>Email: admin@hospital.com</span>
                        <span>Password: admin123</span>
                    </div>
                </div>
                
                <!-- Additional Links -->
                <div class="additional-links">
                    <a href="index.html"><i class="fas fa-home"></i> Back to Home</a>
                    <a href="appointment.php"><i class="fas fa-calendar-plus"></i> Book Appointment</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectUserType(type) {
            // Update hidden input
            document.getElementById('userType').value = type;
            
            // Remove active class from all user types
            document.querySelectorAll('.user-type').forEach(item => {
                item.classList.remove('active');
            });
            
            // Add active class to selected user type
            event.currentTarget.classList.add('active');
            
            // Update button text
            const loginButton = document.getElementById('loginButton');
            loginButton.innerHTML = `<i class="fas fa-sign-in-alt"></i> Sign In as ${type.charAt(0).toUpperCase() + type.slice(1)}`;
            
            // Update placeholder text based on user type
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            
            if (type === 'admin') {
                emailInput.placeholder = 'Enter admin email';
                passwordInput.placeholder = 'Enter admin password';
            } else if (type === 'doctor') {
                emailInput.placeholder = 'Enter doctor email';
                passwordInput.placeholder = 'Enter password';
            } else {
                emailInput.placeholder = 'Enter your email address';
                passwordInput.placeholder = 'Enter your password';
            }
        }
    </script>
</body>
</html>