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


// --------------------------------------------------
// ADD QUIZ
// --------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_quiz"])) {

    $course_id = intval($_POST["course_id"]);
    $quiz_title = trim($_POST["quiz_title"]);
    $description = trim($_POST["description"]);

    if ($course_id <= 0 || $quiz_title == "") {

        $error = "Please select a course and enter quiz title.";

    } else {

        $sql = "INSERT INTO quizzes
                (course_id, quiz_title, description)
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "iss",
            $course_id,
            $quiz_title,
            $description
        );

        if ($stmt->execute()) {

            $message = "Quiz created successfully.";

        } else {

            $error = "Unable to create quiz.";

        }

        $stmt->close();
    }
}


// --------------------------------------------------
// ADD QUESTION
// --------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_question"])) {

    $quiz_id = intval($_POST["quiz_id"]);
    $question = trim($_POST["question"]);
    $option_a = trim($_POST["option_a"]);
    $option_b = trim($_POST["option_b"]);
    $option_c = trim($_POST["option_c"]);
    $option_d = trim($_POST["option_d"]);
    $correct_answer = $_POST["correct_answer"];

    if (
        $quiz_id <= 0 ||
        $question == "" ||
        $option_a == "" ||
        $option_b == "" ||
        $option_c == "" ||
        $option_d == ""
    ) {

        $error = "Please fill all question fields.";

    } else {

        $sql = "INSERT INTO quiz_questions
                (
                    quiz_id,
                    question,
                    option_a,
                    option_b,
                    option_c,
                    option_d,
                    correct_answer
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "issssss",
            $quiz_id,
            $question,
            $option_a,
            $option_b,
            $option_c,
            $option_d,
            $correct_answer
        );

        if ($stmt->execute()) {

            $message = "Question added successfully.";

        } else {

            $error = "Unable to add question.";

        }

        $stmt->close();
    }
}


// --------------------------------------------------
// DELETE QUIZ
// --------------------------------------------------

if (isset($_GET["delete"])) {

    $quiz_id = intval($_GET["delete"]);

    // Delete questions first
    $sql = "DELETE FROM quiz_questions WHERE quiz_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $quiz_id);

    $stmt->execute();

    $stmt->close();


    // Delete quiz
    $sql = "DELETE FROM quizzes WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $quiz_id);

    if ($stmt->execute()) {

        $message = "Quiz deleted successfully.";

    } else {

        $error = "Unable to delete quiz.";

    }

    $stmt->close();
}


// --------------------------------------------------
// GET COURSES
// --------------------------------------------------

$sql = "SELECT id, course_name
        FROM courses
        ORDER BY course_name ASC";

$courses = $conn->query($sql);


// --------------------------------------------------
// GET QUIZZES
// --------------------------------------------------

$sql = "SELECT quizzes.*, courses.course_name
        FROM quizzes
        INNER JOIN courses
        ON quizzes.course_id = courses.id
        ORDER BY quizzes.id DESC";

$quizzes = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Quizzes - Admin</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body>


<!-- Navigation -->

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a
            class="navbar-brand"
            href="admin_dashboard.php">

            Admin Dashboard

        </a>


        <a
            href="admin_logout.php"
            class="btn btn-light">

            Logout

        </a>

    </div>

</nav>


<div class="container mt-5">

    <h2 class="mb-4">
        Manage Quizzes
    </h2>


    <!-- Messages -->

    <?php if ($message != "") { ?>

        <div class="alert alert-success">

            <?php
            echo htmlspecialchars($message);
            ?>

        </div>

    <?php } ?>


    <?php if ($error != "") { ?>

        <div class="alert alert-danger">

            <?php
            echo htmlspecialchars($error);
            ?>

        </div>

    <?php } ?>


    <!-- Create Quiz -->

    <div class="card shadow mb-5">

        <div class="card-body">

            <h4 class="mb-4">
                Create New Quiz
            </h4>


            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Select Course
                    </label>

                    <select
                        name="course_id"
                        class="form-select"
                        required>

                        <option value="">
                            Select Course
                        </option>

                        <?php
                        if ($courses && $courses->num_rows > 0) {

                            while ($course = $courses->fetch_assoc()) {
                        ?>

                            <option value="<?php echo $course["id"]; ?>">

                                <?php
                                echo htmlspecialchars(
                                    $course["course_name"]
                                );
                                ?>

                            </option>

                        <?php
                            }
                        }
                        ?>

                    </select>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Quiz Title
                    </label>

                    <input
                        type="text"
                        name="quiz_title"
                        class="form-control"
                        placeholder="Example: Python Basics Quiz"
                        required>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="Enter quiz description"></textarea>

                </div>


                <button
                    type="submit"
                    name="add_quiz"
                    class="btn btn-success">

                    Create Quiz

                </button>

            </form>

        </div>

    </div>


    <!-- Add Question -->

    <div class="card shadow mb-5">

        <div class="card-body">

            <h4 class="mb-4">
                Add Quiz Question
            </h4>


            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Select Quiz
                    </label>

                    <select
                        name="quiz_id"
                        class="form-select"
                        required>

                        <option value="">
                            Select Quiz
                        </option>

                        <?php

                        $quiz_options = $conn->query(
                            "SELECT quizzes.id,
                                    quizzes.quiz_title,
                                    courses.course_name
                             FROM quizzes
                             INNER JOIN courses
                             ON quizzes.course_id = courses.id
                             ORDER BY quizzes.id DESC"
                        );

                        if (
                            $quiz_options &&
                            $quiz_options->num_rows > 0
                        ) {

                            while (
                                $quiz_option =
                                $quiz_options->fetch_assoc()
                            ) {

                        ?>

                            <option
                                value="<?php echo $quiz_option["id"]; ?>">

                                <?php
                                echo htmlspecialchars(
                                    $quiz_option["quiz_title"]
                                );
                                ?>

                                -
                                <?php
                                echo htmlspecialchars(
                                    $quiz_option["course_name"]
                                );
                                ?>

                            </option>

                        <?php

                            }
                        }

                        ?>

                    </select>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Question
                    </label>

                    <textarea
                        name="question"
                        class="form-control"
                        rows="3"
                        placeholder="Enter question"
                        required></textarea>

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Option A
                        </label>

                        <input
                            type="text"
                            name="option_a"
                            class="form-control"
                            required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Option B
                        </label>

                        <input
                            type="text"
                            name="option_b"
                            class="form-control"
                            required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Option C
                        </label>

                        <input
                            type="text"
                            name="option_c"
                            class="form-control"
                            required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Option D
                        </label>

                        <input
                            type="text"
                            name="option_d"
                            class="form-control"
                            required>

                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Correct Answer
                    </label>

                    <select
                        name="correct_answer"
                        class="form-select"
                        required>

                        <option value="A">
                            Option A
                        </option>

                        <option value="B">
                            Option B
                        </option>

                        <option value="C">
                            Option C
                        </option>

                        <option value="D">
                            Option D
                        </option>

                    </select>

                </div>


                <button
                    type="submit"
                    name="add_question"
                    class="btn btn-primary">

                    Add Question

                </button>

            </form>

        </div>

    </div>


    <!-- Existing Quizzes -->

    <h4 class="mb-3">
        Existing Quizzes
    </h4>


    <div class="row">

        <?php if ($quizzes && $quizzes->num_rows > 0) { ?>

            <?php while ($quiz = $quizzes->fetch_assoc()) { ?>

                <?php

                $quiz_id = $quiz["id"];

                $question_sql =
                    "SELECT COUNT(*) AS total
                     FROM quiz_questions
                     WHERE quiz_id = ?";

                $question_stmt =
                    $conn->prepare($question_sql);

                $question_stmt->bind_param(
                    "i",
                    $quiz_id
                );

                $question_stmt->execute();

                $question_result =
                    $question_stmt->get_result();

                $question_count =
                    $question_result->fetch_assoc()["total"];

                $question_stmt->close();

                ?>


                <div class="col-md-6 mb-4">

                    <div class="card shadow h-100">

                        <div class="card-body">

                            <h5 class="card-title">

                                <?php
                                echo htmlspecialchars(
                                    $quiz["quiz_title"]
                                );
                                ?>

                            </h5>


                            <p>

                                <strong>
                                    Course:
                                </strong>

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


                            <p>

                                <strong>
                                    Questions:
                                </strong>

                                <?php
                                echo $question_count;
                                ?>

                            </p>


                            <a
                                href="admin_quizzes.php?delete=<?php echo $quiz["id"]; ?>"
                                class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this quiz and all its questions?');">

                                Delete Quiz

                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="alert alert-info">

                No quizzes available.

            </div>

        <?php } ?>

    </div>


    <a
        href="admin_dashboard.php"
        class="btn btn-secondary mt-3 mb-5">

        Back to Admin Dashboard

    </a>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>