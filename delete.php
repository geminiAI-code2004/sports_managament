<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch record to check for image file
    $stmt = $conn->prepare("SELECT image FROM athletes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Delete image file if exists
    if (!empty($result['image']) && file_exists(__DIR__ . '/uploads/' . $result['image'])) {
        unlink(__DIR__ . '/uploads/' . $result['image']);
    }

    // Securely delete the record
    $stmt = $conn->prepare("DELETE FROM athletes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php");
exit();
?>