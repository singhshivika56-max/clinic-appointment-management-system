
<?php
require_once "config.php";

// Read search filters
$patient = trim($_GET["patient"] ?? "");
$doctor = trim($_GET["doctor"] ?? "");
$date = trim($_GET["date"] ?? "");
$status = trim($_GET["status"] ?? "");

$sql = "
    SELECT
        a.appointment_id,
        CONCAT(p.first_name, ' ', p.last_name) AS patient_name,
        CONCAT(d.first_name, ' ', d.last_name) AS doctor_name,
        d.specialization,
        a.appointment_date,
        a.appointment_time,
        a.status,
        a.reason
    FROM appointments a
    INNER JOIN patients p ON a.patient_id = p.patient_id
    INNER JOIN doctors d ON a.doctor_id = d.doctor_id
    WHERE 1 = 1
";

$params = [];

// Filter by patient
if ($patient !== "") {
    $sql .= " AND CONCAT(p.first_name, ' ', p.last_name) LIKE ?";
    $params[] = "%" . $patient . "%";
}

// Filter by doctor
if ($doctor !== "") {
    $sql .= " AND CONCAT(d.first_name, ' ', d.last_name) LIKE ?";
    $params[] = "%" . $doctor . "%";
}

// Filter by appointment date
if ($date !== "") {
    $sql .= " AND a.appointment_date = ?";
    $params[] = $date;
}

// Filter by status
$allowedStatuses = [
    "Scheduled", "Completed", "Cancelled", "No-Show"
];

if (in_array($status, $allowedStatuses, true)) {
    $sql .= " AND a.status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$appointments = $stmt->fetchAll();

require_once "includes/header.php";
?>

<h2 class="fw-bold mb-4">Search Appointments</h2>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">

        <h5 class="mb-3">Filter Appointment Records</h5>

        <form method="GET">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Patient Name</label>
                    <input
                        type="text"
                        name="patient"
                        class="form-control"
                        placeholder="Enter patient name"
                        value="<?= htmlspecialchars($patient) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Doctor Name</label>
                    <input
                        type="text"
                        name="doctor"
                        class="form-control"
                        placeholder="Enter doctor name"
                        value="<?= htmlspecialchars($doctor) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Appointment Date</label>
                    <input
                        type="date"
                        name="date"
                        class="form-control"
                        value="<?= htmlspecialchars($date) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Appointment Status</label>

                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>

                        <?php
                        foreach ($allowedStatuses as $option):
                        ?>
                            <option
                                value="<?= htmlspecialchars($option) ?>"
                                <?= $status === $option ? "selected" : "" ?>
                            >
                                <?= htmlspecialchars($option) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        Search Appointments
                    </button>

                    <a href="search_appointments.php"
                       class="btn btn-secondary">
                        Reset Filters
                    </a>
                </div>

            </div>

        </form>

    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="mb-3">Search Results</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Specialization</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Reason</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($appointments) > 0): ?>

                        <?php foreach ($appointments as $appointment): ?>

                            <tr>
                                <td><?= (int)$appointment["appointment_id"] ?></td>

                                <td>
                                    <?= htmlspecialchars($appointment["patient_name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($appointment["doctor_name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($appointment["specialization"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($appointment["appointment_date"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(substr($appointment["appointment_time"], 0, 5)) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($appointment["status"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($appointment["reason"]) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="text-center">
                                No matching appointments found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="text-muted">
            Total matching appointments: <?= count($appointments) ?>
        </p>

    </div>
</div>

<?php require_once "includes/footer.php"; ?>
