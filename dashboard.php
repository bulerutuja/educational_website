<?php

session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

require_once "config/database.php";

$user_name = $_SESSION["user_name"];
$user_email = $_SESSION["user_email"];

$user_id = $_SESSION["user_id"];

$sql = "SELECT courses.*, enrollments.enrolled_at
        FROM enrollments
        INNER JOIN courses
        ON enrollments.course_id = courses.id
        WHERE enrollments.user_id = ?
        ORDER BY enrollments.enrolled_at DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $user_id);

$stmt->execute();

$enrolled_courses = $stmt->get_result();
// Get quizzes for student's enrolled courses
$quiz_sql = "SELECT quizzes.*, courses.course_name
             FROM quizzes
             INNER JOIN courses
             ON quizzes.course_id = courses.id
             INNER JOIN enrollments
             ON enrollments.course_id = courses.id
             WHERE enrollments.user_id = ?
             ORDER BY quizzes.id DESC";

$quiz_stmt = $conn->prepare($quiz_sql);
$quiz_stmt->bind_param("i", $user_id);
$quiz_stmt->execute();

$available_quizzes = $quiz_stmt->get_result();
// Get student's quiz results
$result_sql = "SELECT quiz_attempts.*, quizzes.quiz_title
               FROM quiz_attempts
               INNER JOIN quizzes
               ON quiz_attempts.quiz_id = quizzes.id
               WHERE quiz_attempts.user_id = ?
               ORDER BY quiz_attempts.attempted_at DESC";

$result_stmt = $conn->prepare($result_sql);
$result_stmt->bind_param("i", $user_id);
$result_stmt->execute();

$quiz_results = $result_stmt->get_result();
// Get student's quiz results
$result_sql = "SELECT quiz_attempts.*, quizzes.quiz_title
               FROM quiz_attempts
               INNER JOIN quizzes
               ON quiz_attempts.quiz_id = quizzes.id
               WHERE quiz_attempts.user_id = ?
               ORDER BY quiz_attempts.attempted_at DESC";

$result_stmt = $conn->prepare($result_sql);
$result_stmt->bind_param("i", $user_id);
$result_stmt->execute();

$quiz_results = $result_stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body>

    <!-- Navigation -->

    <nav class="navbar navbar-dark bg-primary">

        <div class="container">

            <a class="navbar-brand" href="dashboard.php">
                Student Dashboard
            </a>

            <a
                href="logout.php"
                class="btn btn-light"
            >
                Logout
            </a>

        </div>

    </nav>


    <!-- Dashboard -->

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-body">

                <h2>
                    Welcome, <?php echo htmlspecialchars($user_name); ?>!
                </h2>

                <hr>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($user_email); ?>
                </p>

              <p>Welcome to your student dashboard.</p>

<div class="card bg-light mt-4">
    <div class="card-body">

        <h4 class="mb-3">My Profile</h4>

        <p>
            <strong>Name:</strong>
            <?php echo htmlspecialchars($user_name); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php echo htmlspecialchars($user_email); ?>
        </p>

        <p>
            <strong>Role:</strong>
            Student
        </p>

    </div>
</div>

                <div class="mt-4">

                    <div class="mt-4">

    <a href="courses.php" class="btn btn-primary me-2">
        View Courses
    </a>

    <a href="materials.php" class="btn btn-success me-2">
        Study Materials
    </a>

    <a href="teachers.php" class="btn btn-info me-2">
        Our Teachers
    </a>

    <a href="contact.php" class="btn btn-secondary">
        Contact Us
    </a>

</div>
<div class="mt-4">
    <a href="logout.php" class="btn btn-danger">
        Logout
    </a>
</div>

                </div>
                <h3 class="mt-5 mb-4">
    My Enrolled Courses
</h3>

<!-- Available Quizzes -->

<div class="mt-5">

    <h3 class="mb-4">Available Quizzes</h3>
    <!-- Quiz Results -->

<div class="mt-5">
    <!-- Quiz Results -->

<div class="mt-5">

    <h3 class="mb-4">My Quiz Results</h3>

    <div class="row">

        <?php if ($quiz_results->num_rows > 0) { ?>

            <?php while ($result = $quiz_results->fetch_assoc()) { ?>

                <?php
                $percentage = 0;

                if ($result["total_questions"] > 0) {
                    $percentage =
                        ($result["score"] / $result["total_questions"]) * 100;
                }
                ?>

                <div class="col-md-6 mb-4">

                    <div class="card shadow">

                        <div class="card-body">

                            <h5 class="card-title">
                                <?php echo htmlspecialchars($result["quiz_title"]); ?>
                            </h5>

                            <p>
                                <strong>Score:</strong>
                                <?php echo $result["score"]; ?>
                                /
                                <?php echo $result["total_questions"]; ?>
                            </p>

                            <p>
                                <strong>Progress:</strong>
                                <?php echo round($percentage); ?>%
                            </p>

                            <div class="progress">

                                <div
                                    class="progress-bar"
                                    role="progressbar"
                                    style="width: <?php echo $percentage; ?>%;">

                                    <?php echo round($percentage); ?>%

                                </div>

                            </div>

                            <p class="text-muted mt-2">

                                Attempted on:
                                <?php echo $result["attempted_at"]; ?>

                            </p>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">

                <div class="alert alert-info">

                    You have not attempted any quiz yet.

                </div>

            </div>

        <?php } ?>

    </div>

</div>

    <h3 class="mb-4">My Quiz Results</h3>

    <div class="row">

        <?php if ($quiz_results->num_rows > 0) { ?>

            <?php while ($result = $quiz_results->fetch_assoc()) { ?>

                <?php
                $percentage = 0;

                if ($result["total_questions"] > 0) {
                    $percentage =
                        ($result["score"] / $result["total_questions"]) * 100;
                }
                ?>

                <div class="col-md-6 mb-4">

                    <div class="card shadow">

                        <div class="card-body">

                            <h5 class="card-title">
                                <?php echo htmlspecialchars($result["quiz_title"]); ?>
                            </h5>

                            <p>
                                <strong>Score:</strong>
                                <?php echo $result["score"]; ?>
                                /
                                <?php echo $result["total_questions"]; ?>
                            </p>

                            <p>
                                <strong>Progress:</strong>
                                <?php echo round($percentage); ?>%
                            </p>

                            <div class="progress">

                                <div
                                    class="progress-bar"
                                    role="progressbar"
                                    style="width: <?php echo $percentage; ?>%;">

                                    <?php echo round($percentage); ?>%

                                </div>

                            </div>

                            <p class="text-muted mt-2">

                                Attempted on:
                                <?php echo $result["attempted_at"]; ?>

                            </p>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">

                <div class="alert alert-info">

                    You have not attempted any quiz yet.

                </div>

            </div>

        <?php } ?>

    </div>

</div>

    <div class="row">

        <?php if ($available_quizzes->num_rows > 0) { ?>

            <?php while ($quiz = $available_quizzes->fetch_assoc()) { ?>

                <div class="col-md-6 mb-4">

                    <div class="card shadow h-100">

                        <div class="card-body">

                            <h5 class="card-title">
                                <?php echo htmlspecialchars($quiz["quiz_title"]); ?>
                            </h5>

                            <p class="text-primary">
                                Course:
                                <?php echo htmlspecialchars($quiz["course_name"]); ?>
                            </p>

                            <p>
                                <?php echo htmlspecialchars($quiz["description"]); ?>
                            </p>

                            <a
                                href="quiz.php?id=<?php echo $quiz["id"]; ?>"
                                class="btn btn-success">

                                Start Quiz

                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">

                <div class="alert alert-info">

                    No quizzes are available for your enrolled courses.

                </div>

            </div>

        <?php } ?>

    </div>

</div>
<div class="row">

<?php if ($enrolled_courses->num_rows > 0) { ?>

    <?php while ($course = $enrolled_courses->fetch_assoc()) { ?>

        <div class="col-md-4 mb-4">

            <div class="card shadow h-100">

                <div class="card-body">

                    <h5 class="card-title">
                        <?php echo htmlspecialchars($course["course_name"]); ?>
                    </h5>

                    <p class="card-text">
                        <?php echo htmlspecialchars($course["description"]); ?>
                    </p>

                    <p>
                        <strong>Duration:</strong>
                        <?php echo htmlspecialchars($course["duration"]); ?>
                    </p>
                    <p>
    <strong>Enrolled On:</strong>
    <?php echo date("d-m-Y", strtotime($course["enrolled_at"])); ?>
</p>

                    <a
                        href="course_details.php?id=<?php echo $course['id']; ?>"
                        class="btn btn-primary">
                        View Course
                    </a>

                </div>

            </div>

        </div>

    <?php } ?>

<?php } else { ?>

    <div class="alert alert-info">
        You have not enrolled in any course yet.
    </div>

<?php } ?>

</div>

            </div>

        </div>

    </div>

</body>

</html>