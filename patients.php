
<?php
require_once "config.php";

$pageTitle = "Manage Patients";

$message = "";
$messageType = "success";

$editPatient = null;

// Handle Add, Update and Delete
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    try {

        // ADD PATIENT
        if ($action === "add") {

            $sql = "INSERT INTO patients
                    (first_name, last_name, date_of_birth, gender, phone, email, address)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                trim($_POST["first_name"]),
                trim($_POST["last_name"]),
                $_POST["date_of_birth"],
                $_POST["gender"],
                trim($_POST["phone"]),
                trim($_POST["email"]) ?: null,
                trim($_POST["address"]) ?: null
            ]);

            $message = "Patient added successfully!";
        }

        // UPDATE PATIENT
        elseif ($action === "update") {

            $sql = "UPDATE patients
                    SET first_name = ?,
                        last_name = ?,
                        date_of_birth = ?,
                        gender = ?,
                        phone = ?,
                        email = ?,
                        address = ?
                    WHERE patient_id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                trim($_POST["first_name"]),
                trim($_POST["last_name"]),
                $_POST["date_of_birth"],
                $_POST["gender"],
                trim($_POST["phone"]),
                trim($_POST["email"]) ?: null,
                trim($_POST["address"]) ?: null,
                (int)$_POST["patient_id"]
            ]);

            $message = "Patient updated successfully!";
        }

        // DELETE PATIENT
        elseif ($action === "delete") {

            $stmt = $pdo->prepare(
                "DELETE FROM patients WHERE patient_id = ?"
            );

            $stmt->execute([(int)$_POST["patient_id"]]);

            $message = "Patient deleted successfully!";
        }

    } catch (PDOException $e) {

        if ($e->getCode() === "23000") {
            $message = "This phone/email may already exist, or the patient has appointments linked to their record.";
        } else {
            $message = "Database operation failed. Please check the entered details.";
        }

        $messageType = "danger";
    }
}

// Load patient details for editing
if (isset($_GET["edit"])) {

    $stmt = $pdo->prepare(
        "SELECT * FROM patients WHERE patient_id = ?"
    );

    $stmt->execute([(int)$_GET["edit"]]);

    $editPatient = $stmt->fetch();

}

// Search patients
$search = trim($_GET["search"] ?? "");

if ($search !== "") {

    $stmt = $pdo->prepare("
        SELECT * FROM patients
        WHERE first_name LIKE ?
           OR last_name LIKE ?
           OR phone LIKE ?
           OR email LIKE ?
        ORDER BY patient_id DESC
    ");

    $term = "%" . $search . "%";

    $stmt->execute([$term, $term, $term, $term]);

} else {

    $stmt = $pdo->prepare(
        "SELECT * FROM patients ORDER BY patient_id DESC"
    );

    $stmt->execute();
}

$patients = $stmt->fetchAll();

require_once "includes/header.php";
?>

<h2 class="fw-bold mb-4">Patient Management</h2>

<?php if ($message): ?>
    <div class="alert alert-<?= htmlspecialchars($messageType) ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<!-- Add / Edit Patient Form -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-4">

        <h5 class="mb-3">
            <?= $editPatient ? "Edit Patient" : "Add New Patient" ?>
        </h5>

        <form method="POST">

            <input type="hidden" name="action"
                   value="<?= $editPatient ? "update" : "add" ?>">

            <?php if ($editPatient): ?>
                <input type="hidden" name="patient_id"
                       value="<?= (int)$editPatient["patient_id"] ?>">
            <?php endif; ?>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name"
                           class="form-control" required
                           value="<?= htmlspecialchars($editPatient["first_name"] ?? "") ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name"
                           class="form-control" required
                           value="<?= htmlspecialchars($editPatient["last_name"] ?? "") ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth"
                           class="form-control" required
                           value="<?= htmlspecialchars($editPatient["date_of_birth"] ?? "") ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select Gender</option>

                        <?php foreach (["Male", "Female", "Other"] as $gender): ?>
                            <option value="<?= $gender ?>"
                                <?= (($editPatient["gender"] ?? "") === $gender) ? "selected" : "" ?>>
                                <?= $gender ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone"
                           class="form-control" maxlength="15" required
                           value="<?= htmlspecialchars($editPatient["phone"] ?? "") ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="<?= htmlspecialchars($editPatient["email"] ?? "") ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control"
                              rows="2"><?= htmlspecialchars($editPatient["address"] ?? "") ?></textarea>
                </div>

                <div class="col-12">

                    <button type="submit" class="btn btn-primary">
                        <?= $editPatient ? "Update Patient" : "Add Patient" ?>
                    </button>

                    <?php if ($editPatient): ?>
                        <a href="patients.php" class="btn btn-secondary">
                            Cancel
                        </a>
                    <?php endif; ?>

                </div>

            </div>
        </form>
    </div>
</div>

<!-- Search -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <form method="GET" class="row g-2">

            <div class="col-md-10">
                <input type="text" name="search"
                       class="form-control"
                       placeholder="Search by name, phone or email"
                       value="<?= htmlspecialchars($search) ?>">
            </div>

            <div class="col-md-2 d-grid">
                <button class="btn btn-dark">Search</button>
            </div>

        </form>

    </div>
</div>

<!-- Patient Records -->
<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="mb-3">Patient Records</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($patients) > 0): ?>

                    <?php foreach ($patients as $patient): ?>

                        <tr>
                            <td><?= (int)$patient["patient_id"] ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $patient["first_name"] . " " . $patient["last_name"]
                                ) ?>
                            </td>

                            <td><?= htmlspecialchars($patient["date_of_birth"]) ?></td>
                            <td><?= htmlspecialchars($patient["gender"]) ?></td>
                            <td><?= htmlspecialchars($patient["phone"]) ?></td>
                            <td><?= htmlspecialchars($patient["email"] ?? "") ?></td>
                            <td><?= htmlspecialchars($patient["address"] ?? "") ?></td>

                            <td>
                                <a href="patients.php?edit=<?= (int)$patient["patient_id"] ?>"
                                   class="btn btn-sm btn-warning mb-1">
                                    Edit
                                </a>

                                <form method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this patient?');">

                                    <input type="hidden" name="action" value="delete">

                                    <input type="hidden" name="patient_id"
                                           value="<?= (int)$patient["patient_id"] ?>">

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
                        <td colspan="8" class="text-center">
                            No patient records found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="text-muted mb-0">
            Total records displayed: <?= count($patients) ?>
        </p>

    </div>
</div>

<?php require_once "includes/footer.php"; ?>
