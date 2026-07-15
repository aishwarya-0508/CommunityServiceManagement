<?php
require_once("../config/database.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view.php");
    exit();
}

$volunteer_id = (int)$_GET['id'];

// Check if volunteer exists
$check = $conn->prepare("SELECT volunteer_id FROM volunteers WHERE volunteer_id = ?");
$check->bind_param("i", $volunteer_id);
$check->execute();
$check->store_result();

if ($check->num_rows == 0) {
    $check->close();
    header("Location: view.php");
    exit();
}
$check->close();

// Delete volunteer
$stmt = $conn->prepare("DELETE FROM volunteers WHERE volunteer_id = ?");
$stmt->bind_param("i", $volunteer_id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: view.php?message=Volunteer deleted successfully");
    exit();
} else {
    $stmt->close();
    die("Error deleting volunteer.");
}
?>