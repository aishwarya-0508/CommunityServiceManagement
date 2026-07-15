### Filename: `volunteers/add.php`

```php
<?php
require_once("../config/database.php");

$name = "";
$email = "";
$phone = "";
$department = "";
$year = "";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $department = trim($_POST["department"]);
    $year = trim($_POST["year"]);

    // Server-side Validation
    if (
        empty($name) ||
        empty($email) ||
        empty($phone) ||
        empty($department) ||
        empty($year)
    ) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {

        $error = "Phone number must contain exactly 10 digits.";

    } else {

        // Check Email Uniqueness
        $check = $conn->prepare("SELECT volunteer_id FROM volunteers WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {

            $error = "Email already exists.";

        } else {

            $stmt = $conn->prepare("INSERT INTO volunteers(name,email,phone,department,year) VALUES(?,?,?,?,?)");
            $stmt->bind_param(
                "ssssi",
                $name,
                $email,
                $phone,
                $department,
                $year
            );

            if ($stmt->execute()) {

                $success = "Volunteer added successfully.";

                $name = "";
                $email = "";
                $phone = "";
                $department = "";
                $year = "";

            } else {

                $error = "Unable to add volunteer.";

            }

            $stmt->close();
        }

        $check->close();
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

    <h2>Add Volunteer</h2>

    <?php if ($success != "") { ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <?php if ($error != "") { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" onsubmit="return validateVolunteerForm();">

        <label for="name">Full Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?php echo htmlspecialchars($name); ?>"
            required
        >

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($email); ?>"
            required
        >

        <label for="phone">Phone Number</label>
        <input
            type="text"
            id="phone"
            name="phone"
            maxlength="10"
            value="<?php echo htmlspecialchars($phone); ?>"
            required
        >

        <label for="department">Department</label>
        <input
            type="text"
            id="department"
            name="department"
            value="<?php echo htmlspecialchars($department); ?>"
            required
        >

        <label for="year">Year</label>
        <select id="year" name="year" required>
            <option value="">Select Year</option>
            <option value="1" <?php if($year=="1") echo "selected"; ?>>1</option>
            <option value="2" <?php if($year=="2") echo "selected"; ?>>2</option>
            <option value="3" <?php if($year=="3") echo "selected"; ?>>3</option>
            <option value="4" <?php if($year=="4") echo "selected"; ?>>4</option>
        </select>

        <button type="submit" class="btn">Add Volunteer</button>
        <a href="view.php" class="btn">View Volunteers</a>

    </form>

</div>

<?php include("../includes/footer.php"); ?>
```
