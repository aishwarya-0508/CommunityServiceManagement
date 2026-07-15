<?php
require_once("../config/database.php");

$totalVolunteers = 0;
$totalActivities = 0;
$totalParticipation = 0;

// Total Volunteers
$result = $conn->query("SELECT COUNT(*) AS total FROM volunteers");
if ($result) {
    $row = $result->fetch_assoc();
    $totalVolunteers = $row['total'];
}

// Total Activities
$result = $conn->query("SELECT COUNT(*) AS total FROM activities");
if ($result) {
    $row = $result->fetch_assoc();
    $totalActivities = $row['total'];
}

// Total Participation
$result = $conn->query("SELECT COUNT(*) AS total FROM participation");
if ($result) {
    $row = $result->fetch_assoc();
    $totalParticipation = $row['total'];
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

    <h1>Dashboard</h1>

    <div class="dashboard-cards">

        <div class="card">
            <h2>Total Volunteers</h2>
            <p><?php echo $totalVolunteers; ?></p>
        </div>

        <div class="card">
            <h2>Total Activities</h2>
            <p><?php echo $totalActivities; ?></p>
        </div>

        <div class="card">
            <h2>Total Participation</h2>
            <p><?php echo $totalParticipation; ?></p>
        </div>

    </div>

    <div class="quick-links">
        <a href="../volunteers/add.php">Add Volunteer</a>
        <a href="../volunteers/view.php">View Volunteers</a>

        <a href="../activities/add.php">Add Activity</a>
        <a href="../activities/view.php">View Activities</a>

        <a href="../participation/add.php">Assign Participation</a>
        <a href="../participation/view.php">View Participation</a>
    </div>

</div>

<?php include("../includes/footer.php"); ?>