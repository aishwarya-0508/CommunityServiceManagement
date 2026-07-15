<?php
require_once("../config/database.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view.php");
    exit();
}

$id = (int)$_GET['id'];
$message = "";
$error = "";

$stmt = $conn->prepare("SELECT * FROM volunteers WHERE volunteer_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: view.php");
    exit();
}

$volunteer = $result->fetch_assoc();

$name = $volunteer['name'];
$email = $volunteer['email'];
$phone = $volunteer['phone'];
$department = $volunteer['department'];
$year = $volunteer['year'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $department = trim($_POST['department']);
    $year = trim($_POST['year']);

    if (
        empty($name) ||
        empty($email) ||
        empty($phone) ||
        empty($department) ||
        empty($year)
    ) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address.";

    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {

        $error = "Phone number must contain exactly 10 digits.";

    } else {

        $check = $conn->prepare("SELECT volunteer_id FROM volunteers WHERE email=? AND volunteer_id<>?");
        $check->bind_param("si", $email, $id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {

            $error = "Email already exists.";

        } else {

            $update = $conn->prepare("UPDATE volunteers SET name=?, email=?, phone=?, department=?, year=? WHERE volunteer_id=?");
            $update->bind_param(
                "ssssii",
                $name,
                $email,
                $phone,
                $department,
                $year,
                $id
            );

            if ($update->execute()) {

                $message = "Volunteer updated successfully.";

            } else {

                $error = "Unable to update volunteer.";

            }

            $update->close();
        }

        $check->close();
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

    <h2>Edit Volunteer</h2>

    <?php if ($message != "") { ?>
        <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <?php if ($error != "") { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">

        <label>Name</label>
        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($name); ?>"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($email); ?>"
            required
        >

        <label>Phone</label>
        <input
            type="text"
            name="phone"
            maxlength="10"
            value="<?php echo htmlspecialchars($phone); ?>"
            required
        >

        <label>Department</label>
        <input
            type="text"
            name="department"
            value="<?php echo htmlspecialchars($department); ?>"
            required
        >

        <label>Year</label>

        <select name="year" required>

            <option value="1" <?php if($year==1) echo "selected"; ?>>1</option>
            <option value="2" <?php if($year==2) echo "selected"; ?>>2</option>
            <option value="3" <?php if($year==3) echo "selected"; ?>>3</option>
            <option value="4" <?php if($year==4) echo "selected"; ?>>4</option>

        </select>

        <br><br>

        <button type="submit">
            Update Volunteer
        </button>

        <a href="view.php" class="btn">
            Back
        </a>

    </form>

</div>

<?php
include("../includes/footer.php");
?>