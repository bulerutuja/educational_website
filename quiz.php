<?php

session_start();

require_once "config/database.php";

// Check student login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$quiz_id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

if ($quiz_id <= 0) {
    die("Invalid quiz.");
}


// Get quiz details
$sql = "SELECT quizzes.*, courses.course_name
        FROM quizzes
        INNER JOIN courses
        ON quizzes.course_id = courses.id
        WHERE quizzes.id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $quiz_id);

$stmt->execute();

$quiz_result = $stmt->get_result();

if ($quiz_result->num_rows == 0) {
    die("Quiz not found.");
}

$quiz = $quiz_result->fetch_assoc();

$stmt->close();


// Get questions
$sql = "SELECT *
        FROM quiz_questions
        WHERE quiz_id = ?
        ORDER BY id ASC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $quiz_id);

$stmt->execute();

$questions = $stmt->get_result();


// Submit quiz
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $score = 0;
    $total_questions = $questions->num_rows;

    // Reset pointer to first question
    $questions->data_seek(0);

    while ($question = $questions->fetch_assoc()) {

        $question_id = $question["id"];

        $correct_answer = $question["correct_answer"];

        $student_answer =
            isset($_POST["answer_" . $question_id])
            ? $_POST["answer_" . $question_id]
            : "";

        if ($student_answer == $correct_answer) {
            $score++;
        }
    }


    // Save attempt
    $sql = "INSERT INTO quiz_attempts
            (quiz_id, user_id, score, total_questions)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iiii",
        $quiz_id,
        $user_id,
        $score,
        $total_questions
    );

    $stmt->execute();

    $stmt->close();


    // Show result
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>

        <meta charset="UTF-8">

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>Quiz Result</title>

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet">

    </head>

    <body>

    <nav class="navbar navbar-dark bg-primary">

        <div class="container">

            <a
                class="navbar-brand"
                href="dashboard.php">

                Student Dashboard

            </a>

            <a
                href="logout.php"
                class="btn btn-light">

                Logout

            </a>

        </div>

    </nav>


    <div class="container mt-5">

        <div class="card shadow text-center">

            <div class="card-body p-5">

                <h2 class="text-success mb-4">
                    Quiz Completed!
                </h2>

                <h4>
                    <?php
                    echo htmlspecialchars(
                        $quiz["quiz_title"]
                    );
                    ?>
                </h4>

                <div class="display-4 my-4">

                    <?php
                    echo $score;
                    ?>

                    /

                    <?php
                    echo $total_questions;
                    ?>

                </div>

                <p class="lead">

                    You scored
                    <strong>
                        <?php
                        echo $score;
                        ?>
                    </strong>
                    out of
                    <strong>
                        <?php
                        echo $total_questions;
                        ?>
                    </strong>

                </p>

                <a
                    href="dashboard.php"
                    class="btn btn-primary">

                    Back to Dashboard

                </a>

            </div>

        </div>

    </div>

    </body>

    </html>

    <?php

    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        <?php
        echo htmlspecialchars(
            $quiz["quiz_title"]
        );
        ?>
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body>


<!-- Navigation -->

<nav class="navbar navbar-dark bg-primary">

    <div class="container">

        <a
            class="navbar-brand"
            href="dashboard.php">

            Student Dashboard

        </a>

        <a
            href="logout.php"
            class="btn btn-light">

            Logout

        </a>

    </div>

</nav>


<div class="container mt-5">

    <div class="mb-4">

        <h2>

            <?php
            echo htmlspecialchars(
                $quiz["quiz_title"]
            );
            ?>

        </h2>

        <p class="text-muted">

            Course:

            <?php
            echo htmlspecialchars(
                $quiz["course_name"]
            );
            ?>

        </p>

        <p>

            <?php
            echo htmlspecialchars(
                $quiz["description"]
            );
            ?>

        </p>

    </div>


    <?php if ($questions->num_rows > 0) { ?>

        <form method="POST">


            <?php

            $question_number = 1;

            while ($question = $questions->fetch_assoc()) {

            ?>

                <div class="card shadow mb-4">

                    <div class="card-body">

                        <h5>

                            <?php
                            echo $question_number;
                            ?>.

                            <?php
                            echo htmlspecialchars(
                                $question["question"]
                            );
                            ?>

                        </h5>


                        <div class="form-check mt-3">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="answer_<?php echo $question["id"]; ?>"
                                value="A"
                                id="q<?php echo $question["id"]; ?>a">

                            <label
                                class="form-check-label"
                                for="q<?php echo $question["id"]; ?>a">

                                A.

                                <?php
                                echo htmlspecialchars(
                                    $question["option_a"]
                                );
                                ?>

                            </label>

                        </div>


                        <div class="form-check mt-2">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="answer_<?php echo $question["id"]; ?>"
                                value="B"
                                id="q<?php echo $question["id"]; ?>b">

                            <label
                                class="form-check-label"
                                for="q<?php echo $question["id"]; ?>b">

                                B.

                                <?php
                                echo htmlspecialchars(
                                    $question["option_b"]
                                );
                                ?>

                            </label>

                        </div>


                        <div class="form-check mt-2">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="answer_<?php echo $question["id"]; ?>"
                                value="C"
                                id="q<?php echo $question["id"]; ?>c">

                            <label
                                class="form-check-label"
                                for="q<?php echo $question["id"]; ?>c">

                                C.

                                <?php
                                echo htmlspecialchars(
                                    $question["option_c"]
                                );
                                ?>

                            </label>

                        </div>


                        <div class="form-check mt-2">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="answer_<?php echo $question["id"]; ?>"
                                value="D"
                                id="q<?php echo $question["id"]; ?>d">

                            <label
                                class="form-check-label"
                                for="q<?php echo $question["id"]; ?>d">

                                D.

                                <?php
                                echo htmlspecialchars(
                                    $question["option_d"]
                                );
                                ?>

                            </label>

                        </div>

                    </div>

                </div>


            <?php

                $question_number++;

            }

            ?>


            <button
                type="submit"
                class="btn btn-success btn-lg mb-5">

                Submit Quiz

            </button>

        </form>


    <?php } else { ?>

        <div class="alert alert-warning">

            No questions are available for this quiz.

        </div>

    <?php } ?>

</div>


</body>

</html>