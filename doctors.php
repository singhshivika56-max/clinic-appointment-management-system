
<?php
require_once "config.php";

$pageTitle = "Manage Doctors";
$message = "";
$messageType = "success";
$editDoctor = null;

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    try {

        // ADD DOCTOR
        if ($action === "add") {

            $sql = "INSERT INTO doctors
                    (first_name, last_name, specialization, phone, email, consultation_fee)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                trim($_POST["first_name"]),
                trim($_POST["last_name"]),
                trim($_POST["specialization"]),
                trim($_POST["phone"]),
                trim($_POST["email"]),
                $_POST["consultation_fee"]
            ]);

            $message = "Doctor added successfully!";
        }

        // UPDATE DOCTOR
        elseif ($action === "update") {

            $sql = "UPDATE doctors
                    SET first_name = ?,
                        last_name = ?,
                        specialization = ?,
                        phone = ?,
                        email = ?,
                        consultation_fee = ?
                    WHERE doctor_id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                trim($_POST["first_name"]),
                trim($_POST["last_name"]),
                trim($_POST["specialization"]),
                trim($_POST["phone"]),
                trim($_POST["email"]),
                $_POST["consultation_fee"],
                (int)$_POST["doctor_id"]
            ]);

            $message = "Doctor updated successfully!";
        }

        // DELETE DOCTOR
        elseif ($action === "delete") {

            $stmt = $pdo->prepare(
                "DELETE FROM doctors WHERE doctor_id = ?"
            );

            $stmt->execute([(int)$_POST["doctor_id"]]);

            $message = "Doctor deleted successfully!";
        }

    } catch (PDOException $e) {

        if ($e->getCode() === "23000") {
            $message = "This phone/email may already exist, or the doctor has appointments linked to their record.";
        } else {
            $message = "Database operation failed. Please check the entered details.";
        }

        $messageType = "danger";
    }
}

// Fetch doctor for editing
if (isset($_GET["edit"])) {

    $stmt = $pdo->prepare(
        "SELECT * FROM doctors WHERE doctor_id = ?"
    );

    $stmt->execute([(int)$_GET["edit"]]);

    $editDoctor = $stmt->fetch();
}

// Search doctors
$search = trim($_GET["search"] ?? "");

if ($search !== "") {

    $term = "%" . $search . "%";

    $stmt = $pdo->prepare("
        SELECT * FROM doctors
        WHERE first_name LIKE ?
           OR last_name LIKE ?
           OR specialization LIKE ?
           OR phone LIKE ?
        ORDER BY doctor_id DESC
    ");

    $stmt->execute([$term, $term, $term, $term]);

} else {

    $stmt = $pdo->prepare(
        "SELECT * FROM doctors ORDER BY doctor_id DESC"
    );

    $stmt->execute();
}

$doctors = $stmt->fetchAll();

require_once "includes/header.php";
?>

<h2 class="fw-bold mb-4">Doctor Management</h2>

<?php if ($message): ?>
    <div class="alert alert-<?= htmlspecialchars($messageType) ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<!-- Add / Edit Doctor -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-4">

        <h5 class="mb-3">
            <?= $editDoctor ? "Edit Doctor" : "Add New Doctor" ?>
        </h5>

        <form method="POST">

            <input type="hidden" name="action"
                   value="<?= $editDoctor ? "update" : "add" ?>">

            <?php if ($editDoctor): ?>
                <input type="hidden" name="doctor_id"
                       value="<?= (int)$editDoctor["doctor_id"] ?>">
            <?php endif; ?>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name"
                           class="form-control" required
                           value="<?= htmlspecialchars($editDoctor["first_name"] ?? "") ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name"
                           class="form-control" required
                           value="<?= htmlspecialchars($editDoctor["last_name"] ?? "") ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Specialization</label>
                    <input type="text" name="specialization"
                           class="form-control" required
                           placeholder="e.g. Cardiologist"
                           value="<?= htmlspecialchars($editDoctor["specialization"] ?? "") ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone"
                           class="form-control" maxlength="15" required
                           value="<?= htmlspecialchars($editDoctor["phone"] ?? "") ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control" required
                           value="<?= htmlspecialchars($editDoctor["email"] ?? "") ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Consultation Fee (₹)</label>
                    <input type="number" name="consultation_fee"
                           class="form-control" min="0" step="0.01"
                           required
                           value="<?= htmlspecialchars((string)($editDoctor["consultation_fee"] ?? "0.00")) ?>">
                </div>

                <div class="col-12">

                    <button type="submit" class="btn btn-primary">
                        <?= $editDoctor ? "Update Doctor" : "Add Doctor" ?>
                    </button>

                    <?php if ($editDoctor): ?>
                        <a href="doctors.php" class="btn btn-secondary">
                            Cancel
                        </a>
                    <?php endif; ?>

                </div>

            </div>
        </form>
    </div>
</div>

<!-- Search Doctors -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <form method="GET" class="row g-2">

            <div class="col-md-10">
                <input type="text" name="search"
                       class="form-control"
                       placeholder="Search by doctor name, specialization or phone"
                       value="<?= htmlspecialchars($search) ?>">
            </div>

            <div class="col-md-2 d-grid">
                <button class="btn btn-dark">Search</button>
            </div>

        </form>

    </div>
</div>

<!-- Doctor Records -->
<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="mb-3">Doctor Records</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Doctor Name</th>
                        <th>Specialization</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Consultation Fee</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($doctors) > 0): ?>

                    <?php foreach ($doctors as $doctor): ?>

                        <tr>

                            <td><?= (int)$doctor["doctor_id"] ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $doctor["first_name"] . " " . $doctor["last_name"]
                                ) ?>
                            </td>

                            <td><?= htmlspecialchars($doctor["specialization"]) ?></td>
                            <td><?= htmlspecialchars($doctor["phone"]) ?></td>
                            <td><?= htmlspecialchars($doctor["email"]) ?></td>

                            <td>
                                ₹<?= number_format((float)$doctor["consultation_fee"], 2) ?>
                            </td>

                            <td>

                                <a href="doctors.php?edit=<?= (int)$doctor["doctor_id"] ?>"
                                   class="btn btn-sm btn-warning mb-1">
                                    Edit
                                </a>

                                <form method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this doctor?');">

                                    <input type="hidden" name="action" value="delete">

                                    <input type="hidden" name="doctor_id"
                                           value="<?= (int)$doctor["doctor_id"] ?>">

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
                        <td colspan="7" class="text-center">
                            No doctor records found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="text-muted mb-0">
            Total records displayed: <?= count($doctors) ?>
        </p>

    </div>
</div>

<?php require_once "includes/footer.php"; ?>
