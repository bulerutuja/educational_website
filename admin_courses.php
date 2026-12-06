<?php

session_start();

require_once "config/database.php";

// Check admin login
if (!isset($_SESSION["admin_id"])) {

    header("Location: admin_login.php");
    exit();

}

$message = "";
$error = "";


// Add new course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_course"])) {

    $course_name = trim($_POST["course_name"]);
    $description = trim($_POST["description"]);
    $duration = trim($_POST["duration"]);
    $price = trim($_POST["price"]);

    if ($course_name == "" || $description == "" || $duration == "" || $price == "") {

        $error = "All fields are required.";

    } else {

        $sql = "INSERT INTO courses
                (course_name, description, duration, price)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssd",
            $course_name,
            $description,
            $duration,
            $price
        );

        if ($stmt->execute()) {

            $message = "Course added successfully.";

        } else {

            $error = "Unable to add course.";

        }

        $stmt->close();
    }
}


// Delete course
if (isset($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    $sql = "DELETE FROM courses WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        $message = "Course deleted successfully.";

    } else {

        $error = "Unable to delete course.";

    }

    $stmt->close();
}


// Get all courses
$sql = "SELECT * FROM courses ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Courses - Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body>


<!-- Navigation -->

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand"
           href="admin_dashboard.php">

            Admin Dashboard

        </a>

        <a href="admin_logout.php"
           class="btn btn-light">

            Logout

        </a>

    </div>

</nav>


<div class="container mt-5">


    <h2 class="mb-4">
        Manage Courses
    </h2>


    <!-- Messages -->

    <?php if ($message != "") { ?>

        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>


    <?php if ($error != "") { ?>

        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php } ?>


    <!-- Add Course -->

    <div class="card shadow mb-5">

        <div class="card-body">

            <h4 class="mb-4">
                Add New Course
            </h4>


            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Course Name
                    </label>

                    <input
                        type="text"
                        name="course_name"
                        class="form-control"
                        required
                    >

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        required
                    ></textarea>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Duration
                    </label>

                    <input
                        type="text"
                        name="duration"
                        class="form-control"
                        placeholder="Example: 3 Months"
                        required
                    >

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Price
                    </label>

                    <input
                        type="number"
                        name="price"
                        class="form-control"
                        step="0.01"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="add_course"
                    class="btn btn-success">

                    Add Course

                </button>

            </form>

        </div>

    </div>


    <!-- Course List -->

    <h4 class="mb-3">
        Existing Courses
    </h4>


    <div class="row">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($course = $result->fetch_assoc()) { ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow h-100">

                        <div class="card-body">

                            <h5 class="card-title">

                                <?php
                                echo htmlspecialchars(
                                    $course["course_name"]
                                );
                                ?>

                            </h5>


                            <p class="card-text">

                                <?php
                                echo htmlspecialchars(
                                    $course["description"]
                                );
                                ?>

                            </p>


                            <p>

                                <strong>
                                    Duration:
                                </strong>

                                <?php
                                echo htmlspecialchars(
                                    $course["duration"]
                                );
                                ?>

                            </p>


                            <p>

                                <strong>
                                    Price:
                                </strong>

                                ₹<?php
                                echo htmlspecialchars(
                                    $course["price"]
                                );
                                ?>

                            </p>


                            <a
                                href="admin_courses.php?delete=<?php echo $course["id"]; ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this course?');">

                                Delete

                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="alert alert-info">

                No courses available.

            </div>

        <?php } ?>

    </div>


    <a
        href="admin_dashboard.php"
        class="btn btn-secondary mb-5">

        Back to Admin Dashboard

    </a>


</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>