<?php
require_once("../config/database.php");

$totalVolunteers = 0;
$totalActivities = 0;
$totalParticipation = 0;

// Total Volunteers
$result = $conn->query("SELECT COUNT(*) AS total FROM volunteers");
if ($result) {
    $row = $result->fetch_assoc();
    $totalVolunteers = $row['total'];
}

// Total Activities
$result = $conn->query("SELECT COUNT(*) AS total FROM activities");
if ($result) {
    $row = $result->fetch_assoc();
    $totalActivities = $row['total'];
}

// Total Participation
$result = $conn->query("SELECT COUNT(*) AS total FROM participation");
if ($result) {
    $row = $result->fetch_assoc();
    $totalParticipation = $row['total'];
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

    <!-- Hero Banner -->

    <section class="hero-banner">

        <div class="hero-left">

            <h1>Community Service Activity Management System</h1>

            <p>
                A simple platform to manage volunteers, organize community
                service activities and monitor participation efficiently.
            </p>

            <div class="hero-buttons">

                <a href="../volunteers/add.php" class="hero-btn">
                    ➕ Add Volunteer
                </a>

                <a href="../activities/add.php" class="hero-btn secondary-btn">
                    📅 Add Activity
                </a>

            </div>

        </div>

        <div class="hero-right">

            <div class="quote-box">

                <h3>🌱 Quote of the Day</h3>

                <p>
                    "The best way to find yourself is to lose yourself
                    in the service of others."
                </p>

                <span>— Mahatma Gandhi</span>

            </div>

        </div>

    </section>


    <!-- Dashboard -->

    <h2 class="section-title">Dashboard Overview</h2>

    <div class="dashboard-cards">

        <div class="card volunteer-card">

            <div class="card-icon">👥</div>

            <h3>Total Volunteers</h3>

            <h1><?php echo $totalVolunteers; ?></h1>

            <small>Registered Volunteers</small>

        </div>


        <div class="card activity-card">

            <div class="card-icon">📅</div>

            <h3>Total Activities</h3>

            <h1><?php echo $totalActivities; ?></h1>

            <small>Community Activities</small>

        </div>


        <div class="card participation-card">

            <div class="card-icon">🤝</div>

            <h3>Participation</h3>

            <h1><?php echo $totalParticipation; ?></h1>

            <small>Participation Records</small>

        </div>

    </div>


    <!-- Information -->

    <div class="info-grid">

        <div class="info-card">

            <h2>⭐ Why Community Service?</h2>

            <ul>

                <li>✔ Develop Leadership Skills</li>

                <li>✔ Improve Communication</li>

                <li>✔ Build Teamwork</li>

                <li>✔ Help Society</li>

                <li>✔ Gain Practical Experience</li>

            </ul>

        </div>


        <div class="info-card">

            <h2>📌 Mission</h2>

            <p>

                Our mission is to encourage volunteering,
                simplify activity management, improve participation,
                and build a stronger and more responsible community.

            </p>

        </div>

    </div>


    <!-- Quick Actions -->

    <h2 class="section-title">Quick Actions</h2>

    <div class="action-grid">

        <a href="../volunteers/add.php" class="action-card">

            <div class="action-icon">➕</div>

            <h3>Add Volunteer</h3>

            <p>Register a new volunteer.</p>

        </a>


        <a href="../volunteers/view.php" class="action-card">

            <div class="action-icon">👥</div>

            <h3>View Volunteers</h3>

            <p>Manage volunteer details.</p>

        </a>


        <a href="../activities/add.php" class="action-card">

            <div class="action-icon">📅</div>

            <h3>Add Activity</h3>

            <p>Create community activities.</p>

        </a>


        <a href="../activities/view.php" class="action-card">

            <div class="action-icon">📋</div>

            <h3>View Activities</h3>

            <p>Update or delete activities.</p>

        </a>


        <a href="../participation/add.php" class="action-card">

            <div class="action-icon">🤝</div>

            <h3>Assign Participation</h3>

            <p>Assign volunteers to activities.</p>

        </a>


        <a href="../participation/view.php" class="action-card">

            <div class="action-icon">📄</div>

            <h3>Participation Records</h3>

            <p>View participation history.</p>

        </a>

    </div>

</div>

<?php include("../includes/footer.php"); ?>