<?php
require_once("../config/database.php");

$success = "";
$error = "";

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

    } elseif (strtotime($activity_date) < strtotime(date("Y-m-d"))) {

        $error = "Activity date cannot be in the past.";

    } else {

        $stmt = $conn->prepare("INSERT INTO activities(activity_name, description, activity_date, location) VALUES (?, ?, ?, ?)");
        $stmt->bind_param(
            "ssss",
            $activity_name,
            $description,
            $activity_date,
            $location
        );

        if ($stmt->execute()) {

            $success = "Activity added successfully.";

        } else {

            $error = "Unable to add activity.";

        }

        $stmt->close();
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

    <h2>Add Activity</h2>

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
            required
        >

        <label>Description</label>
        <textarea
            name="description"
            rows="5"
            required
        ></textarea>

        <label>Activity Date</label>
        <input
            type="date"
            name="activity_date"
            required
        >

        <label>Location</label>
        <input
            type="text"
            name="location"
            required
        >

        <br><br>

        <button type="submit">
            Add Activity
        </button>

    </form>

</div>

<?php
include("../includes/footer.php");
?>