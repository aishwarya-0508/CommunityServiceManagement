<?php
require_once("../config/database.php");

$search = "";

if (isset($_GET["search"])) {

    $search = trim($_GET["search"]);

    $stmt = $conn->prepare("SELECT * FROM activities WHERE activity_name LIKE ? ORDER BY activity_date DESC");
    $keyword = "%" . $search . "%";
    $stmt->bind_param("s", $keyword);

} else {

    $stmt = $conn->prepare("SELECT * FROM activities ORDER BY activity_date DESC");

}

$stmt->execute();
$result = $stmt->get_result();

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

    <h2>Activities</h2>

    <a href="add.php" class="btn">
        Add Activity
    </a>

    <form method="GET">

        <input
            type="text"
            name="search"
            placeholder="Search Activity"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit">Search</button>

    </form>

    <table>

        <tr>

            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Date</th>
            <th>Location</th>
            <th>Action</th>

        </tr>

        <?php

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

        ?>

        <tr>

            <td><?php echo $row["activity_id"]; ?></td>

            <td><?php echo htmlspecialchars($row["activity_name"]); ?></td>

            <td><?php echo htmlspecialchars($row["description"]); ?></td>

            <td><?php echo $row["activity_date"]; ?></td>

            <td><?php echo htmlspecialchars($row["location"]); ?></td>

            <td>

                <a href="edit.php?id=<?php echo $row['activity_id']; ?>">Edit</a>

                |

                <a
                    href="delete.php?id=<?php echo $row['activity_id']; ?>"
                    onclick="return confirm('Delete this activity?');"
                >
                    Delete
                </a>

            </td>

        </tr>

        <?php

            }

        } else {

            echo "<tr><td colspan='6'>No activities found.</td></tr>";

        }

        ?>

    </table>

</div>

<?php
$stmt->close();
include("../includes/footer.php");
?>