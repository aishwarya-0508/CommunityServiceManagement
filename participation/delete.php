<?php
require_once("../config/database.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("DELETE FROM participation WHERE participation_id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: view.php?message=Participation deleted successfully");
    exit();
} else {
    die("Unable to delete participation record.");
}

$stmt->close();
?>