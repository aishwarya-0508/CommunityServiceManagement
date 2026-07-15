<?php
require_once("../config/database.php");

$success = "";
$error = "";

// Fetch Volunteers
$volunteers = $conn->query("SELECT volunteer_id, name FROM volunteers ORDER BY name");

// Fetch Activities
$activities = $conn->query("SELECT activity_id, activity_name FROM activities ORDER BY activity_name");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $volunteer_id = $_POST["volunteer_id"];
    $activity_id = $_POST["activity_id"];
    $status = $_POST["status"];

    if (empty($volunteer_id) || empty($activity_id) || empty($status)) {

        $error = "All fields are required.";

    } else {

        $stmt = $conn->prepare("INSERT INTO participation (volunteer_id, activity_id, status) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $volunteer_id, $activity_id, $status);

        if ($stmt->execute()) {
            $success = "Participation assigned successfully.";
        } else {
            $error = "Unable to assign participation.";
        }

        $stmt->close();
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

<h2>Assign Volunteer to Activity</h2>

<?php if($success!=""){ ?>
<div class="success"><?php echo $success; ?></div>
<?php } ?>

<?php if($error!=""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<label>Volunteer</label>

<select name="volunteer_id" required>

<option value="">Select Volunteer</option>

<?php
$volunteers->data_seek(0);
while($row = $volunteers->fetch_assoc()){
?>

<option value="<?php echo $row['volunteer_id']; ?>">
<?php echo htmlspecialchars($row['name']); ?>
</option>

<?php } ?>

</select>

<label>Activity</label>

<select name="activity_id" required>

<option value="">Select Activity</option>

<?php
$activities->data_seek(0);
while($row = $activities->fetch_assoc()){
?>

<option value="<?php echo $row['activity_id']; ?>">
<?php echo htmlspecialchars($row['activity_name']); ?>
</option>

<?php } ?>

</select>

<label>Status</label>

<select name="status">

<option value="Registered">Registered</option>
<option value="Attended">Attended</option>
<option value="Completed">Completed</option>

</select>

<br><br>

<button type="submit">Assign</button>

</form>

</div>

<?php include("../includes/footer.php"); ?>