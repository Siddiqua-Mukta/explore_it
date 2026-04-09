<?php
include "db.php";

// ভ্যারিয়েবল ডিফাইন করা হলো যাতে undefined variable error না আসে
$page_title = "Courses";
$home_url = "index.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Courses</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link rel="stylesheet" href="/exploreit/style.css">

<style>

/* Banner Styling with Gradient and Fixed Background */
.about-banner {
    min-height: 400px;
    background-image: linear-gradient(90deg, rgba(142, 68, 173, 0.8) 0%, rgba(41, 128, 185, 0.8) 100%), 
                      url('library-bg.jpg'); /* আপনার লাইব্রেরি ইমেজ পাথটি দিন */
    background-size: cover;
    background-position: center;
    background-attachment: fixed; /* প্যারালাক্স ইফেক্ট এর জন্য */
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Wave container fix */
.wave-container {
    position: absolute;
    bottom: -1px; /* Prevents tiny gaps */
    width: 100%;
    line-height: 0;
    z-index: 10; /* Keeps it above the images */
}

/* ব্যানার যাতে ওয়েভের কারণে ছোট না হয়ে যায় */
.about-banner {
    padding-bottom: 100px; /* ওয়েভের জন্য বাড়তি জায়গা */
    overflow: hidden;
}

/* Typography & Colors */
.color-navy {
    color: #2d3954;
}

.spacing-1 {
    letter-spacing: 2px;
}

.leading-relaxed {
    line-height: 1.8;
    font-size: 1rem;
}

/* Make card clickable and hover effect */
.course-card.cursor-pointer {
    cursor: pointer;
    transition: transform 0.3s;
}
.course-card.cursor-pointer:hover {
    transform: scale(1.02);
}


</style>
</head>

<body>

<?php include "header.php"; ?>


<section class="about-banner position-relative">
    <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold mt-5">Courses</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="#" class="text-white text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white opacity-75" aria-current="page">Courses</li>
            </ol>
        </nav>
    </div>
    <div class="wave-container">
            <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
                <path fill="#ffffff" fill-opacity="1" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
            </svg>
        </div>
</section>

<section class="courses-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold text-secondary">All Courses</h6>
            <h2 class="fw-bold">Explore Our Courses</h2>
        </div>

        <div class="row g-4">
            <?php
            $sql = "SELECT * FROM courses WHERE status = 1 ORDER BY id ASC";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-md-4">
                <div class="course-card border-0 shadow-sm cursor-pointer"
                     data-bs-toggle="modal" 
                     data-bs-target="#courseModal<?php echo $row['id']; ?>">
                     
                    <div class="position-relative">
                        <img src="img/<?php echo $row['image']; ?>" class="card-img-top" alt="">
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

                        <h5 class="fw-bold mb-3"><?php echo $row['title']; ?></h5>

                        <div class="d-flex justify-content-center gap-3 text-secondary small">
                            <span><i class="fas fa-book-open"></i> <?php echo $row['lessons']; ?></span>
                            <span><i class="far fa-clock"></i> <?php echo $row['hours']; ?></span>
                        </div>
                    </div>

                   <div class="card-footer bg-white border-0 d-flex align-items-center px-4 pb-4">
                        <img src="img/<?php echo $row['instructor_image']; ?>" class="rounded-circle me-2" width="35" alt="<?php echo $row['instructor']; ?>" style="height: 35px; object-fit: cover;">
    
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
                <img src="img/<?php echo $row['image']; ?>" class="img-fluid w-100" style="height: 280px; object-fit: cover;">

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
                        // ডাটাবেস থেকে JSON ডাটা নিয়ে অ্যারেতে কনভার্ট করা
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
                echo "<p class='text-center'>No courses available</p>";
            }
            ?>
        </div>
    </div>
</section>

<?php include "footer.php"; ?>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</body>
</html>