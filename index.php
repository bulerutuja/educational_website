<?php
require_once "config/database.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Educational Website</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body>

<!-- Navigation Bar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="index.php">

            Educational Website

        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div
            class="collapse navbar-collapse"
            id="mainNavbar">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active"
                       href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="courses.php">
                        Courses
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="teachers.php">
                        Teachers
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="materials.php">
                        Study Materials
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="about.php">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="contact.php">
                        Contact
                    </a>
                </li>

                <li class="nav-item ms-lg-2">
                    <a class="btn btn-light btn-sm mt-1"
                       href="login.php">
                        Student Login
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>


<!-- Hero Section -->

<section class="bg-light py-5">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-7">

                <h1 class="display-5 fw-bold">
                    Learn. Grow. Succeed.
                </h1>

                <p class="lead mt-3">

                    Welcome to our Educational Website.
                    Explore courses, learn from experienced
                    teachers and access useful study materials
                    to improve your knowledge and skills.

                </p>

                <a
                    href="courses.php"
                    class="btn btn-primary btn-lg">

                    Explore Courses

                </a>

                <a
                    href="register.php"
                    class="btn btn-outline-primary btn-lg ms-2">

                    Register Now

                </a>

            </div>


            <div class="col-md-5 text-center mt-4 mt-md-0">

                <div class="card shadow">

                    <div class="card-body p-5">

                        <h2 class="text-primary">
                            Online Learning
                        </h2>

                        <p class="text-muted mb-0">

                            Quality learning resources
                            available in one place.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Features -->

<section class="py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            What We Provide
        </h2>


        <div class="row g-4">

            <div class="col-md-4">

                <div class="card shadow h-100">

                    <div class="card-body text-center p-4">

                        <h4 class="text-primary">
                            Courses
                        </h4>

                        <p>

                            Explore different courses
                            designed to develop technical
                            and professional skills.

                        </p>

                        <a
                            href="courses.php"
                            class="btn btn-primary">

                            View Courses

                        </a>

                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="card shadow h-100">

                    <div class="card-body text-center p-4">

                        <h4 class="text-success">
                            Study Materials
                        </h4>

                        <p>

                            Access useful notes and
                            learning materials for
                            different subjects.

                        </p>

                        <a
                            href="materials.php"
                            class="btn btn-success">

                            View Materials

                        </a>

                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="card shadow h-100">

                    <div class="card-body text-center p-4">

                        <h4 class="text-warning">
                            Expert Teachers
                        </h4>

                        <p>

                            Learn about our teachers
                            and their academic and
                            professional experience.

                        </p>

                        <a
                            href="teachers.php"
                            class="btn btn-warning">

                            View Teachers

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Footer -->

<footer class="bg-dark text-white py-4">

    <div class="container text-center">

        <p class="mb-1">
            © 2026 Educational Website
        </p>

        <p class="mb-0">
            Learn Today, Build Your Future.
        </p>

    </div>

</footer>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>