<?php

require_once "config/database.php";

$sql = "SELECT * FROM teachers ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teachers - Educational Website</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body>

    <!-- Navigation Bar -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">

        <div class="container">

            <a class="navbar-brand" href="index.php">
                Educational Website
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="courses.php">
                            Courses
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="teachers.php">
                            Teachers
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Contact
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- Teachers Section -->

    <div class="container mt-5">

        <h1 class="text-center mb-4">
            Our Teachers
        </h1>

        <div class="row">

            <?php

            if ($result && $result->num_rows > 0) {

                while ($teacher = $result->fetch_assoc()) {

            ?>

                    <div class="col-md-4 mb-4">

                        <div class="card h-100 shadow-sm">

                            <div class="card-body">

                                <h5 class="card-title">
                                    <?php echo htmlspecialchars($teacher['name']); ?>
                                </h5>

                                <p>
                                    <strong>Subject:</strong>
                                    <?php echo htmlspecialchars($teacher['subject']); ?>
                                </p>

                                <p>
                                    <strong>Qualification:</strong>
                                    <?php echo htmlspecialchars($teacher['qualification']); ?>
                                </p>

                                <p>
                                    <strong>Experience:</strong>
                                    <?php echo htmlspecialchars($teacher['experience']); ?>
                                </p>

                                <p>
                                    <strong>Email:</strong>
                                    <?php echo htmlspecialchars($teacher['email']); ?>
                                </p>

                            </div>

                        </div>

                    </div>

            <?php

                }

            } else {

                echo "<p class='text-center'>No teachers available.</p>";

            }

            ?>

        </div>

    </div>


    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>