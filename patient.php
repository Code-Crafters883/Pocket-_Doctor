<?php
// Include database connection
include 'db.php';

// Start session and check if patient is logged in
session_start();
if (!isset($_SESSION['patient_id'])) {
    // For demo purposes, let's create a session if not exists
    $_SESSION['patient_id'] = 1;
    $_SESSION['patient_name'] = "Demo Patient";
    $_SESSION['patient_email'] = "patient@example.com";
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Book appointment
    if (isset($_POST['book_appointment'])) {
        $doctor_id = $conn->real_escape_string($_POST['doctor_id']);
        $appointment_date = $conn->real_escape_string($_POST['appointment_date']);
        $appointment_time = $conn->real_escape_string($_POST['appointment_time']);
        $purpose = $conn->real_escape_string($_POST['purpose']);
        
        // Get doctor details
        $doctor_sql = "SELECT * FROM doctors WHERE id = '$doctor_id'";
        $doctor_result = $conn->query($doctor_sql);
        $doctor = $doctor_result->fetch_assoc();
        
        $sql = "INSERT INTO appointments (patient_name, patient_email, doctor, department, appointment_date, appointment_time, purpose, status) 
                VALUES ('" . $_SESSION['patient_name'] . "', '" . $_SESSION['patient_email'] . "', '" . $doctor['name'] . "', '" . $doctor['department'] . "', '$appointment_date', '$appointment_time', '$purpose', 'BOOKED')";
        
        if ($conn->query($sql) === TRUE) {
            $success_message = "Appointment booked successfully!";
        } else {
            $error_message = "Error booking appointment: " . $conn->error;
        }
    }
    
    // Cancel appointment
    if (isset($_POST['cancel_appointment'])) {
        $appointment_id = $conn->real_escape_string($_POST['appointment_id']);
        
        $sql = "UPDATE appointments SET status = 'CANCELLED' WHERE id = '$appointment_id' AND patient_email = '" . $_SESSION['patient_email'] . "'";
        
        if ($conn->query($sql) === TRUE) {
            $success_message = "Appointment cancelled successfully!";
        } else {
            $error_message = "Error cancelling appointment: " . $conn->error;
        }
    }
    
    // Logout
    if (isset($_POST['logout'])) {
        session_destroy();
        header("Location: index.html");
        exit();
    }
}

// Get all data for patient portal
// Get all doctors
$doctors_sql = "SELECT * FROM doctors ORDER BY name";
$doctors_result = $conn->query($doctors_sql);
$doctors = [];
if ($doctors_result->num_rows > 0) {
    while($row = $doctors_result->fetch_assoc()) {
        $doctors[] = $row;
    }
}

// Get patient appointments
$appointments_sql = "SELECT * FROM appointments WHERE patient_email = '" . $_SESSION['patient_email'] . "' ORDER BY appointment_date DESC, appointment_time DESC";
$appointments_result = $conn->query($appointments_sql);
$appointments = [];
if ($appointments_result->num_rows > 0) {
    while($row = $appointments_result->fetch_assoc()) {
        $appointments[] = $row;
    }
}

// Get upcoming appointments
$upcoming_sql = "SELECT * FROM appointments WHERE patient_email = '" . $_SESSION['patient_email'] . "' AND appointment_date >= CURDATE() AND status = 'BOOKED' ORDER BY appointment_date ASC, appointment_time ASC";
$upcoming_result = $conn->query($upcoming_sql);
$upcoming_appointments = [];
if ($upcoming_result->num_rows > 0) {
    while($row = $upcoming_result->fetch_assoc()) {
        $upcoming_appointments[] = $row;
    }
}

// Get appointment statistics
$total_appointments = count($appointments);
$upcoming_count = count($upcoming_appointments);
$completed_count = 0;
$cancelled_count = 0;

foreach($appointments as $appt) {
    if ($appt['status'] == 'COMPLETED') $completed_count++;
    if ($appt['status'] == 'CANCELLED') $cancelled_count++;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Pocket Doctor - Patient Portal</title>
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
        .patient-card {
            transition: all 0.3s;
            border-left: 4px solid #0d6efd;
        }
        .patient-card:hover {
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
        .doctor-card {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        .doctor-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateY(-3px);
        }
        .appointment-card {
            border-left: 4px solid #0d6efd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            background-color: #f8f9fa;
        }
        .menu-card {
            transition: all 0.3s;
            height: 100%;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .menu-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #0d6efd;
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
                                <a href="patient.php" class="dropdown-item">Patient Portal</a>
                                <a href="admin.php" class="dropdown-item">Admin Portal</a>
                                <a href="team.html" class="dropdown-item">The Team</a>
                                <a href="doctor.php" class="dropdown-item">Doctor Portal</a>
                                <a href="appointment.php" class="dropdown-item">Appointment</a>
                                <a href="search.html" class="dropdown-item">Search</a>
                            </div>
                        </div>
                        <a href="contact.html" class="nav-item nav-link">Contact</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo $_SESSION['patient_name']; ?>
                            </a>
                            <div class="dropdown-menu m-0">
                                <a href="patient.php" class="dropdown-item active">Patient Portal</a>
                                <form method="POST" action="patient.php" class="d-inline">
                                    <button type="submit" name="logout" class="dropdown-item">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Patient Portal Start -->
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

            <!-- Patient Header -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Patient Portal</h5>
                            <h1 class="display-6">Welcome, <?php echo $_SESSION['patient_name']; ?></h1>
                            <p class="text-muted">Manage your appointments and healthcare needs</p>
                        </div>
                        <div>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
                                <i class="fas fa-calendar-plus me-1"></i> Book Appointment
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-5">
                <div class="col-md-3 col-6 mb-3">
                    <div class="stats-card">
                        <h6>Total Appointments</h6>
                        <p class="stats-number"><?php echo $total_appointments; ?></p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stats-card">
                        <h6>Upcoming</h6>
                        <p class="stats-number"><?php echo $upcoming_count; ?></p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stats-card">
                        <h6>Completed</h6>
                        <p class="stats-number"><?php echo $completed_count; ?></p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stats-card">
                        <h6>Cancelled</h6>
                        <p class="stats-number"><?php echo $cancelled_count; ?></p>
                    </div>
                </div>
            </div>

            <!-- Patient Menu -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card patient-card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-bars me-2"></i> Patient Menu</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <!-- 1. View Doctors -->
                                <div class="col-lg-2 col-md-4 col-6 mb-4">
                                    <div class="card menu-card border-0 shadow-sm">
                                        <div class="card-body">
                                            <div class="menu-icon">
                                                <i class="fas fa-user-md"></i>
                                            </div>
                                            <h6 class="card-title">View Doctors</h6>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#viewDoctorsSection">
                                                Open
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- 2. Book Appointment -->
                                <div class="col-lg-2 col-md-4 col-6 mb-4">
                                    <div class="card menu-card border-0 shadow-sm">
                                        <div class="card-body">
                                            <div class="menu-icon">
                                                <i class="fas fa-calendar-plus"></i>
                                            </div>
                                            <h6 class="card-title">Book Appointment</h6>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
                                                Book Now
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- 3. Cancel Appointment -->
                                <div class="col-lg-2 col-md-4 col-6 mb-4">
                                    <div class="card menu-card border-0 shadow-sm">
                                        <div class="card-body">
                                            <div class="menu-icon">
                                                <i class="fas fa-calendar-times"></i>
                                            </div>
                                            <h6 class="card-title">Cancel Appointment</h6>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#myAppointmentsSection">
                                                Manage
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- 4. View My Appointments -->
                                <div class="col-lg-2 col-md-4 col-6 mb-4">
                                    <div class="card menu-card border-0 shadow-sm">
                                        <div class="card-body">
                                            <div class="menu-icon">
                                                <i class="fas fa-list-alt"></i>
                                            </div>
                                            <h6 class="card-title">My Appointments</h6>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#myAppointmentsSection">
                                                View All
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- 5. Logout -->
                                <div class="col-lg-2 col-md-4 col-6 mb-4">
                                    <div class="card menu-card border-0 shadow-sm">
                                        <div class="card-body">
                                            <div class="menu-icon text-danger">
                                                <i class="fas fa-sign-out-alt"></i>
                                            </div>
                                            <h6 class="card-title">Logout</h6>
                                            <form method="POST" action="patient.php" class="d-inline">
                                                <button type="submit" name="logout" class="btn btn-sm btn-outline-danger">
                                                    Logout
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View Doctors Section -->
            <div class="row mb-5 collapse" id="viewDoctorsSection">
                <div class="col-12">
                    <div class="card patient-card">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-user-md me-2"></i> Available Doctors</h5>
                            <button class="btn btn-sm btn-light" data-bs-toggle="collapse" data-bs-target="#viewDoctorsSection">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php if (empty($doctors)): ?>
                                    <div class="col-12">
                                        <p class="text-muted text-center">No doctors available</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($doctors as $doctor): ?>
                                        <div class="col-md-6 mb-4">
                                            <div class="doctor-card">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <h5 class="mb-1">Dr. <?php echo $doctor['name']; ?></h5>
                                                        <p class="mb-1 text-muted"><?php echo $doctor['department']; ?></p>
                                                        <p class="mb-1"><small><?php echo $doctor['specialization']; ?></small></p>
                                                        <p class="mb-1"><i class="fas fa-graduation-cap me-1"></i><?php echo $doctor['qualifications']; ?></p>
                                                        <p class="mb-1"><i class="fas fa-briefcase me-1"></i><?php echo $doctor['experience_years']; ?> years experience</p>
                                                        <p class="mb-1"><i class="fas fa-language me-1"></i><?php echo $doctor['languages']; ?></p>
                                                        <p class="mb-0"><strong>Fee: Rs. <?php echo $doctor['consultation_fee']; ?></strong></p>
                                                    </div>
                                                    <div class="col-md-4 text-end">
                                                        <button class="btn btn-primary btn-sm mt-3" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#bookAppointmentModal"
                                                                data-doctor-id="<?php echo $doctor['id']; ?>"
                                                                data-doctor-name="<?php echo $doctor['name']; ?>">
                                                            <i class="fas fa-calendar-plus me-1"></i> Book
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Appointments Section -->
            <div class="row collapse show" id="myAppointmentsSection">
                <div class="col-12">
                    <div class="card patient-card">
                        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-list-alt me-2"></i> My Appointments</h5>
                            <button class="btn btn-sm btn-light" data-bs-toggle="collapse" data-bs-target="#myAppointmentsSection">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Doctor</th>
                                            <th>Department</th>
                                            <th>Date & Time</th>
                                            <th>Purpose</th>
                                            <th>Status</th>
                                            <th>Actions</th>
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
                                                    <td><strong>Dr. <?php echo $appointment['doctor']; ?></strong></td>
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
                                                    <td>
                                                        <?php if ($appointment['status'] == 'BOOKED'): ?>
                                                            <form method="POST" action="patient.php" class="d-inline">
                                                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                                <button type="submit" name="cancel_appointment" class="btn btn-sm btn-outline-danger action-btn" 
                                                                        onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                                                    <i class="fas fa-times me-1"></i> Cancel
                                                                </button>
                                                            </form>
                                                        <?php else: ?>
                                                            <span class="text-muted">No actions</span>
                                                        <?php endif; ?>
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
    <!-- Patient Portal End -->

    <!-- Book Appointment Modal -->
    <div class="modal fade" id="bookAppointmentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Book New Appointment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="patient.php">
                    <div class="modal-body">
                        <input type="hidden" name="book_appointment" value="1">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Select Doctor *</label>
                                <select class="form-select" name="doctor_id" id="doctorSelect" required>
                                    <option value="">Select Doctor</option>
                                    <?php foreach ($doctors as $doctor): ?>
                                        <option value="<?php echo $doctor['id']; ?>" data-fee="<?php echo $doctor['consultation_fee']; ?>">
                                            Dr. <?php echo $doctor['name']; ?> - <?php echo $doctor['department']; ?> (Rs. <?php echo $doctor['consultation_fee']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Consultation Fee</label>
                                <input type="text" class="form-control" id="consultationFee" value="" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Appointment Date *</label>
                                <input type="date" class="form-control" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Appointment Time *</label>
                                <select class="form-select" name="appointment_time" required>
                                    <option value="">Select Time</option>
                                    <option value="09:00:00">9:00 AM</option>
                                    <option value="10:00:00">10:00 AM</option>
                                    <option value="11:00:00">11:00 AM</option>
                                    <option value="12:00:00">12:00 PM</option>
                                    <option value="14:00:00">2:00 PM</option>
                                    <option value="15:00:00">3:00 PM</option>
                                    <option value="16:00:00">4:00 PM</option>
                                    <option value="17:00:00">5:00 PM</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Purpose of Visit *</label>
                            <textarea class="form-control" name="purpose" rows="3" required placeholder="Please describe the reason for your visit..."></textarea>
                        </div>
                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                Please arrive 15 minutes before your scheduled appointment time. 
                                Cancellations must be made at least 24 hours in advance.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Book Appointment</button>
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
    
    <script>
        // Update consultation fee when doctor is selected
        document.getElementById('doctorSelect').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const fee = selectedOption.getAttribute('data-fee') || '0';
            document.getElementById('consultationFee').value = 'Rs. ' + fee;
        });

        // Set doctor when booking from doctor card
        document.addEventListener('DOMContentLoaded', function() {
            const bookButtons = document.querySelectorAll('[data-doctor-id]');
            bookButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const doctorId = this.getAttribute('data-doctor-id');
                    const doctorName = this.getAttribute('data-doctor-name');
                    
                    document.getElementById('doctorSelect').value = doctorId;
                    
                    // Trigger change event to update fee
                    const event = new Event('change');
                    document.getElementById('doctorSelect