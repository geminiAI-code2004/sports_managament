<?php
require_once __DIR__ . '/db.php';


// CREATE Operation with Image Upload
if (isset($_POST['add_athlete'])) {
    $name     = trim($_POST['person_name']);
    $category = $_POST['sport_category'];
    $status   = $_POST['athlete_status'];
    $notes    = trim($_POST['status_notes']);
    $image    = NULL;

    // File upload logic
    if (isset($_FILES['person_image']) && $_FILES['person_image']['error'] === 0) {
        $img_name = $_FILES['person_image']['name'];
        $img_tmp  = $_FILES['person_image']['tmp_name'];
        $ext      = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
        
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
        if (in_array($ext, $allowed_ext)) {
            $new_img_name = uniqid("IMG-", true) . '.' . $ext;
            $upload_path  = __DIR__ . '/uploads/' . $new_img_name;
            if (move_uploaded_file($img_tmp, $upload_path)) {
                $image = $new_img_name;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO athletes (person_name, image, sport_category, athlete_status, status_notes) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $image, $category, $status, $notes);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}


// SEARCH & READ Operation
$search = $_GET['search'] ?? '';

if (!empty($search)) {
    $searchTerm = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT * FROM athletes WHERE person_name LIKE ? OR sport_category LIKE ? OR athlete_status LIKE ? OR status_notes LIKE ? ORDER BY id DESC");
    $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM athletes ORDER BY id DESC");
}

// METRICS CALCULATION
$totalAthletes  = $conn->query("SELECT COUNT(*) as count FROM athletes")->fetch_assoc()['count'] ?? 0;
$activeAthletes = $conn->query("SELECT COUNT(*) as count FROM athletes WHERE athlete_status = 'Active'")->fetch_assoc()['count'] ?? 0;
$injuredAthletes= $conn->query("SELECT COUNT(*) as count FROM athletes WHERE athlete_status = 'Injured'")->fetch_assoc()['count'] ?? 0;
$leaveAthletes  = $conn->query("SELECT COUNT(*) as count FROM athletes WHERE athlete_status = 'On Leave'")->fetch_assoc()['count'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportsHub - Roster Management</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Design System -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- App Top Header Nav -->
<header class="app-header sticky-top py-3 mb-4">
    <div class="container-fluid px-lg-5">
        <div class="d-flex align-items-center justify-content-between">
            <a href="index.php" class="text-decoration-none d-flex align-items-center gap-3">
                <div class="brand-icon">
                    <i class="bi bi-trophy-fill fs-5"></i>
                </div>
                <div>
                    
                    <span class="text-muted small">Roster Management System</span>
                </div>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="report.php" class="btn btn-app-green px-3 py-2 btn-sm d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-word-fill fs-6"></i>
                    <span>Export Word Document</span>
                </a>
            </div>
        </div>
    </div>
</header>

<main class="container-fluid px-lg-5 pb-5">

    <!-- METRICS OVERVIEW -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card-app stat-widget total p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Total Athletes</span>
                        <h2 class="fw-bold mb-0 mt-1"><?= $totalAthletes ?></h2>
                    </div>
                    <div class="icon-box text-white" style="background-color: #0284c7;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card-app stat-widget active p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Active Status</span>
                        <h2 class="fw-bold mb-0 mt-1" style="color: #10b981;"><?= $activeAthletes ?></h2>
                    </div>
                    <div class="icon-box text-white" style="background-color: #10b981;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card-app stat-widget injured p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Injured Roster</span>
                        <h2 class="fw-bold mb-0 mt-1 text-danger"><?= $injuredAthletes ?></h2>
                    </div>
                    <div class="icon-box bg-danger-subtle text-danger">
                        <i class="bi bi-bandaid-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card-app stat-widget leave p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">On Leave</span>
                        <h2 class="fw-bold mb-0 mt-1 text-warning"><?= $leaveAthletes ?></h2>
                    </div>
                    <div class="icon-box bg-warning-subtle text-warning">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN WORKING GRID -->
    <div class="row g-4">
        <!-- Add Athlete Form Panel -->
        <div class="col-lg-4 col-xl-3">
            <div class="card-app p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-person-plus-fill fs-5" style="color: #0284c7;"></i>
                    <h6 class="fw-bold mb-0">Register New Athlete</h6>
                </div>
                
                <form action="index.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Athlete Name</label>
                        <input type="text" name="person_name" class="form-control form-control-app" placeholder="e.g. Alex Morgan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Profile Picture</label>
                        <input type="file" name="person_image" class="form-control form-control-app" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Sport Category</label>
                        <select name="sport_category" class="form-select form-select-app" required>
                            <option value="Basketball">Basketball</option>
                            <option value="Volleyball">Volleyball</option>
                            <option value="Track & Field">Track & Field</option>
                            <option value="Swimming">Swimming</option>
                            <option value="Badminton">Badminton</option>
                            <option value="Soccer">Soccer</option>
                            <option value="Tennis">Tennis</option>
                            <option value="Coaching Staff">Coaching Staff</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Athlete Status</label>
                        <select name="athlete_status" class="form-select form-select-app" required>
                            <option value="Active">Active</option>
                            <option value="Injured">Injured</option>
                            <option value="Inactive">Inactive</option>
                            <option value="On Leave">On Leave</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Condition Notes</label>
                        <textarea name="status_notes" class="form-control form-control-app" rows="3" placeholder="Fitness condition, injury logs, or notes..." required></textarea>
                    </div>

                    <button type="submit" name="add_athlete" class="btn btn-app-primary w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-plus-lg"></i>
                        <span>Save Athlete Record</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Directory Roster Table Panel -->
        <div class="col-lg-8 col-xl-9">
            <div class="card-app p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <h6 class="fw-bold mb-0">Athlete Directory Roster</h6>
                        <span class="text-muted small">Manage athlete profiles and statuses</span>
                    </div>
                    
                    <!-- Search Control -->
                    <form action="index.php" method="GET" class="d-flex gap-2">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 border"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control form-control-app border-start-0 ps-0" placeholder="Search roster..." value="<?= htmlspecialchars($search) ?>">
                        </div>
                        <button class="btn btn-outline-primary px-3 rounded-2" type="submit">Search</button>
                        <?php if (!empty($search)): ?>
                            <a href="index.php" class="btn btn-outline-secondary rounded-2">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-app align-middle">
                        <thead>
                            <tr>
                                <th>Athlete Profile</th>
                                <th>Sport / Discipline</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <?php 
                                        $sport  = !empty($row['sport_category']) ? $row['sport_category'] : 'Unassigned';
                                        $status = !empty($row['athlete_status'])  ? $row['athlete_status']  : 'Active';

                                        $pillClass = match($status) {
                                            'Active'   => 'pill-success',
                                            'Injured'  => 'pill-danger',
                                            'On Leave' => 'pill-warning',
                                            default    => 'pill-dark'
                                        };
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <?php if (!empty($row['image']) && file_exists(__DIR__ . '/uploads/' . $row['image'])): ?>
                                                    <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['person_name'] ?? 'Athlete Photo') ?>" class="avatar-circle" style="object-fit: cover; width: 48px; height: 48px;">
                                                <?php else: ?>
                                                    <div class="avatar-circle">
                                                        <?= strtoupper(substr($row['person_name'] ?? 'A', 0, 2)) ?>
                                                    </div>
                                                <?php endif; ?>
                                                <span class="fw-bold text-dark"><?= htmlspecialchars($row['person_name'] ?? 'Unnamed') ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="pill-badge pill-sport">
                                                <?= htmlspecialchars($sport) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="pill-badge <?= $pillClass ?>">
                                                <?= htmlspecialchars($status) ?>
                                            </span>
                                        </td>
                                        <td><small class="text-muted"><?= htmlspecialchars($row['status_notes'] ?? '') ?></small></td>
                                        <td class="text-end">
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light border me-1 rounded-2"><i class="bi bi-pencil-fill text-muted"></i></a>
                                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light border text-danger rounded-2" onclick="return confirm('Are you sure you want to delete this athlete?')"><i class="bi bi-trash3-fill"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                        <?= !empty($search) ? 'No athletes found matching "' . htmlspecialchars($search) . '".' : 'No athletes registered in the database yet.' ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>