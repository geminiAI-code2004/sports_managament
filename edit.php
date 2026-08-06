<?php
include 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit();
}

// FETCH RECORD
$stmt = $conn->prepare("SELECT * FROM athletes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$record) {
    header("Location: index.php");
    exit();
}

// UPDATE OPERATION
if (isset($_POST['update_athlete'])) {
    $name     = trim($_POST['person_name']);
    $category = $_POST['sport_category'];
    $status   = $_POST['athlete_status'];
    $notes    = trim($_POST['status_notes']);
    $image    = $record['image']; // Keep existing image by default

    // Check if new image was uploaded
    if (isset($_FILES['person_image']) && $_FILES['person_image']['error'] === 0) {
        $img_name = $_FILES['person_image']['name'];
        $img_tmp  = $_FILES['person_image']['tmp_name'];
        $ext      = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
        if (in_array($ext, $allowed_ext)) {
            // Unlink old image if present
            if (!empty($record['image']) && file_exists(__DIR__ . '/uploads/' . $record['image'])) {
                unlink(__DIR__ . '/uploads/' . $record['image']);
            }

            $new_img_name = uniqid("IMG-", true) . '.' . $ext;
            if (move_uploaded_file($img_tmp, __DIR__ . '/uploads/' . $new_img_name)) {
                $image = $new_img_name;
            }
        }
    }

    $stmt = $conn->prepare("UPDATE athletes SET person_name = ?, image = ?, sport_category = ?, athlete_status = ?, status_notes = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $name, $image, $category, $status, $notes, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Athlete - Sports Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="fw-bold mb-0">Edit Athlete Details</h5>
                    <a href="index.php" class="btn btn-sm btn-outline-secondary rounded-pill">Back to Dashboard</a>
                </div>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Athlete Name</label>
                        <input type="text" name="person_name" class="form-control" value="<?= htmlspecialchars($record['person_name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Sport / Department</label>
                        <select name="sport_category" class="form-select" required>
                            <?php 
                            $sports = ['Basketball', 'Volleyball', 'Track & Field', 'Swimming', 'Badminton', 'Soccer', 'Tennis', 'Coaching Staff'];
                            foreach ($sports as $sport): 
                            ?>
                                <option value="<?= htmlspecialchars($sport) ?>" <?= $record['sport_category'] === $sport ? 'selected' : '' ?>><?= htmlspecialchars($sport) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Change Photo (Optional)</label>
                        <input type="file" name="person_image" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="athlete_status" class="form-select" required>
                            <?php 
                            $statuses = ['Active', 'Injured', 'Inactive', 'On Leave'];
                            foreach ($statuses as $stat): 
                            ?>
                                <option value="<?= $stat ?>" <?= $record['athlete_status'] === $stat ? 'selected' : '' ?>><?= $stat ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Remarks & Notes</label>
                        <textarea name="status_notes" class="form-control" rows="3" required><?= htmlspecialchars($record['status_notes']) ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="update_athlete" class="btn btn-custom-primary w-100">Update Record</button>
                        <a href="index.php" class="btn btn-light border w-100">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>