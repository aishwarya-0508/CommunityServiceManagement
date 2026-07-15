e<?php
require_once("../config/database.php");

$sql = "SELECT
            p.participation_id,
            v.name,
            a.activity_name,
            p.status
        FROM participation p
        INNER JOIN volunteers v
        ON p.volunteer_id = v.volunteer_id
        INNER JOIN activities a
        ON p.activity_id = a.activity_id
        ORDER BY p.participation_id DESC";

$result = $conn->query($sql);

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

<h2>Participation Records</h2>

<a href="add.php">Assign Volunteer</a>

<table>

<tr>

<th>ID</th>
<th>Volunteer</th>
<th>Activity</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['participation_id']; ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo htmlspecialchars($row['activity_name']); ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['participation_id']; ?>">Edit</a>

|

<a href="delete.php?id=<?php echo $row['participation_id']; ?>"
onclick="return confirm('Delete this record?');">

Delete

</a>

</td>

</tr>

<?php

}

}else{

echo "<tr><td colspan='5'>No Records Found.</td></tr>";

}

?>

</table>

</div>

<?php include("../includes/footer.php"); ?>