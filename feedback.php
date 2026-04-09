<?php 
include "db.php"; 

// ডাইনামিক পেজ টাইটেল বের করা
$current_page = basename($_SERVER['PHP_SELF']); 
$page_title = str_replace(".php", "", $current_page);
$display_title = ucwords(str_replace(["_", "-"], " ", $page_title));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $display_title; ?> - Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/exploreit/style.css">
    
    <style>
        .about-banner {
            min-height: 400px;
            background-image: linear-gradient(90deg, rgba(142, 68, 173, 0.8) 0%, rgba(41, 128, 185, 0.8) 100%), 
                              url('img/library-bg.jpg'); 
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
        .color-navy { color: #2d3954; }
        .spacing-1 { letter-spacing: 2px; }
        .leading-relaxed { line-height: 1.8; }
        .student-thumb { width: 60px; height: 60px; object-fit: cover; border: 2px solid #ff3366; }
        .text-pink { color: #ff3366; }
    </style>
</head>
<body>

<?php include "header.php"; ?>

<section class="about-banner position-relative">
    <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold mt-5"><?php echo $display_title; ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-white text-decoration-none">About</a></li>
                <li class="breadcrumb-item active text-white opacity-75" aria-current="page"><?php echo $display_title; ?></li>
            </ol>
        </nav>
    </div>
    <div class="wave-container">
        <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
            <path fill="#ffffff" fill-opacity="1" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
        </svg>
    </div>
</section>

<section class="testimonials-section py-5 bg-light">
    <div class="container py-lg-5">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold text-secondary small spacing-1 mb-2">Testimonials</h6>
            <h2 class="display-6 fw-bold color-navy">Our Happy Students & Feedbacks</h2>
        </div>

        <div class="row g-4">
            <?php
            // 'feedback' টেবিল থেকে ডাটা কল করা
            $sql = "SELECT * FROM feedback WHERE status = 1 ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card p-4 h-100 bg-white shadow-sm rounded-4 border-0 d-flex flex-column">
                    <div class="quote-icon mb-3">
                        <i class="fas fa-quote-left fs-3 text-pink"></i>
                    </div>
                    <p class="text-muted small mb-4 leading-relaxed">
                        "<?php echo htmlspecialchars($row['feedback_text']); ?>"
                    </p>
                    <div class="d-flex align-items-center mt-auto">
                        <img src="img/<?php echo $row['student_image']; ?>" class="rounded-circle me-3 student-thumb" alt="<?php echo $row['student_name']; ?>">
                        <div>
                            <h6 class="fw-bold color-navy mb-0"><?php echo $row['student_name']; ?></h6>
                            <small class="text-muted"><?php echo $row['course_name']; ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                }
            } else {
                echo "<div class='col-12 text-center'><p class='text-muted'>No feedback found yet.</p></div>";
            }
            ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

    <script>
        // নেভবার স্ক্রল ইফেক্ট
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled', 'navbar-light');
                navbar.classList.remove('navbar-dark');
            } else {
                navbar.classList.remove('scrolled', 'navbar-light');
                navbar.classList.add('navbar-dark');
            }
        });
    </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</body>
</html>