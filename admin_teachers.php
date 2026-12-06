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


// Add new teacher
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_teacher"])) {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $subject = trim($_POST["subject"]);
    $qualification = trim($_POST["qualification"]);
    $experience = trim($_POST["experience"]);

    if (
        $name == "" ||
        $email == "" ||
        $phone == "" ||
        $subject == "" ||
        $qualification == "" ||
        $experience == ""
    ) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $sql = "INSERT INTO teachers
                (name, email, phone, subject, qualification, experience)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $name,
            $email,
            $phone,
            $subject,
            $qualification,
            $experience
        );

        if ($stmt->execute()) {

            $message = "Teacher added successfully.";

        } else {

            $error = "Unable to add teacher.";

        }

        $stmt->close();
    }
}


// Delete teacher
if (isset($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    $sql = "DELETE FROM teachers WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        $message = "Teacher deleted successfully.";

    } else {

        $error = "Unable to delete teacher.";

    }

    $stmt->close();
}


// Get all teachers
$sql = "SELECT * FROM teachers ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Teachers - Admin</title>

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
        Manage Teachers
    </h2>


    <!-- Success Message -->

    <?php if ($message != "") { ?>

        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>


    <!-- Error Message -->

    <?php if ($error != "") { ?>

        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php } ?>


    <!-- Add Teacher -->

    <div class="card shadow mb-5">

        <div class="card-body">

            <h4 class="mb-4">
                Add New Teacher
            </h4>

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Teacher Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            required
                        >

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            required
                        >

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Phone
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            required
                        >

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Subject
                        </label>

                        <input
                            type="text"
                            name="subject"
                            class="form-control"
                            required
                        >

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Qualification
                        </label>

                        <input
                            type="text"
                            name="qualification"
                            class="form-control"
                            required
                        >

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Experience
                        </label>

                        <input
                            type="text"
                            name="experience"
                            class="form-control"
                            placeholder="Example: 5 Years"
                            required
                        >

                    </div>

                </div>


                <button
                    type="submit"
                    name="add_teacher"
                    class="btn btn-success">

                    Add Teacher

                </button>

            </form>

        </div>

    </div>


    <!-- Existing Teachers -->

    <h4 class="mb-3">
        Existing Teachers
    </h4>


    <div class="row">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($teacher = $result->fetch_assoc()) { ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow h-100">

                        <div class="card-body">

                            <h5 class="card-title">

                                <?php
                                echo htmlspecialchars(
                                    $teacher["name"]
                                );
                                ?>

                            </h5>


                            <p>
                                <strong>Email:</strong>

                                <?php
                                echo htmlspecialchars(
                                    $teacher["email"]
                                );
                                ?>
                            </p>


                            <p>
                                <strong>Phone:</strong>

                                <?php
                                echo htmlspecialchars(
                                    $teacher["phone"]
                                );
                                ?>
                            </p>


                            <p>
                                <strong>Subject:</strong>

                                <?php
                                echo htmlspecialchars(
                                    $teacher["subject"]
                                );
                                ?>
                            </p>


                            <p>
                                <strong>Qualification:</strong>

                                <?php
                                echo htmlspecialchars(
                                    $teacher["qualification"]
                                );
                                ?>
                            </p>


                            <p>
                                <strong>Experience:</strong>

                                <?php
                                echo htmlspecialchars(
                                    $teacher["experience"]
                                );
                                ?>
                            </p>


                            <a
                                href="admin_teachers.php?delete=<?php echo $teacher["id"]; ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this teacher?');">

                                Delete

                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="alert alert-info">

                No teachers available.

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