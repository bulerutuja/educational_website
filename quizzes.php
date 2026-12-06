<?php

session_start();

require_once "config/database.php";

$sql = "SELECT quizzes.*, courses.course_name
        FROM quizzes
        INNER JOIN courses
        ON quizzes.course_id = courses.id
        ORDER BY quizzes.id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quizzes - Educational Website</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            Educational Website
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="courses.php">Courses</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="quizzes.php">
                        Quizzes
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="materials.php">
                        Study Materials
                    </a>
                </li>

                <?php if (isset($_SESSION["user_id"])) { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            Logout
                        </a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            Student Login
                        </a>
                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>

</nav>


<div class="container mt-5">

    <h2 class="text-center mb-4">
        Available Quizzes
    </h2>

    <div class="row">

        <?php

        if ($result && $result->num_rows > 0) {

            while ($quiz = $result->fetch_assoc()) {

        ?>

        <div class="col-md-6 mb-4">

            <div class="card shadow h-100">

                <div class="card-body">

                    <h4 class="card-title">
                        <?php echo htmlspecialchars($quiz["quiz_title"]); ?>
                    </h4>

                    <p class="text-primary">
                        Course:
                        <?php echo htmlspecialchars($quiz["course_name"]); ?>
                    </p>

                    <p class="card-text">
                        <?php echo htmlspecialchars($quiz["description"]); ?>
                    </p>

                    <a
                        href="quiz.php?id=<?php echo $quiz["id"]; ?>"
                        class="btn btn-primary">

                        Start Quiz

                    </a>

                </div>

            </div>

        </div>

        <?php

            }

        } else {

        ?>

            <div class="col-12">

                <div class="alert alert-info text-center">

                    No quizzes are available at the moment.

                </div>

            </div>

        <?php

        }

        ?>

    </div>

</div>


<footer class="bg-dark text-white text-center p-3 mt-5">

    <p class="mb-0">
        © 2026 Educational Website. All Rights Reserved.
    </p>

</footer>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>