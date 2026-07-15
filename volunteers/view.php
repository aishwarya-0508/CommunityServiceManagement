<?php
require_once("../config/database.php");

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);

    $stmt = $conn->prepare("SELECT * FROM volunteers WHERE name LIKE ? ORDER BY volunteer_id DESC");
    $searchValue = "%" . $search . "%";
    $stmt->bind_param("s", $searchValue);
} else {
    $stmt = $conn->prepare("SELECT * FROM volunteers ORDER BY volunteer_id DESC");
}

$stmt->execute();
$result = $stmt->get_result();

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

    <h2>Volunteer List</h2>

    <div class="top-bar">
        <a href="add.php" class="btn">Add Volunteer</a>

        <form method="GET" action="">
            <input
                type="text"
                name="search"
                placeholder="Search by Name"
                value="<?php echo htmlspecialchars($search); ?>"
            >
            <button type="submit">Search</button>

            <?php if ($search != "") { ?>
                <a href="view.php">Clear</a>
            <?php } ?>
        </form>
    </div>

    <table>

        <thead>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Year</th>
            <th>Actions</th>
        </tr>

        </thead>

        <tbody>

        <?php
        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
        ?>

        <tr>

            <td><?php echo $row['volunteer_id']; ?></td>

            <td><?php echo htmlspecialchars($row['name']); ?></td>

            <td><?php echo htmlspecialchars($row['email']); ?></td>

            <td><?php echo htmlspecialchars($row['phone']); ?></td>

            <td><?php echo htmlspecialchars($row['department']); ?></td>

            <td><?php echo htmlspecialchars($row['year']); ?></td>

            <td>

                <a href="edit.php?id=<?php echo $row['volunteer_id']; ?>">
                    Edit
                </a>

                |

                <a
                    href="delete.php?id=<?php echo $row['volunteer_id']; ?>"
                    onclick="return confirm('Are you sure you want to delete this volunteer?');"
                >
                    Delete
                </a>

            </td>

        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="7">No volunteers found.</td>
        </tr>

        <?php
        }
        ?>

        </tbody>

    </table>

</div>

<?php
$stmt->close();
include("../includes/footer.php");
?>