<?php
include 'db.php';

// সেশন স্টার্ট করতে হবে মেসেজ দেখানোর জন্য
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $course_type = mysqli_real_escape_string($conn, $_POST['course_type']);

    $final_course = $course . " (" . $course_type . ")";

    $sql = "INSERT INTO students (name, email, phone, course) VALUES ('$name', '$email', '$phone', '$final_course')";

    if (mysqli_query($conn, $sql)) {
        // সেশনে মেসেজটি সেভ করে রাখুন
        $_SESSION['success_msg'] = "Application Submitted Successfully!";
    } else {
        $_SESSION['error_msg'] = "Error: " . mysqli_error($conn);
    }

    // ফর্ম সাবমিট হওয়ার পর পেজটি রিডাইরেক্ট করুন
    header("Location: apply.php");
    exit(); // রিডাইরেক্ট করার পর কোড এক্সিকিউশন বন্ধ করা জরুরি
}

// রিডাইরেক্ট হয়ে আসার পর সেশন থেকে মেসেজটি নিয়ে ভ্যারিয়েবলে রাখুন
$message = "";
if (isset($_SESSION['success_msg'])) {
    $message = "<div class='alert alert-success mt-3'>" . $_SESSION['success_msg'] . "</div>";
    unset($_SESSION['success_msg']); // একবার দেখানোর পর মুছে ফেলুন
}
if (isset($_SESSION['error_msg'])) {
    $message = "<div class='alert alert-danger mt-3'>" . $_SESSION['error_msg'] . "</div>";
    unset($_SESSION['error_msg']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply - Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="/exploreit/style.css">
    
    <style>
        /* আপনার দেওয়া স্টাইলগুলো এখানে থাকবে */
        .about-banner {
            min-height: 400px;
            background-image: linear-gradient(90deg, rgba(142, 68, 173, 0.8) 0%, rgba(41, 128, 185, 0.8) 100%), url('library-bg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-bottom: 100px;
            overflow: hidden;
        }
        .wave-container { position: absolute; bottom: -1px; width: 100%; line-height: 0; z-index: 10; }
        .custom-apply-input { border: 1px solid #eee; padding: 12px 20px; border-radius: 50px; font-size: 0.9rem; background-color: #fdfdfd; transition: all 0.3s ease; }
        .btn-confirm { background-color: #28a745; color: white; border-radius: 5px; transition: all 0.3s ease; }
        .btn-confirm:hover { background-color: #218838; color: white; transform: translateY(-2px); }
    </style>
</head>
<body>

    <?php include 'header.php'; // যদি নেভবার আলাদা ফাইলে থাকে ?>

    <section class="about-banner position-relative">
        <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
            <h1 class="display-4 fw-bold mt-5">Apply now</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white opacity-75">Apply</li>
                </ol>
            </nav>
        </div>
        <div class="wave-container">
            <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
                <path fill="#ffffff" fill-opacity="1" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
            </svg>
        </div>
    </section>

    <section class="apply-section py-5 bg-white">
        <div class="container">
            <div class="apply-form-wrapper p-4 p-md-5 rounded-4 shadow-sm border">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5 text-center border-end-lg">
                        <img src="img/apply-illustration.gif" alt="Interested" class="img-fluid" style="max-width: 200px;">
                        <h2 class="fw-bold color-navy mb-3">Are you Interested !</h2>
                        <p class="text-muted small">Fill out the form to join our premier IT training community.</p>
                        <?php echo $message; ?> </div>

                    <div class="col-lg-7">
                        <h4 class="fw-bold color-navy mb-4 text-center">Fill The Form With Correct Information</h4>
                        <form action="apply.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Course</label>
                                <select name="course" class="form-select custom-apply-input" required>
                                <option value="" disabled selected>-- Selected Course --</option>
        
                        <?php
                            // ডাটাবেজ থেকে একটিভ কোর্সগুলো নিয়ে আসা
                            $sql = "SELECT title FROM courses WHERE status = 1 ORDER BY title ASC";
                            $result = mysqli_query($conn, $sql);

                            if (mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                            // ডাটাবেজের 'title' কলাম থেকে ভ্যালুগুলো আসবে
                            echo '<option value="' . $row['title'] . '">' . $row['title'] . '</option>';
                            }
                            } else {
                                echo '<option value="">No Courses Available</option>';
                            }
                        ?>
        
                            </select>
                            </div>


                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Course Type</label>
                                <select name="course_type" class="form-select custom-apply-input" required>
                                    <option value="offline">Offline</option>
                                    <option value="online">Online</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Full Name</label>
                                <input type="text" name="name" class="form-control custom-apply-input" placeholder="Enter Your Full Name" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Email</label>
                                <input type="email" name="email" class="form-control custom-apply-input" placeholder="Enter Your Email" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">Contact</label>
                                <input type="text" name="phone" class="form-control custom-apply-input" placeholder="Enter Contact Number" required>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-confirm px-5 py-2 fw-bold">Confirm</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll script
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                navbar.classList.remove('navbar-dark');
                navbar.classList.add('navbar-light');
            } else {
                navbar.classList.remove('scrolled');
                navbar.classList.remove('navbar-light');
                navbar.classList.add('navbar-dark');
            }
        });
    </script>
    <script src="script.js"></script>

</body>
</html>