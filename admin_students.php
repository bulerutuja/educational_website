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

// Delete student
if (isset($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    // Check whether student exists
    $sql = "SELECT id FROM users WHERE id = ? AND role = 'student'";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $stmt->close();

        // Delete enrollments first
        $sql = "DELETE FROM enrollments WHERE user_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        // Delete student
        $sql = "DELETE FROM users WHERE id = ? AND role = 'student'";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {

            $message = "Student deleted successfully.";

        } else {

            $error = "Unable to delete student.";

        }

        $stmt->close();

    } else {

        $error = "Student not found.";

        $stmt->close();
    }
}


// Get all students
$sql = "SELECT id, name, email, phone, created_at
        FROM users
        WHERE role = 'student'
        ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Students - Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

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
        Manage Students
    </h2>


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


    <div class="card shadow">

        <div class="card-body">

            <h4 class="mb-4">
                Registered Students
            </h4>


            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Name</th>

                            <th>Email</th>

                            <th>Phone</th>

                            <th>Registered On</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if ($result && $result->num_rows > 0) { ?>

                            <?php while ($student = $result->fetch_assoc()) { ?>

                                <tr>

                                    <td>
                                        <?php
                                        echo $student["id"];
                                        ?>
                                    </td>


                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $student["name"]
                                        );
                                        ?>
                                    </td>


                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $student["email"]
                                        );
                                        ?>
                                    </td>


                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            $student["phone"]
                                        );
                                        ?>
                                    </td>


                                    <td>
                                        <?php
                                        echo date(
                                            "d-m-Y",
                                            strtotime(
                                                $student["created_at"]
                                            )
                                        );
                                        ?>
                                    </td>


                                    <td>

                                        <a
                                            href="admin_students.php?delete=<?php echo $student["id"]; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this student?');">

                                            Delete

                                        </a>

                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td
                                    colspan="6"
                                    class="text-center">

                                    No students registered.

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <a
        href="admin_dashboard.php"
        class="btn btn-secondary mt-4 mb-5">

        Back to Admin Dashboard

    </a>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>