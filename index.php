
<?php
require_once "config.php";

// Fetch dashboard statistics
$patientQuery = $pdo->prepare("SELECT COUNT(*) FROM patients");
$patientQuery->execute();
$totalPatients = $patientQuery->fetchColumn();

$doctorQuery = $pdo->prepare("SELECT COUNT(*) FROM doctors");
$doctorQuery->execute();
$totalDoctors = $doctorQuery->fetchColumn();

$appointmentQuery = $pdo->prepare("SELECT COUNT(*) FROM appointments");
$appointmentQuery->execute();
$totalAppointments = $appointmentQuery->fetchColumn();

$upcomingQuery = $pdo->prepare("
    SELECT COUNT(*)
    FROM appointments
    WHERE appointment_date >= CURDATE()
    AND status = 'Scheduled'
");
$upcomingQuery->execute();
$upcomingAppointments = $upcomingQuery->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #153b5b;
        }

        .dashboard-title {
            color: #153b5b;
            font-weight: bold;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            height: 100%;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #153b5b;
        }

        .stat-label {
            color: #6c757d;
        }

        .nav-card {
            border: none;
            border-radius: 14px;
            transition: 0.2s;
            height: 100%;
        }

        .nav-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        .action-link {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-4 py-3">
    <span class="navbar-brand fw-bold">
        Clinic Management System
    </span>
    <span class="text-white">Admin Dashboard</span>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="dashboard-title">Dashboard Overview</h2>
        <p class="text-muted">
            Welcome to your Clinic Appointment Management System.
        </p>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="card stat-card">
                <p class="stat-label">Total Patients</p>
                <div class="stat-number">
                    <?= htmlspecialchars((string)$totalPatients) ?>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card">
                <p class="stat-label">Total Doctors</p>
                <div class="stat-number">
                    <?= htmlspecialchars((string)$totalDoctors) ?>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card">
                <p class="stat-label">Total Appointments</p>
                <div class="stat-number">
                    <?= htmlspecialchars((string)$totalAppointments) ?>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card">
                <p class="stat-label">Upcoming Appointments</p>
                <div class="stat-number">
                    <?= htmlspecialchars((string)$upcomingAppointments) ?>
                </div>
            </div>
        </div>

    </div>

    <!-- Navigation -->
    <h4 class="dashboard-title mb-3">Manage Clinic</h4>

    <div class="row g-4">

        <div class="col-md-4">
            <a href="patients.php" class="action-link">
                <div class="card nav-card p-4">
                    <h5>👥 Patients</h5>
                    <p class="text-muted">
                        Add, view, update and delete patient records.
                    </p>
                    <span class="text-primary fw-bold">Manage Patients →</span>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="doctors.php" class="action-link">
                <div class="card nav-card p-4">
                    <h5>🩺 Doctors</h5>
                    <p class="text-muted">
                        Manage doctor profiles and specializations.
                    </p>
                    <span class="text-primary fw-bold">Manage Doctors →</span>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="appointments.php" class="action-link">
                <div class="card nav-card p-4">
                    <h5>📅 Appointments</h5>
                    <p class="text-muted">
                        Schedule and manage patient appointments.
                    </p>
                    <span class="text-primary fw-bold">Manage Appointments →</span>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="search_appointments.php" class="action-link">
                <div class="card nav-card p-4">
                    <h5>🔍 Search Appointments</h5>
                    <p class="text-muted">
                        Search and filter appointment records.
                    </p>
                    <span class="text-primary fw-bold">Search Records →</span>
                </div>
            </a>
        </div>

    </div>

</div>

<footer class="text-center text-muted py-4">
    Clinic Appointment Management System | DBMS Project
</footer>

</body>
</html>
