<?php

require_once "config/database.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    if ($name == "" || $email == "" || $subject == "" || $message == "") {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $sql = "INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssss",
            $name,
            $email,
            $subject,
            $message
        );

        if ($stmt->execute()) {

            $success = "Your message has been sent successfully.";

        } else {

            $error = "Something went wrong. Please try again.";

        }

        $stmt->close();
    }
    

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssss",
        $name,
        $email,
        $subject,
        $message
    );

    if ($stmt->execute()) {

        $success = "Your message has been sent successfully.";

    } else {

        $error = "Something went wrong. Please try again.";

    }

    $stmt->close();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us - Educational Website</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body>

    <div class="container mt-5">

        <h1 class="text-center mb-4">
            Contact Us
        </h1>

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card shadow p-4">

                    <h3 class="mb-4">
                        Send Us a Message
                    </h3>

<?php if ($success != "") { ?>

    <div class="alert alert-success">
        <?php echo $success; ?>
    </div>

<?php } ?>

<?php if ($error != "") { ?>

    <div class="alert alert-danger">
        <?php echo $error; ?>
    </div>

<?php } ?>

                    <form method="post">

                        <div class="mb-3">

                            <label class="form-label">
                                Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Enter your name"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Subject
                            </label>

                            <input
                                type="text"
                                name="subject"
                                class="form-control"
                                placeholder="Enter subject"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Message
                            </label>

                            <textarea
                                name="message"
                                class="form-control"
                                rows="5"
                                placeholder="Enter your message"
                                required></textarea>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary">
                            Send Message
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <div class="text-center mt-4">

            <a href="index.php" class="btn btn-secondary">
                Back to Home
            </a>

        </div>

    </div>

</body>

</html>