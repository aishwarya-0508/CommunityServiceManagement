<?php
require_once("../config/database.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("DELETE FROM activities WHERE activity_id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: view.php?message=Activity deleted successfully");
    exit();
} else {
    die("Unable to delete activity.");
}
?>