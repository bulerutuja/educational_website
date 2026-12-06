<?php

require_once "config/database.php";

$sql = "SELECT * FROM materials ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Study Materials - Educational Website</title>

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
                        <a class="nav-link" href="teachers.php">
                            Teachers
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="materials.php">
                            Study Materials
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="register.php">
                            Register
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            Login
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- Study Materials -->

    <div class="container mt-5">

        <h1 class="text-center mb-4">
            Study Materials
        </h1>

        <div class="row">

            <?php

            if ($result && $result->num_rows > 0) {

                while ($material = $result->fetch_assoc()) {

            ?>

                    <div class="col-md-4 mb-4">

                        <div class="card h-100 shadow-sm">

                            <div class="card-body">

                                <h5 class="card-title">
                                    <?php echo htmlspecialchars($material['title']); ?>
                                </h5>

                                <p>
                                    <strong>Subject:</strong>
                                    <?php echo htmlspecialchars($material['subject']); ?>
                                </p>

                                <p class="card-text">
                                    <?php echo htmlspecialchars($material['description']); ?>
                                </p>

                                <a
    href="uploads/<?php echo htmlspecialchars($material['file_name']); ?>"
    class="btn btn-primary"
    target="_blank">
    View Material
</a>

                            </div>

                        </div>

                    </div>

            <?php

                }

            } else {

                echo "<p class='text-center'>No study materials available.</p>";

            }

            ?>

        </div>

    </div>


    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>