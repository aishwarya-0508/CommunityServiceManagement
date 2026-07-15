<?php
require_once("../config/database.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view.php");
    exit();
}

$id = (int)$_GET['id'];
$success = "";
$error = "";

$stmt = $conn->prepare("SELECT * FROM activities WHERE activity_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: view.php");
    exit();
}

$row = $result->fetch_assoc();

$activity_name = $row['activity_name'];
$description = $row['description'];
$activity_date = $row['activity_date'];
$location = $row['location'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $activity_name = trim($_POST["activity_name"]);
    $description = trim($_POST["description"]);
    $activity_date = trim($_POST["activity_date"]);
    $location = trim($_POST["location"]);

    if (
        empty($activity_name) ||
        empty($description) ||
        empty($activity_date) ||
        empty($location)
    ) {

        $error = "All fields are required.";

    } else {

        $update = $conn->prepare("UPDATE activities SET activity_name=?, description=?, activity_date=?, location=? WHERE activity_id=?");
        $update->bind_param(
            "ssssi",
            $activity_name,
            $description,
            $activity_date,
            $location,
            $id
        );

        if ($update->execute()) {
            $success = "Activity updated successfully.";
        } else {
            $error = "Unable to update activity.";
        }

        $update->close();
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

    <h2>Edit Activity</h2>

    <?php if ($success != "") { ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <?php if ($error != "") { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">

        <label>Activity Name</label>
        <input
            type="text"
            name="activity_name"
            value="<?php echo htmlspecialchars($activity_name); ?>"
            required
        >

        <label>Description</label>
        <textarea
            name="description"
            rows="5"
            required><?php echo htmlspecialchars($description); ?></textarea>

        <label>Activity Date</label>
        <input
            type="date"
            name="activity_date"
            value="<?php echo $activity_date; ?>"
            required
        >

        <label>Location</label>
        <input
            type="text"
            name="location"
            value="<?php echo htmlspecialchars($location); ?>"
            required
        >

        <br><br>

        <button type="submit">Update Activity</button>

        <a href="view.php">Back</a>

    </form>

</div>

<?php include("../includes/footer.php"); ?>