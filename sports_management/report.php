<?php
include 'db.php';

$result = $conn->query("SELECT * FROM athletes ORDER BY id DESC");
$filename = "Sports_Management_Report_" . date('Y-m-d') . ".doc";

header("Content-Type: application/vnd.ms-word");
header("Content-Disposition: attachment;Filename=" . $filename);
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #dddddd; padding: 8px; text-align: left; }
        th { background-color: #2563eb; color: white; }
    </style>
</head>
<body>
    <h2>Sports Management Directory Report</h2>
    <p>Generated: <?= date('F j, Y') ?></p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Sport</th>
                <th>Status</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><b><?= htmlspecialchars($row['person_name']) ?></b></td>
                    <td><?= htmlspecialchars($row['sport_category']) ?></td>
                    <td><?= htmlspecialchars($row['athlete_status']) ?></td>
                    <td><?= htmlspecialchars($row['status_notes']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>