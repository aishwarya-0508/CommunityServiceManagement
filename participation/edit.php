<?php
require_once("../config/database.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view.php");
    exit();
}

$id = (int)$_GET['id'];
$success = "";
$error = "";

// Fetch participation record
$stmt = $conn->prepare("SELECT * FROM participation WHERE participation_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: view.php");
    exit();
}

$participation = $result->fetch_assoc();

// Fetch volunteers
$volunteers = $conn->query("SELECT volunteer_id, name FROM volunteers ORDER BY name");

// Fetch activities
$activities = $conn->query("SELECT activity_id, activity_name FROM activities ORDER BY activity_name");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $volunteer_id = $_POST["volunteer_id"];
    $activity_id = $_POST["activity_id"];
    $status = $_POST["status"];

    if (empty($volunteer_id) || empty($activity_id) || empty($status)) {

        $error = "All fields are required.";

    } else {

        $update = $conn->prepare("UPDATE participation SET volunteer_id=?, activity_id=?, status=? WHERE participation_id=?");
        $update->bind_param("iisi", $volunteer_id, $activity_id, $status, $id);

        if ($update->execute()) {
            $success = "Participation updated successfully.";
        } else {
            $error = "Unable to update participation.";
        }

        $update->close();
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

<h2>Edit Participation</h2>

<?php if ($success != "") { ?>
<div class="success"><?php echo $success; ?></div>
<?php } ?>

<?php if ($error != "") { ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<label>Volunteer</label>

<select name="volunteer_id" required>

<?php while ($v = $volunteers->fetch_assoc()) { ?>

<option value="<?php echo $v['volunteer_id']; ?>"
<?php if ($participation['volunteer_id'] == $v['volunteer_id']) echo "selected"; ?>>

<?php echo htmlspecialchars($v['name']); ?>

</option>

<?php } ?>

</select>

<label>Activity</label>

<select name="activity_id" required>

<?php while ($a = $activities->fetch_assoc()) { ?>

<option value="<?php echo $a['activity_id']; ?>"
<?php if ($participation['activity_id'] == $a['activity_id']) echo "selected"; ?>>

<?php echo htmlspecialchars($a['activity_name']); ?>

</option>

<?php } ?>

</select>

<label>Status</label>

<select name="status">

<option value="Registered" <?php if ($participation['status']=="Registered") echo "selected"; ?>>Registered</option>

<option value="Attended" <?php if ($participation['status']=="Attended") echo "selected"; ?>>Attended</option>

<option value="Completed" <?php if ($participation['status']=="Completed") echo "selected"; ?>>Completed</option>

</select>

<br><br>

<button type="submit">Update Participation</button>

<a href="view.php">Back</a>

</form>

</div>

<?php include("../includes/footer.php"); ?>