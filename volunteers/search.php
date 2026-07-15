<?php
require_once("../config/database.php");

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

$stmt = $conn->prepare("SELECT * FROM volunteers WHERE name LIKE ? ORDER BY volunteer_id DESC");
$keyword = "%" . $search . "%";
$stmt->bind_param("s", $keyword);
$stmt->execute();
$result = $stmt->get_result();

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

    <h2>Search Volunteers</h2>

    <form method="GET">

        <input
            type="text"
            name="search"
            placeholder="Enter Volunteer Name"
            value="<?php echo htmlspecialchars($search); ?>"
            required
        >

        <button type="submit">Search</button>

        <a href="view.php">View All</a>

    </form>

    <br>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Year</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
        ?>

        <tr>

            <td><?php echo $row["volunteer_id"]; ?></td>

            <td><?php echo htmlspecialchars($row["name"]); ?></td>

            <td><?php echo htmlspecialchars($row["email"]); ?></td>

            <td><?php echo htmlspecialchars($row["phone"]); ?></td>

            <td><?php echo htmlspecialchars($row["department"]); ?></td>

            <td><?php echo htmlspecialchars($row["year"]); ?></td>

        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="6">No volunteers found.</td>
        </tr>

        <?php } ?>

    </table>

</div>

<?php
$stmt->close();
include("../includes/footer.php");
?>