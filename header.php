<?php
// বর্তমানে কোন পেজে আছেন তা বের করার জন্য
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="/exploreit/img/explore-logo4-1.png" alt="Explore IT" class="nav-logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="/exploreit/index.php">Home</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">About</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/exploreit/about.php">About Us</a></li>
                        <li><a class="dropdown-item" href="/exploreit/instructors.php">Instructor / Teachers</a></li>
                        <li><a class="dropdown-item" href="/exploreit/feedback.php">Student Feedback</a></li>
                        <li><a class="dropdown-item" href="/exploreit/success.php">Success Journey</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'courses.php') ? 'active' : ''; ?>" href="/exploreit/courses.php">Courses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>" href="/exploreit/gallery.php">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'blog.php') ? 'active' : ''; ?>" href="/exploreit/blog.php">News / Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>" href="/exploreit/contact.php">Contact</a>
                </li>
            </ul>

            <div class="d-flex align-items-center text-white">
    <a href="/exploreit/apply.php" class="btn btn-apply me-3">
        <i class="fas fa-user me-2"></i>Apply
    </a>
    <i id="themeToggle" class="fas fa-moon" style="cursor: pointer; font-size: 1.2rem;"></i>
</div>
        </div>
    </div>
</nav>