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


// Add new material
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_material"])) {

    $title = trim($_POST["title"]);
    $subject = trim($_POST["subject"]);
    $description = trim($_POST["description"]);

    if ($title == "" || $subject == "" || $description == "") {

        $error = "All fields are required.";

    } elseif (!isset($_FILES["material_file"]) ||
              $_FILES["material_file"]["error"] != 0) {

        $error = "Please select a file.";

    } else {

        $file_name = $_FILES["material_file"]["name"];
        $tmp_name = $_FILES["material_file"]["tmp_name"];

        $upload_folder = "uploads/";

        $file_path = $upload_folder . basename($file_name);

        if (move_uploaded_file($tmp_name, $file_path)) {

            $sql = "INSERT INTO materials
                    (title, subject, description, file_name)
                    VALUES (?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "ssss",
                $title,
                $subject,
                $description,
                $file_name
            );

            if ($stmt->execute()) {

                $message = "Study material added successfully.";

            } else {

                $error = "Unable to save material information.";

                // Remove uploaded file if database insertion fails
                if (file_exists($file_path)) {
                    unlink($file_path);
                }

            }

            $stmt->close();

        } else {

            $error = "File upload failed.";

        }

    }
}


// Delete material
if (isset($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    // Get file name before deleting database record
    $sql = "SELECT file_name FROM materials WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $material = $result->fetch_assoc();

        $file_name = $material["file_name"];

        $stmt->close();


        // Delete database record
        $sql = "DELETE FROM materials WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {

            // Delete actual file
            $file_path = "uploads/" . $file_name;

            if (file_exists($file_path)) {
                unlink($file_path);
            }

            $message = "Study material deleted successfully.";

        } else {

            $error = "Unable to delete material.";

        }

        $stmt->close();

    } else {

        $error = "Material not found.";

        $stmt->close();

    }
}


// Get all materials
$sql = "SELECT * FROM materials ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Study Materials - Admin</title>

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
        Manage Study Materials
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


    <!-- Add Material -->

    <div class="card shadow mb-5">

        <div class="card-body">

            <h4 class="mb-4">
                Add New Study Material
            </h4>


            <form method="POST"
                  enctype="multipart/form-data">


                <div class="mb-3">

                    <label class="form-label">
                        Material Title
                    </label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        required
                    >

                </div>


                <div class="mb-3">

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
                        Select File
                    </label>

                    <input
                        type="file"
                        name="material_file"
                        class="form-control"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="add_material"
                    class="btn btn-success">

                    Add Study Material

                </button>

            </form>

        </div>

    </div>


    <!-- Existing Materials -->

    <h4 class="mb-3">
        Existing Study Materials
    </h4>


    <div class="row">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($material = $result->fetch_assoc()) { ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow h-100">

                        <div class="card-body">

                            <h5 class="card-title">

                                <?php
                                echo htmlspecialchars(
                                    $material["title"]
                                );
                                ?>

                            </h5>


                            <p>

                                <strong>
                                    Subject:
                                </strong>

                                <?php
                                echo htmlspecialchars(
                                    $material["subject"]
                                );
                                ?>

                            </p>


                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $material["description"]
                                );
                                ?>

                            </p>


                            <p>

                                <strong>
                                    File:
                                </strong>

                                <?php
                                echo htmlspecialchars(
                                    $material["file_name"]
                                );
                                ?>

                            </p>


                            <a
                                href="uploads/<?php echo urlencode($material["file_name"]); ?>"
                                target="_blank"
                                class="btn btn-primary">

                                View Material

                            </a>


                            <a
                                href="admin_materials.php?delete=<?php echo $material["id"]; ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this material?');">

                                Delete

                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="alert alert-info">

                No study materials available.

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