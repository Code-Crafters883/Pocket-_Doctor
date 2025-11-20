<?php
// Include database connection
include 'db.php';

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Add new doctor
    if (isset($_POST['add_doctor'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $department = $conn->real_escape_string($_POST['department']);
        $specialization = $conn->real_escape_string($_POST['specialization']);
        $qualifications = $conn->real_escape_string($_POST['qualifications']);
        $experience_years = $conn->real_escape_string($_POST['experience_years']);
        $consultation_fee = $conn->real_escape_string($_POST['consultation_fee']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $languages = $conn->real_escape_string($_POST['languages']);
        
        $sql = "INSERT INTO doctors (name, email, department, specialization, qualifications, experience_years, consultation_fee, phone, languages) 
                VALUES ('$name', '$email', '$department', '$specialization', '$qualifications', '$experience_years', '$consultation_fee', '$phone', '$languages')";
        
        if ($conn->query($sql) === TRUE) {
            $success_message = "Doctor added successfully!";
        } else {
            $error_message = "Error adding doctor: " . $conn->error;
        }
    }
    
    // Remove doctor
    if (isset($_POST['remove_doctor'])) {
        $doctor_id = $conn->real_escape_string($_POST['doctor_id']);
        
        // Check if doctor has appointments
        $check_sql = "SELECT COUNT(*) as appointment_count FROM appointments WHERE doctor = (SELECT name FROM doctors WHERE id = '$doctor_id')";
        $check_result = $conn->query($check_sql);
        $check_data = $check_result->fetch_assoc();
        
        if ($check_data['appointment_count'] > 0) {
            $error_message = "Cannot remove doctor. They have existing appointments.";
        } else {
            $sql = "DELETE FROM doctors WHERE id = '$doctor_id'";
            if ($conn->query($sql) === TRUE) {
                $success_message = "Doctor removed successfully!";
            } else {
                $error_message = "Error removing doctor: " . $conn->error;
            }
        }
    }
}

// Get all data for admin dashboard
// Get all doctors
$doctors_sql = "SELECT * FROM doctors ORDER BY name";
$doctors_result = $conn->query($doctors_sql);
$doctors = [];
if ($doctors_result->num_rows > 0) {
    while($row = $doctors_result->fetch_assoc()) {
        $doctors[] = $row;
    }
}

// Get all patients (from appointments)
$patients_sql = "SELECT DISTINCT patient_name, patient_email, COUNT(*) as appointment_count 
                 FROM appointments 
                 GROUP BY patient_name, patient_email 
                 ORDER BY patient_name";
$patients_result = $conn->query($patients_sql);
$patients = [];
if ($patients_result->num_rows > 0) {
    while($row = $patients_result->fetch_assoc()) {
        $patients[] = $row;
    }
}

// Get all appointments
$appointments_sql = "SELECT * FROM appointments ORDER BY appointment_date DESC, appointment_time DESC";
$appointments_result = $conn->query($appointments_sql);
$appointments = [];
if ($appointments_result->num_rows > 0) {
    while($row = $appointments_result->fetch_assoc()) {
        $appointments[] = $row;
    }
}

// Get system statistics
$stats_sql = "SELECT 
    (SELECT COUNT(*) FROM doctors) as total_doctors,
    (SELECT COUNT(DISTINCT patient_name) FROM appointments) as total_patients,
    (SELECT COUNT(*) FROM appointments) as total_appointments,
    (SELECT COUNT(*) FROM appointments WHERE status = 'BOOKED') as active_appointments,
    (SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()) as today_appointments";

$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Pocket Doctor - Admin Portal</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">  

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .stats-card {
            background: linear-gradient(135deg, #0d6efd 0%, #6f42c1 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0;
        }
        .admin-card {
            transition: all 0.3s;
            border-left: 4px solid #0d6efd;
        }
        .admin-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        .action-btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .table-responsive {
            max-height: 500px;
        }
    </style>
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid py-2 border-bottom d-none d-lg-block">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-lg-start mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-decoration-none text-body pe-3" href=""><i class="bi bi-telephone me-2"></i>+92 345 6789</a>
                        <span class="text-body">|</span>
                        <a class="text-decoration-none text-body px-3" href=""><i class="bi bi-envelope me-2"></i>info@example.com</a>
                    </div>
                </div>
                <div class="col-md-6 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-body px-2" href="">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="text-body px-2" href="">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="text-body px-2" href="">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a class="text-body px-2" href="">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="text-body ps-2" href="">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid sticky-top bg-white shadow-sm mb-5">
        <div class="container">
            <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0">
                <a href="index.html" class="navbar-brand">
                    <h1 class="m-0 text-uppercase text-primary"><i class="fa fa-clinic-medical me-2"></i>Pocket Doctor</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="login.php" class="nav-item nav-link">Login</a>
                        <a href="index.html" class="nav-item nav-link">Home</a>
                        <a href="about.html" class="nav-item nav-link">About</a>
                        <a href="service.html" class="nav-item nav-link">Service</a>
                        <a href="price.html" class="nav-item nav-link">Pricing</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu m-0">
                                <a href="patient.php" class="dropdown-item">Patient</a>
                                <a href="admin.php" class="dropdown-item active">Admin Portal</a>
                                <a href="team.html" class="dropdown-item">The Team</a>
                                <a href="doctor.php" class="dropdown-item">Doctor Portal</a>
                                <a href="appointment.php" class="dropdown-item">Appointment</a>
                                <a href="search.html" class="dropdown-item">Search</a>
                            </div>
                        </div>
                        <a href="contact.html" class="nav-item nav-link">Contact</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Admin Portal Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <!-- Success/Error Messages -->
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> <?php echo $success_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> <?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Admin Header -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Admin Portal</h5>
                            <h1 class="display-6">System Administration</h1>
                            <p class="text-muted">Welcome, System Administrator</p>
                        </div>
                        <div>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                                <i class="fas fa-plus me-1"></i> Add New Doctor
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-5">
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card">
                        <h6>Total Doctors</h6>
                        <p class="stats-number"><?php echo $stats['total_doctors'] ?? 0; ?></p>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card">
                        <h6>Total Patients</h6>
                        <p class="stats-number"><?php echo $stats['total_patients'] ?? 0; ?></p>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card">
                        <h6>Total Appointments</h6>
                        <p class="stats-number"><?php echo $stats['total_appointments'] ?? 0; ?></p>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card">
                        <h6>Active Appointments</h6>
                        <p class="stats-number"><?php echo $stats['active_appointments'] ?? 0; ?></p>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card">
                        <h6>Today's Appointments</h6>
                        <p class="stats-number"><?php echo $stats['today_appointments'] ?? 0; ?></p>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="stats-card">
                        <h6>System Status</h6>
                        <p class="stats-number"><i class="fas fa-check-circle"></i></p>
                    </div>
                </div>
            </div>

            <!-- Doctors Management -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card admin-card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-user-md me-2"></i> Doctors Management</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Department</th>
                                            <th>Specialization</th>
                                            <th>Experience</th>
                                            <th>Fee</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($doctors)): ?>
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">No doctors found</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($doctors as $doctor): ?>
                                                <tr>
                                                    <td><?php echo $doctor['id']; ?></td>
                                                    <td><strong><?php echo $doctor['name']; ?></strong></td>
                                                    <td><?php echo $doctor['email']; ?></td>
                                                    <td><?php echo $doctor['department']; ?></td>
                                                    <td><?php echo $doctor['specialization'] ?? 'N/A'; ?></td>
                                                    <td><?php echo $doctor['experience_years'] ?? '0'; ?> years</td>
                                                    <td>Rs. <?php echo $doctor['consultation_fee'] ?? '0'; ?></td>
                                                    <td>
                                                        <span class="badge bg-success status-badge"><?php echo $doctor['status'] ?? 'active'; ?></span>
                                                    </td>
                                                    <td>
                                                        <form method="POST" action="admin.php" class="d-inline">
                                                            <input type="hidden" name="doctor_id" value="<?php echo $doctor['id']; ?>">
                                                            <button type="submit" name="remove_doctor" class="btn btn-sm btn-outline-danger action-btn" 
                                                                    onclick="return confirm('Are you sure you want to remove <?php echo $doctor['name']; ?>?')">
                                                                <i class="fas fa-trash me-1"></i> Remove
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Patients Management -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card admin-card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-users me-2"></i> Patients Management</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Patient Name</th>
                                            <th>Email</th>
                                            <th>Appointment Count</th>
                                            <th>Last Visit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($patients)): ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No patients found</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($patients as $patient): ?>
                                                <tr>
                                                    <td><strong><?php echo $patient['patient_name']; ?></strong></td>
                                                    <td><?php echo $patient['patient_email']; ?></td>
                                                    <td>
                                                        <span class="badge bg-primary"><?php echo $patient['appointment_count']; ?> appointments</span>
                                                    </td>
                                                    <td><?php echo date('M j, Y'); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appointments Management -->
            <div class="row">
                <div class="col-12">
                    <div class="card admin-card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> Appointments Management</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Patient</th>
                                            <th>Doctor</th>
                                            <th>Department</th>
                                            <th>Date & Time</th>
                                            <th>Purpose</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($appointments)): ?>
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">No appointments found</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($appointments as $appointment): ?>
                                                <tr>
                                                    <td><?php echo $appointment['id']; ?></td>
                                                    <td><strong><?php echo $appointment['patient_name']; ?></strong></td>
                                                    <td><?php echo $appointment['doctor']; ?></td>
                                                    <td><?php echo $appointment['department']; ?></td>
                                                    <td>
                                                        <?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?>
                                                        at <?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?>
                                                    </td>
                                                    <td><?php echo $appointment['purpose']; ?></td>
                                                    <td>
                                                        <?php 
                                                        $status_class = '';
                                                        if ($appointment['status'] == 'BOOKED') $status_class = 'bg-warning';
                                                        elseif ($appointment['status'] == 'COMPLETED') $status_class = 'bg-success';
                                                        else $status_class = 'bg-danger';
                                                        ?>
                                                        <span class="badge <?php echo $status_class; ?> status-badge">
                                                            <?php echo $appointment['status']; ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Admin Portal End -->

    <!-- Add Doctor Modal -->
    <div class="modal fade" id="addDoctorModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Doctor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="admin.php">
                    <div class="modal-body">
                        <input type="hidden" name="add_doctor" value="1">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department *</label>
                                <select class="form-select" name="department" required>
                                    <option value="">Select Department</option>
                                    <option value="Cardiology">Cardiology</option>
                                    <option value="Neurology">Neurology</option>
                                    <option value="Dermatology">Dermatology</option>
                                    <option value="Orthopedics">Orthopedics</option>
                                    <option value="Pediatrics">Pediatrics</option>
                                    <option value="General Medicine">General Medicine</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Specialization *</label>
                                <input type="text" class="form-control" name="specialization" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Qualifications *</label>
                                <input type="text" class="form-control" name="qualifications" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Experience (Years) *</label>
                                <input type="number" class="form-control" name="experience_years" min="0" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Consultation Fee (Rs.) *</label>
                                <input type="number" class="form-control" name="consultation_fee" min="0" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="text" class="form-control" name="phone" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Languages *</label>
                            <input type="text" class="form-control" name="languages" value="English, Urdu" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Doctor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light mt-5 py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Get In Touch</h4>
                    <p class="mb-4">No dolore ipsum accusam no lorem. Invidunt sed clita kasd clita et et dolor sed dolor</p>
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i>123 Street, Karachi, Pakistan</p>
                    <p class="mb-2"><i class="fa fa-envelope text-primary me-3"></i>info@example.com</p>
                    <p class="mb-0"><i class="fa fa-phone-alt text-primary me-3"></i>+92 345 67890</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Quick Links</h4>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-light mb-2" href="index.html"><i class="fa fa-angle-right me-2"></i>Home</a>
                        <a class="text-light mb-2" href="about.html"><i class="fa fa-angle-right me-2"></i>About Us</a>
                        <a class="text-light mb-2" href="service.html"><i class="fa fa-angle-right me-2"></i>Our Services</a>
                        <a class="text-light mb-2" href="team.html"><i class="fa fa-angle-right me-2"></i>Meet The Team</a>
                        <a class="text-light mb-2" href="blog.html"><i class="fa fa-angle-right me-2"></i>Latest Blog</a>
                        <a class="text-light" href="contact.html"><i class="fa fa-angle-right me-2"></i>Contact Us</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Popular Links</h4>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-light mb-2" href="index.html"><i class="fa fa-angle-right me-2"></i>Home</a>
                        <a class="text-light mb-2" href="about.html"><i class="fa fa-angle-right me-2"></i>About Us</a>
                        <a class="text-light mb-2" href="service.html"><i class="fa fa-angle-right me-2"></i>Our Services</a>
                        <a class="text-light mb-2" href="team.html"><i class="fa fa-angle-right me-2"></i>Meet The Team</a>
                        <a class="text-light mb-2" href="blog.html"><i class="fa fa-angle-right me-2"></i>Latest Blog</a>
                        <a class="text-light" href="contact.html"><i class="fa fa-angle-right me-2"></i>Contact Us</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Newsletter</h4>
                    <form action="">
                        <div class="input-group">
                            <input type="text" class="form-control p-3 border-0" placeholder="Your Email Address">
                            <button class="btn btn-primary">Sign Up</button>
                        </div>
                    </form>
                    <h6 class="text-primary text-uppercase mt-4 mb-3">Follow Us</h6>
                    <div class="d-flex">
                        <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="#"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-light border-top border-secondary py-4">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-md-0">&copy; <a class="text-primary" href="#">Pocket Doctor</a>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">Designed by <a class="text-primary" href="https://htmlcodex.com">HTML Codex</a></p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>
</html>