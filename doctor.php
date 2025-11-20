<?php
// Include database connection at the top
include 'db.php';

// Get doctor information from database
$doctor_email = "dr.jinnah@hospital.com"; // In real app, this would come from session/login

$doctor_sql = "SELECT * FROM doctors WHERE email = '$doctor_email'";
$doctor_result = $conn->query($doctor_sql);

if ($doctor_result->num_rows > 0) {
    $doctor = $doctor_result->fetch_assoc();
    $doctor_name = $doctor['name'];
    $department = $doctor['department'];
} else {
    // Fallback to default values if doctor not found
    $doctor_name = "Dr. Jinnah";
    $department = "Cardiology";
    $doctor = [
        'name' => $doctor_name,
        'department' => $department,
        'specialization' => 'Cardiology Specialist',
        'qualifications' => 'MBBS, MD - Cardiology',
        'experience_years' => 15,
        'consultation_fee' => 100.00,
        'phone' => '+92 300 1234567',
        'address' => 'Medical Center, Cardiology Department, Karachi, Pakistan',
        'bio' => 'Dr. Jinnah is a highly experienced cardiologist with over 15 years of practice. He specializes in interventional cardiology and has performed numerous successful heart surgeries. He is dedicated to providing the best possible care to his patients.',
        'availability_days' => 'Mon-Fri',
        'availability_start_time' => '09:00:00',
        'availability_end_time' => '17:00:00',
        'languages' => 'English, Urdu, Hindi'
    ];
}

// Handle form submissions FIRST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update prescription
    if (isset($_POST['update_prescription'])) {
        $appointment_id = $conn->real_escape_string($_POST['appointment_id']);
        $prescription = $conn->real_escape_string($_POST['prescription']);
        
        $sql = "UPDATE appointments SET prescription = '$prescription' WHERE id = '$appointment_id'";
        
        if ($conn->query($sql) === TRUE) {
            $success_message = "Prescription updated successfully!";
        } else {
            $error_message = "Error updating prescription: " . $conn->error;
        }
    }
    
     // Update appointment status
    if (isset($_POST['update_status'])) {
        $appointment_id = $conn->real_escape_string($_POST['appointment_id']);
        $status = $conn->real_escape_string($_POST['status']);
        
        $sql = "UPDATE appointments SET status = '$status' WHERE id = '$appointment_id'";
        
        if ($conn->query($sql) === TRUE) {
            $success_message = "Appointment status updated successfully!";
        } else {
            $error_message = "Error updating status: " . $conn->error;
        }
    }
    
    // Update doctor profile - FIXED VERSION
    if (isset($_POST['update_profile'])) {
        $phone = $conn->real_escape_string($_POST['phone']);
        $address = $conn->real_escape_string($_POST['address']);
        $bio = $conn->real_escape_string($_POST['bio']);
        $availability_days = $conn->real_escape_string($_POST['availability_days']);
        $availability_start_time = $conn->real_escape_string($_POST['availability_start_time']);
        $availability_end_time = $conn->real_escape_string($_POST['availability_end_time']);
        $languages = $conn->real_escape_string($_POST['languages']);
        
        // Build UPDATE query
        $sql = "UPDATE doctors SET 
                phone = '$phone', 
                address = '$address', 
                bio = '$bio', 
                availability_days = '$availability_days',
                availability_start_time = '$availability_start_time',
                availability_end_time = '$availability_end_time',
                languages = '$languages'
                WHERE email = '$doctor_email'";
        
        // Debug: Uncomment to see the SQL query
        // echo "Debug SQL: " . $sql . "<br>";
        
        if ($conn->query($sql) === TRUE) {
            if ($conn->affected_rows > 0) {
                $success_message = "✅ Profile updated successfully! Changes saved to database.";
            } else {
                $error_message = "ℹ️ No changes detected or profile already up to date.";
            }
        } else {
            $error_message = "❌ Database error: " . $conn->error;
        }
    }
}

// Load doctor data AFTER potential updates
$doctor_sql = "SELECT * FROM doctors WHERE email = '$doctor_email'";
$doctor_result = $conn->query($doctor_sql);

if ($doctor_result->num_rows > 0) {
    $doctor = $doctor_result->fetch_assoc();
    $doctor_name = $doctor['name'];
    $department = $doctor['department'];
} else {
    die("Doctor not found in database!");
}


// Get doctor's appointments
$appointments_sql = "SELECT * FROM appointments WHERE doctor = '$doctor_name' AND department = '$department' ORDER BY appointment_date DESC, appointment_time DESC";
$appointments_result = $conn->query($appointments_sql);

$appointments = [];
if ($appointments_result->num_rows > 0) {
    while($row = $appointments_result->fetch_assoc()) {
        $appointments[] = $row;
    }
}

// Get statistics
$stats_sql = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'BOOKED' THEN 1 ELSE 0 END) as booked,
    SUM(CASE WHEN status = 'COMPLETED' THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN status = 'CANCELLED' THEN 1 ELSE 0 END) as cancelled,
    SUM(CASE WHEN appointment_date = CURDATE() THEN 1 ELSE 0 END) as today
    FROM appointments 
    WHERE doctor = '$doctor_name' AND department = '$department'";

$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Pocket Doctor - Doctor Portal</title>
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
        .appointment-card {
            transition: all 0.3s;
            border-left: 4px solid #0d6efd;
        }
        .appointment-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .appointment-card.booked {
            border-left-color: #ffc107;
        }
        .appointment-card.completed {
            border-left-color: #198754;
        }
        .appointment-card.cancelled {
            border-left-color: #dc3545;
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        .doctor-profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 4px solid #0d6efd;
        }
        .stats-card {
            background: linear-gradient(135deg, #0d6efd 0%, #6f42c1 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
        }
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0;
        }
        .action-btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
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
                                <a href="admin.php" class="dropdown-item">Admin</a>
                                <a href="team.html" class="dropdown-item">The Team</a>
                                <a href="doctor.php" class="dropdown-item active">Doctor</a>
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

    <!-- Doctor Portal Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <!-- Success/Error Messages -->
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $success_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Doctor Profile Section -->
            <div class="row mb-5">
                <div class="col-md-4 text-center">
                    <h3><?php echo $doctor['name']; ?></h3>
                    <p class="text-primary mb-1"><?php echo isset($doctor['specialization']) ? $doctor['specialization'] : $doctor['department'] . ' Specialist'; ?></p>
                    <p class="text-muted"><?php echo isset($doctor['qualifications']) ? $doctor['qualifications'] : 'MBBS, MD'; ?></p>
                    <div class="d-flex justify-content-center">
                        <button class="btn btn-primary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit me-1"></i> Edit Profile
                        </button>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <h5>Today</h5>
                                <p class="stats-number"><?php echo $stats['today'] ?? 0; ?></p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <h5>Active</h5>
                                <p class="stats-number"><?php echo $stats['booked'] ?? 0; ?></p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <h5>Completed</h5>
                                <p class="stats-number"><?php echo $stats['completed'] ?? 0; ?></p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card">
                                <h5>Total</h5>
                                <p class="stats-number"><?php echo $stats['total'] ?? 0; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-light p-4 rounded">
                        <h5 class="mb-3">About Me</h5>
                        <p><?php echo isset($doctor['bio']) ? $doctor['bio'] : 'Professional healthcare provider dedicated to patient care.'; ?></p>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p><strong>Department:</strong> <?php echo $doctor['department']; ?></p>
                                <p><strong>Specialization:</strong> <?php echo isset($doctor['specialization']) ? $doctor['specialization'] : $doctor['department']; ?></p>
                                <p><strong>Experience:</strong> <?php echo isset($doctor['experience_years']) ? $doctor['experience_years'] : '10'; ?>+ Years</p>
                                <p><strong>Qualifications:</strong> <?php echo isset($doctor['qualifications']) ? $doctor['qualifications'] : 'MBBS, MD'; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Consultation Fee:</strong> Rs. <?php echo isset($doctor['consultation_fee']) ? $doctor['consultation_fee'] : '100'; ?></p>
                                <p><strong>Languages:</strong> <?php echo isset($doctor['languages']) ? $doctor['languages'] : 'English, Urdu'; ?></p>
                                <p><strong>Availability:</strong> <?php echo isset($doctor['availability_days']) ? $doctor['availability_days'] : 'Mon-Fri'; ?>, <?php echo isset($doctor['availability_start_time']) ? date('h:i A', strtotime($doctor['availability_start_time'])) : '9:00 AM'; ?> - <?php echo isset($doctor['availability_end_time']) ? date('h:i A', strtotime($doctor['availability_end_time'])) : '5:00 PM'; ?></p>
                                <p><strong>Phone:</strong> <?php echo isset($doctor['phone']) ? $doctor['phone'] : '+92 300 1234567'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appointment Management Section -->
            <div class="row">
                <div class="col-12">
                    <div class="mb-4">
                        <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Appointment Management</h5>
                        <h1 class="display-6">Manage Your Appointments</h1>
                    </div>

                    <!-- Appointments List -->
                    <div class="row" id="appointmentsList">
                        <?php if (empty($appointments)): ?>
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    <h5>No appointments found</h5>
                                    <p class="mb-0">You don't have any appointments scheduled yet.</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($appointments as $appointment): ?>
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card appointment-card <?php echo strtolower($appointment['status']); ?> h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="badge 
                                                    <?php 
                                                    if ($appointment['status'] == 'BOOKED') echo 'bg-warning';
                                                    elseif ($appointment['status'] == 'COMPLETED') echo 'bg-success';
                                                    else echo 'bg-danger';
                                                    ?> 
                                                    status-badge">
                                                    <?php echo $appointment['status']; ?>
                                                </span>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#prescriptionModal<?php echo $appointment['id']; ?>">
                                                            <i class="fas fa-prescription me-2"></i>Write Prescription
                                                        </a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $appointment['id']; ?>, 'COMPLETED')">
                                                            <i class="fas fa-check me-2"></i>Mark Completed
                                                        </a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $appointment['id']; ?>, 'CANCELLED')">
                                                            <i class="fas fa-times me-2"></i>Cancel
                                                        </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <h5 class="card-title"><?php echo $appointment['patient_name']; ?></h5>
                                            <p class="card-text mb-1"><i class="fas fa-envelope me-2 text-primary"></i><?php echo $appointment['patient_email']; ?></p>
                                            <p class="card-text mb-1"><i class="fas fa-calendar me-2 text-primary"></i><?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?></p>
                                            <p class="card-text mb-1"><i class="fas fa-clock me-2 text-primary"></i><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></p>
                                            <hr>
                                            <p class="card-text"><strong>Purpose:</strong> <?php echo $appointment['purpose']; ?></p>
                                            <?php if (!empty($appointment['prescription'])): ?>
                                                <p class="card-text"><strong>Prescription:</strong> <?php echo $appointment['prescription']; ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Prescription Modal for each appointment -->
                                <div class="modal fade" id="prescriptionModal<?php echo $appointment['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Write Prescription for <?php echo $appointment['patient_name']; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="doctor.php">
                                                <div class="modal-body">
                                                    <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">Prescription</label>
                                                        <textarea class="form-control" name="prescription" rows="6" placeholder="Enter prescription details..."><?php echo $appointment['prescription']; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" name="update_prescription" class="btn btn-primary">Save Prescription</button>
                                                </div>
                                            </form>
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
    <!-- Doctor Portal End -->

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Profile - <?php echo $doctor['name']; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="doctor.php">
                    <div class="modal-body">
                        <input type="hidden" name="update_profile" value="1">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" value="<?php echo isset($doctor['phone']) ? $doctor['phone'] : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Availability Days</label>
                                <input type="text" class="form-control" name="availability_days" value="<?php echo isset($doctor['availability_days']) ? $doctor['availability_days'] : 'Mon-Fri'; ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Time</label>
                                <input type="time" class="form-control" name="availability_start_time" value="<?php echo isset($doctor['availability_start_time']) ? $doctor['availability_start_time'] : '09:00'; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">End Time</label>
                                <input type="time" class="form-control" name="availability_end_time" value="<?php echo isset($doctor['availability_end_time']) ? $doctor['availability_end_time'] : '17:00'; ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Languages</label>
                            <input type="text" class="form-control" name="languages" value="<?php echo isset($doctor['languages']) ? $doctor['languages'] : 'English, Urdu'; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="3" required><?php echo isset($doctor['address']) ? $doctor['address'] : ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bio</label>
                            <textarea class="form-control" name="bio" rows="4" required><?php echo isset($doctor['bio']) ? $doctor['bio'] : ''; ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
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
    function updateStatus(appointmentId, status) {
        if (confirm('Are you sure you want to update this appointment status?')) {
            // Create a form and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'doctor.php';
            
            const appointmentIdInput = document.createElement('input');
            appointmentIdInput.type = 'hidden';
            appointmentIdInput.name = 'appointment_id';
            appointmentIdInput.value = appointmentId;
            
            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = status;
            
            const submitInput = document.createElement('input');
            submitInput.type = 'hidden';
            submitInput.name = 'update_status';
            submitInput.value = '1';
            
            form.appendChild(appointmentIdInput);
            form.appendChild(statusInput);
            form.appendChild(submitInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    }
    </script>
</body>
</html>