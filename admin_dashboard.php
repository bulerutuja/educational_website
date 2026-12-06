<?php

session_start();

require_once "config/database.php";

// Check if admin is logged in
if (!isset($_SESSION["admin_id"])) {

    header("Location: admin_login.php");
    exit();

}

$admin_name = $_SESSION["admin_name"];
$admin_email = $_SESSION["admin_email"];


// Get total students
$sql = "SELECT COUNT(*) AS total FROM users WHERE role = 'student'";
$result = $conn->query($sql);
$total_students = $result->fetch_assoc()["total"];


// Get total courses
$sql = "SELECT COUNT(*) AS total FROM courses";
$result = $conn->query($sql);
$total_courses = $result->fetch_assoc()["total"];


// Get total teachers
$sql = "SELECT COUNT(*) AS total FROM teachers";
$result = $conn->query($sql);
$total_teachers = $result->fetch_assoc()["total"];


// Get total study materials
$sql = "SELECT COUNT(*) AS total FROM materials";
$result = $conn->query($sql);
$total_materials = $result->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - Educational Website</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body>

<!-- Navigation Bar -->

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="admin_dashboard.php">
            Admin Dashboard
        </a>

        <a href="admin_logout.php" class="btn btn-light">
            Logout
        </a>

    </div>

</nav>


<!-- Dashboard Content -->

<div class="container mt-5">

    <!-- Welcome Section -->

    <div class="card shadow mb-4">

        <div class="card-body">

            <h2>
                Welcome, <?php echo htmlspecialchars($admin_name); ?>!
            </h2>

            <hr>

            <p>
                <strong>Email:</strong>
                <?php echo htmlspecialchars($admin_email); ?>
            </p>

            <p>
                Welcome to the Educational Website Admin Panel.
            </p>

        </div>

    </div>


    <!-- Statistics -->

    <h3 class="mb-4">
        Website Statistics
    </h3>

    <div class="row">


        <!-- Students -->

        <div class="col-md-3 mb-4">

            <div class="card shadow text-center">

                <div class="card-body">

                    <h5 class="card-title">
                        Total Students
                    </h5>

                    <h2 class="text-primary">
                        <?php echo $total_students; ?>
                    </h2>

                </div>

            </div>

        </div>


        <!-- Courses -->

        <div class="col-md-3 mb-4">

            <div class="card shadow text-center">

                <div class="card-body">

                    <h5 class="card-title">
                        Total Courses
                    </h5>

                    <h2 class="text-success">
                        <?php echo $total_courses; ?>
                    </h2>

                </div>

            </div>

        </div>


        <!-- Teachers -->

        <div class="col-md-3 mb-4">

            <div class="card shadow text-center">

                <div class="card-body">

                    <h5 class="card-title">
                        Total Teachers
                    </h5>

                    <h2 class="text-info">
                        <?php echo $total_teachers; ?>
                    </h2>

                </div>

            </div>

        </div>


        <!-- Materials -->

        <div class="col-md-3 mb-4">

            <div class="card shadow text-center">

                <div class="card-body">

                    <h5 class="card-title">
                        Study Materials
                    </h5>

                    <h2 class="text-warning">
                        <?php echo $total_materials; ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>


    <!-- Admin Information -->

    <div class="card shadow mt-3">

        <div class="card-body">

            <h4>
                Admin Information
            </h4>

            <p>
                <strong>Name:</strong>
                <?php echo htmlspecialchars($admin_name); ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?php echo htmlspecialchars($admin_email); ?>
            </p>

            <p>
                <strong>Role:</strong>
                Administrator
            </p>

        </div>

    </div>
    <div class="card shadow mt-4 mb-5">

    <div class="card-body">

        <h4 class="mb-4">
            Management Panel
        </h4>

        <div class="row">

            <div class="col-md-4 mb-3">
                <a href="admin_students.php"
                   class="btn btn-primary w-100">
                    Manage Students
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="admin_courses.php"
                   class="btn btn-success w-100">
                    Manage Courses
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="admin_teachers.php"
                   class="btn btn-info w-100">
                    Manage Teachers
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="admin_materials.php"
                   class="btn btn-warning w-100">
                    Manage Study Materials
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="admin_messages.php"
                   class="btn btn-secondary w-100">
                    Contact Messages
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="admin_suggestions.php" 
                class="btn btn-primary w-100">
                View Student Suggestions
                </a>
            </div>

        </div>

    </div>

</div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>