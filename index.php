<?php include "db.php"; 

$sql = "SELECT * FROM teachers ORDER BY id ASC LIMIT 4";
$result = $conn->query($sql);
$teachers = [];
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $teachers[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Explore IT</title>
<link rel="stylesheet" href="/exploreit/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    /* CTA Section Styling */
.cta-section {
    background: url('img/cta-bg.jpg') no-repeat center center;
    background-size: cover;
    background-attachment: fixed; /* প্যারালাক্স ইফেক্টের জন্য */
}

.cta-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, rgba(142, 68, 173, 0.85), rgba(41, 128, 185, 0.85));
    z-index: 1;
}

.spacing-2 {
    letter-spacing: 2px;
}

/* Custom Buttons */
.btn-outline-apply {
    color: white;
    border: 2px solid white;
    transition: all 0.3s ease;
}

.btn-outline-apply:hover {
    background-color: white;
    color: #8e44ad;
}

.btn-contact {
    background-color: #ff3366; /* আপনার থিম অনুযায়ী কালার দিন */
    color: white;
    border: 2px solid #ff3366;
    transition: all 0.3s ease;
}

.btn-contact:hover {
    background-color: transparent;
    color: white;
    border-color: white;
}


</style>
</head>

<body>

<?php include "header.php"; ?>

<!-- ================= HERO SAME ================= -->

<section class="hero-section position-relative overflow-hidden">
    <div id="heroCarousel" class="carousel slide h-100" data-bs-ride="carousel">
        
        <div class="carousel-inner h-100">
            
            <div class="carousel-item active h-100" style="background-image: url('your-image-1.jpg'); background-size: cover; background-position: center;">
                <div class="hero-overlay"></div>
                <div class="container h-100 d-flex flex-column justify-content-center align-items-center text-center text-white position-relative" style="z-index: 2;">
                    <p class="fs-4 mb-0 fw-light">Welcome to our Traning Institute</p>
                    <h3 class="display-2 fw-bold mb-4">Welcome to our Traning Institute</h3>
                    <a href="/exploreit/courses.php" class="btn btn-learn-more" style="background-color: #ff758c !important; color: white !important;">Learn More</a>
                </div>
            </div>

            <div class="carousel-item h-100" style="background-image: url('your-image-2.jpg'); background-size: cover; background-position: center;">
                <div class="hero-overlay"></div>
                <div class="container h-100 d-flex flex-column justify-content-center align-items-center text-center text-white position-relative" style="z-index: 2;">
                    <p class="fs-4 mb-0 fw-light">Networking Class</p>
                    <h1 class="display-1 fw-bold mb-4">Networking Class</h1>
                    <a href="/exploreit/courses.php" class="btn btn-learn-more" style="background-color: #ff758c !important; color: white !important;">Learn More</a>
                </div>
            </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon-custom" aria-hidden="true">
                <i class="fas fa-chevron-left"></i>
            </span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon-custom" aria-hidden="true">
                <i class="fas fa-chevron-right"></i>
            </span>
        </button>

        <div class="wave-container">
            <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
                <path fill="#ffffff" fill-opacity="1" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z"></path>
            </svg>
        </div>
    </div>
</section>

<!-- ================= logo here   ================= -->
<?php
// Partner logos array
$partners = [
    ["src" => "/exploreit/img/amazon-logo.png", "alt" => "Amazon"],
    ["src" => "/exploreit/img/freelancer-logo.png", "alt" => "Freelancer"],
    ["src" => "/exploreit/img/fiverr-logo.png", "alt" => "Fiverr"],
    ["src" => "/exploreit/img/upwork-logo.png", "alt" => "Upwork"],
    ["src" => "/exploreit/img/toptal-logo.png", "alt" => "Toptal"]
];
?>

<section class="partner-section py-4">
    <div class="container">
        <div class="row justify-content-center align-items-center g-4 opacity-75">
            <?php foreach($partners as $partner): ?>
                <div class="col-6 col-md-2 text-center">
                    <img src="<?php echo $partner['src']; ?>" class="img-fluid partner-logo" alt="<?php echo $partner['alt']; ?>">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= COURSES ================= -->

<section class="courses-section py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold text-secondary spacing-1">Join Our Learn Courses</h6>
            <h2 class="display-6 fw-bold color-primary">Our Best Courses</h2>
        </div>

        <div class="row g-4">
            <?php
            // এখানে LIMIT 6 যোগ করা হয়েছে যাতে শুধু ৬টি কোর্স আসে
            $sql = "SELECT * FROM courses WHERE status = 1 ORDER BY id ASC LIMIT 6";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>

            <div class="col-md-4">
                <div class="course-card border-0 shadow-sm cursor-pointer" 
                     data-bs-toggle="modal" 
                     data-bs-target="#courseModal<?php echo $row['id']; ?>"
                     style="cursor: pointer;">
                    
                    <div class="position-relative">
                       <img src="/exploreit/img/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['title']; ?>">
                        <span class="badge-duration"><?php echo $row['duration']; ?></span>
                    </div>

                    <div class="card-body p-4 text-center">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="price-tag fw-bold"><?php echo $row['price']; ?></span>
                            <div class="stars text-warning">
                                <?php 
                                for($i=1; $i<=5; $i++){
                                    echo ($i <= $row['rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                }
                                ?>
                            </div>
                        </div>

                        <h5 class="card-title fw-bold mb-3"><?php echo $row['title']; ?></h5>

                        <div class="d-flex justify-content-center gap-3 text-secondary small">
                            <span><i class="fas fa-book-open me-1"></i> <?php echo $row['lessons']; ?></span>
                            <span><i class="far fa-clock me-1"></i> <?php echo $row['hours']; ?></span>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 d-flex align-items-center px-4 pb-4">
                        <img src="/exploreit/img/<?php echo $row['instructor_image']; ?>" class="rounded-circle me-2" width="35" alt="<?php echo $row['instructor']; ?>" style="height: 35px; object-fit: cover;">
    
                        <span class="small text-muted">
                        By <strong><?php echo $row['instructor']; ?></strong>
                        </span>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="courseModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg overflow-hidden">
                        
                        <div class="modal-header border-0 text-white py-2" style="background: linear-gradient(135deg, #6a11cb, #2575fc);">
                            <small class="modal-title fw-bold"><i class="fas fa-desktop me-2"></i> <?php echo $row['title']; ?></small>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-0">
                            <img src="/exploreit/img/<?php echo $row['image']; ?>" class="img-fluid w-100" style="height: 280px; object-fit: cover;">

                            <div class="row g-0 text-center border-bottom bg-light">
                                <div class="col-6 py-3 border-end">
                                    <i class="fas fa-tags text-primary mb-2"></i>
                                    <small class="text-muted d-block">Course Fee</small>
                                    <span class="fw-bold text-primary"><?php echo $row['price']; ?> BDT</span>
                                </div>
                                <div class="col-6 py-3">
                                    <i class="fas fa-calendar-alt text-success mb-2"></i>
                                    <small class="text-muted d-block">Duration</small>
                                    <span class="fw-bold text-success"><?php echo $row['duration']; ?></span>
                                </div>
                            </div>

                            <div class="p-4">
                                <div class="row g-4">
                                    <?php 
                                    $details = json_decode($row['course_details'], true); 
                                    if (!empty($details)) {
                                        foreach ($details as $category => $topics) {
                                    ?>
                                        <div class="col-md-6">
                                            <h6 class="fw-bold text-dark border-start border-4 border-primary ps-2 mb-3">
                                                <?php echo $category; ?>
                                            </h6>
                                            <ul class="list-unstyled small ps-2">
                                                <?php foreach ($topics as $topic) { ?>
                                                    <li class="mb-2 text-secondary">
                                                        <i class="fas fa-check-circle text-success me-2"></i>
                                                        <?php echo $topic; ?>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                    <?php 
                                        } 
                                    } else {
                                        echo "<div class='col-12'><p class='text-muted'>No details available for this course.</p></div>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer border-0 p-3 bg-light">
                            <button type="button" class="btn btn-sm btn-outline-secondary px-4 rounded-pill" data-bs-dismiss="modal">Close</button>
                            <a href="apply.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary px-4 rounded-pill shadow-sm">Enroll Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <?php 
                } 
            } else {
                echo "<p class='text-center'>No courses available at the moment.</p>";
            }
            ?>
        </div>

        <div class="text-center mt-5">
            <a href="/exploreit/courses.php" class="view-all-link fw-bold text-decoration-none">
                View All Courses <i class="fas fa-long-arrow-alt-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
<!-- ================= progress  counting section ================= -->
<?php
// Stats data
$stats = [
    ["target" => 25, "label" => "Teachers +"],
    ["target" => 10, "label" => "Courses +"],
    ["target" => 550, "label" => "Trained Students +"],
    ["target" => 16, "label" => "Awards Achieved +"]
];
?>

<section class="stats-section position-relative py-5">
    <div class="stats-overlay"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="row text-white text-center py-5">
            <?php foreach($stats as $stat): ?>
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <h2 class="display-4 fw-bold counter" data-target="<?php echo $stat['target']; ?>">0</h2>
                    <p class="mb-0 fw-light"><?php echo $stat['label']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= Why Chose us  ================= -->
<?php
// Feature cards data with links
$features = [
    [
        "icon" => "fas fa-user-tie",
        "title" => "Lifetime Support",
        "desc"  => "Getting Lifetime Support From Us",
        "link"  => "/exploreit/support.php" 
    ],
    [
        "icon" => "fas fa-users",
        "title" => "Career Placement Support",
        "desc"  => "Career Placement Support",
        "link"  => "/exploreit/placement.php"
    ],
    [
        "icon" => "fas fa-video",
        "title" => "Class Videos",
        "desc"  => "Every Class Videos",
        "link"  => "/exploreit/videos.php"
    ],
    [
        "icon" => "fas fa-desktop",
        "title" => "Practice Lab Support",
        "desc"  => "Practice Lab Support",
        "link"  => "/exploreit/practice.php"
    ]
];
?>

<section class="why-choose-us py-5 bg-light">
    <div class="container py-lg-5">
        <div class="row align-items-center">
            
            <div class="col-lg-5 mb-5 mb-lg-0">
                <h6 class="text-uppercase fw-bold text-secondary small spacing-1 mb-2">Why Choose</h6>
                <h2 class="display-6 fw-bold color-navy mb-4">Why You Are Choosing Us</h2>
                <p class="text-muted leading-relaxed">
                    We have designed our courses with the most demanding professional skills. 
                    The knowledge, experience, and expertise gained through the program will 
                    ensure your desired job in the global market.
                </p>
            </div>

            <div class="col-lg-7">
                <div class="row g-4">
                    <?php foreach($features as $feature): ?>
                        <div class="col-md-6">
                            <a href="<?php echo $feature['link']; ?>" class="text-decoration-none d-block h-100">
                                <div class="feature-card text-center p-5 bg-white shadow-sm border-0 rounded-3 h-100 transition-card">
                                    <div class="icon-box mb-3 text-pink">
                                        <i class="<?php echo $feature['icon']; ?> fs-1"></i>
                                    </div>
                                    <h5 class="fw-bold color-navy mb-3"><?php echo $feature['title']; ?></h5>
                                    <p class="text-muted small mb-0"><?php echo $feature['desc']; ?></p>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- =================   ================= -->
<section class="cta-section position-relative py-5">
    <div class="cta-overlay"></div>
    
    <div class="container position-relative py-5" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <p class="text-uppercase small fw-bold spacing-2 mb-3">Start Learning With Us !!</p>
                <h2 class="display-4 fw-bold mb-5">Enhance Your Skills With Best Courses</h2>
                
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <?php
                    // CTA buttons array
                    $cta_buttons = [
                        ["text" => "Apply Now", "link" => "apply.php", "class" => "btn-outline-apply"],
                        ["text" => "Contact Us", "link" => "contact.php", "class" => "btn-contact"]
                    ];

                    foreach ($cta_buttons as $btn) {
                        echo '<a href="' . $btn['link'] . '" class="btn ' . $btn['class'] . ' px-5 py-3 rounded-pill fw-bold">' . $btn['text'] . '</a>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= TEACHERS ================= -->

<section class="teachers-section py-5 bg-white">
    <div class="container py-lg-5">
        <div class="row align-items-center">
            
            <div class="col-lg-5 mb-5 mb-lg-0">
                <h6 class="text-uppercase fw-bold text-secondary small spacing-1 mb-2">Experienced Professionals</h6>
                <h2 class="display-6 fw-bold color-navy mb-4">Meet Our Teachers</h2>
                
                <div class="teacher-description text-muted">
                    <p class="mb-4">
                        At Explore IT, our instructors are industry experts dedicated to providing high-quality, hands-on training. Our teaching methodology focuses on bridging the gap between theoretical knowledge and practical application.
                    </p>
                    <p>
                        Under the mentorship of experienced professionals like Nasir Sir, students gain deep insights into web development and the outsourcing marketplace. Our team is committed to guiding every student toward a successful career in the ever-evolving IT industry.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="row g-3">
                    <?php if(!empty($teachers)): ?>
                        <?php foreach($teachers as $teacher): ?>
                        <div class="col-6">
                            <div class="teacher-card position-relative overflow-hidden rounded-4">
                                <img src="/exploreit/img/<?php echo $teacher['image']; ?>" class="img-fluid w-100" alt="<?php echo $teacher['name']; ?>">
                                <div class="teacher-overlay d-flex flex-column justify-content-center align-items-center text-white text-center">
                                    <h5 class="fw-bold mb-0"><?php echo $teacher['name']; ?></h5>
                                    <p class="small mb-0"><?php echo $teacher['designation']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center">No teachers found!</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>



<!-- ================= Student Feedback ================= -->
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

<a href="javascript:void(0)" id="scrollTop" class="scroll-top-btn">
    <i class="fas fa-arrow-up"></i>
</a>
<!-- ================= FOOTER section================= -->

<?php include 'footer.php'; ?>
<script>
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        // স্ক্রল ৫০ পিক্সেলের বেশি হলে নিচের ক্লাসগুলো যোগ হচ্ছে
        navbar.classList.add('scrolled', 'navbar-light', 'bg-white', 'shadow');
        navbar.classList.remove('navbar-dark');
    } else {
        // স্ক্রল একদম উপরে থাকলে আগের অবস্থায় ফিরে যাচ্ছে
        navbar.classList.remove('scrolled', 'navbar-light', 'bg-white', 'shadow');
        navbar.classList.add('navbar-dark');
    }
});
</script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll('.counter');
    const speed = 200; // যত বড় সংখ্যা দিবেন তত ধীরে কাউন্ট হবে

    const startCounter = (counter) => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;

            const inc = target / speed;

            if (count < target) {
                counter.innerText = Math.ceil(count + inc);
                setTimeout(updateCount, 15);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    };

    // যখন ইউজার স্ক্রল করে এই সেকশনে আসবে তখনই কাউন্ট শুরু হবে
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                startCounter(entry.target);
                observer.unobserve(entry.target); // একবার কাউন্ট হয়ে গেলে আর হবে না
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</body>
</html>