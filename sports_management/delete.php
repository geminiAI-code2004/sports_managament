<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Prepared statement to securely delete the record
    $stmt = $conn->prepare("DELETE FROM athletes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to main dashboard
header("Location: index.php");
exit();
?>