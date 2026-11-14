
<?php
require_once "config.php";

$message = "";
$messageType = "success";
$editAppointment = null;

// Fetch patients and doctors for dropdowns
$stmt = $pdo->prepare(
    "SELECT patient_id, first_name, last_name FROM patients ORDER BY first_name"
);
$stmt->execute();
$patients = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT doctor_id, first_name, last_name, specialization FROM doctors ORDER BY first_name"
);
$stmt->execute();
$doctors = $stmt->fetchAll();

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    try {

        // ADD APPOINTMENT
        if ($action === "add" || $action === "update") {

            $patientId = (int)($_POST["patient_id"] ?? 0);
            $doctorId = (int)($_POST["doctor_id"] ?? 0);
            $date = $_POST["appointment_date"] ?? "";
            $time = $_POST["appointment_time"] ?? "";
            $status = $_POST["status"] ?? "Scheduled";
            $reason = trim($_POST["reason"] ?? "");

            $allowedStatuses = [
                "Scheduled", "Completed", "Cancelled", "No-Show"
            ];

            if (
                $patientId <= 0 ||
                $doctorId <= 0 ||
                !$date ||
                !$time ||
                $reason === "" ||
                !in_array($status, $allowedStatuses, true)
            ) {
                throw new Exception("Please complete all appointment fields correctly.");
            }

            if ($action === "add") {

                $sql = "INSERT INTO appointments
                        (patient_id, doctor_id, appointment_date,
                         appointment_time, status, reason)
                        VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $patientId,
                    $doctorId,
                    $date,
                    $time,
                    $status,
                    $reason
                ]);

                $message = "Appointment added successfully!";

            } else {

                $appointmentId = (int)($_POST["appointment_id"] ?? 0);

                $sql = "UPDATE appointments
                        SET patient_id = ?,
                            doctor_id = ?,
                            appointment_date = ?,
                            appointment_time = ?,
                            status = ?,
                            reason = ?
                        WHERE appointment_id = ?";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $patientId,
                    $doctorId,
                    $date,
                    $time,
                    $status,
                    $reason,
                    $appointmentId
                ]);

                $message = "Appointment updated successfully!";
            }
        }

        // DELETE APPOINTMENT
        elseif ($action === "delete") {

            $stmt = $pdo->prepare(
                "DELETE FROM appointments WHERE appointment_id = ?"
            );

            $stmt->execute([(int)$_POST["appointment_id"]]);

            $message = "Appointment deleted successfully!";
        }

    } catch (PDOException $e) {

        if ($e->getCode() === "23000") {
            $message = "This doctor already has an appointment at that date and time, or the selected patient/doctor does not exist.";
        } else {
            $message = "Database operation failed. Please check the appointment details.";
        }

        $messageType = "danger";

    } catch (Exception $e) {

        $message = $e->getMessage();
        $messageType = "danger";
    }
}

// Load appointment for editing
if (isset($_GET["edit"])) {

    $stmt = $pdo->prepare(
        "SELECT * FROM appointments WHERE appointment_id = ?"
    );

    $stmt->execute([(int)$_GET["edit"]]);

    $editAppointment = $stmt->fetch();
}

// Search appointments
$search = trim($_GET["search"] ?? "");

$sql = "
    SELECT
        a.appointment_id,
        a.patient_id,
        a.doctor_id,
        a.appointment_date,
        a.appointment_time,
        a.status,
        a.reason,
        CONCAT(p.first_name, ' ', p.last_name) AS patient_name,
        CONCAT(d.first_name, ' ', d.last_name) AS doctor_name,
        d.specialization
    FROM appointments a
    INNER JOIN patients p ON a.patient_id = p.patient_id
    INNER JOIN doctors d ON a.doctor_id = d.doctor_id
";

if ($search !== "") {

    $term = "%" . $search . "%";

    $sql .= "
        WHERE CONCAT(p.first_name, ' ', p.last_name) LIKE ?
           OR CONCAT(d.first_name, ' ', d.last_name) LIKE ?
           OR d.specialization LIKE ?
           OR a.status LIKE ?
           OR a.reason LIKE ?
    ";

    $sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$term, $term, $term, $term, $term]);

} else {

    $sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}

$appointments = $stmt->fetchAll();

require_once "includes/header.php";
?>

<h2 class="fw-bold mb-4">Appointment Management</h2>

<?php if ($message): ?>
    <div class="alert alert-<?= htmlspecialchars($messageType) ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<!-- Add / Edit Appointment -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-4">

        <h5 class="mb-3">
            <?= $editAppointment ? "Edit Appointment" : "Schedule New Appointment" ?>
        </h5>

        <form method="POST">

            <input type="hidden" name="action"
                   value="<?= $editAppointment ? "update" : "add" ?>">

            <?php if ($editAppointment): ?>
                <input type="hidden" name="appointment_id"
                       value="<?= (int)$editAppointment["appointment_id"] ?>">
            <?php endif; ?>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Select Patient</label>

                    <select name="patient_id" class="form-select" required>
                        <option value="">Choose Patient</option>

                        <?php foreach ($patients as $patient): ?>
                            <option value="<?= (int)$patient["patient_id"] ?>"
                                <?= (isset($editAppointment["patient_id"]) &&
                                     $editAppointment["patient_id"] == $patient["patient_id"])
                                     ? "selected" : "" ?>>

                                <?= htmlspecialchars(
                                    $patient["first_name"] . " " . $patient["last_name"]
                                ) ?>

                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Select Doctor</label>

                    <select name="doctor_id" class="form-select" required>
                        <option value="">Choose Doctor</option>

                        <?php foreach ($doctors as $doctor): ?>
                            <option value="<?= (int)$doctor["doctor_id"] ?>"
                                <?= (isset($editAppointment["doctor_id"]) &&
                                     $editAppointment["doctor_id"] == $doctor["doctor_id"])
                                     ? "selected" : "" ?>>

                                <?= htmlspecialchars(
                                    $doctor["first_name"] . " " .
                                    $doctor["last_name"] . " - " .
                                    $doctor["specialization"]
                                ) ?>

                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Appointment Date</label>

                    <input type="date" name="appointment_date"
                           class="form-control" required
                           value="<?= htmlspecialchars($editAppointment["appointment_date"] ?? "") ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Appointment Time</label>

                    <input type="time" name="appointment_time"
                           class="form-control" required
                           value="<?= htmlspecialchars(
                               isset($editAppointment["appointment_time"])
                               ? substr($editAppointment["appointment_time"], 0, 5)
                               : ""
                           ) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Appointment Status</label>

                    <select name="status" class="form-select" required>

                        <?php
                        $statuses = [
                            "Scheduled", "Completed", "Cancelled", "No-Show"
                        ];

                        $currentStatus = $editAppointment["status"] ?? "Scheduled";
                        ?>

                        <?php foreach ($statuses as $status): ?>
                            <option value="<?= htmlspecialchars($status) ?>"
                                <?= $currentStatus === $status ? "selected" : "" ?>>
                                <?= htmlspecialchars($status) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Reason for Appointment</label>

                    <input type="text" name="reason"
                           class="form-control" maxlength="255"
                           placeholder="Enter reason"
                           required
                           value="<?= htmlspecialchars($editAppointment["reason"] ?? "") ?>">
                </div>

                <div class="col-12">

                    <button type="submit" class="btn btn-primary">
                        <?= $editAppointment ? "Update Appointment" : "Schedule Appointment" ?>
                    </button>

                    <?php if ($editAppointment): ?>
                        <a href="appointments.php" class="btn btn-secondary">
                            Cancel
                        </a>
                    <?php endif; ?>

                </div>

            </div>
        </form>
    </div>
</div>

<!-- Search Appointments -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <form method="GET" class="row g-2">

            <div class="col-md-10">
                <input type="text" name="search"
                       class="form-control"
                       placeholder="Search patient, doctor, specialization, status or reason"
                       value="<?= htmlspecialchars($search) ?>">
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark">
                    Search
                </button>
            </div>

        </form>

    </div>
</div>

<!-- Appointment Records -->
<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="mb-3">Appointment Records</h5>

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
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($appointments) > 0): ?>

                    <?php foreach ($appointments as $appointment): ?>

                        <tr>

                            <td><?= (int)$appointment["appointment_id"] ?></td>
                            <td><?= htmlspecialchars($appointment["patient_name"]) ?></td>
                            <td><?= htmlspecialchars($appointment["doctor_name"]) ?></td>
                            <td><?= htmlspecialchars($appointment["specialization"]) ?></td>
                            <td><?= htmlspecialchars($appointment["appointment_date"]) ?></td>
                            <td><?= htmlspecialchars(substr($appointment["appointment_time"], 0, 5)) ?></td>
                            <td><?= htmlspecialchars($appointment["status"]) ?></td>
                            <td><?= htmlspecialchars($appointment["reason"]) ?></td>

                            <td>

                                <a href="appointments.php?edit=<?= (int)$appointment["appointment_id"] ?>"
                                   class="btn btn-sm btn-warning mb-1">
                                    Edit
                                </a>

                                <form method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this appointment?');">

                                    <input type="hidden" name="action" value="delete">

                                    <input type="hidden" name="appointment_id"
                                           value="<?= (int)$appointment["appointment_id"] ?>">

                                    <button type="submit"
                                            class="btn btn-sm btn-danger mb-1">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="text-center">
                            No appointments found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="text-muted mb-0">
            Total appointments displayed: <?= count($appointments) ?>
        </p>

    </div>
</div>

<?php require_once "includes/footer.php"; ?>
