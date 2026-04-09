<?php 
// ডাটাবেস কানেকশন ইনক্লুড করা (যদি ভবিষ্যতে ডাটাবেস থেকে টেক্সট আনতে চান)
include 'db.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructors - Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/exploreit/style.css">
    
    <style>
        /* আপনার অরিজিনাল ডিজাইন ও সিএসএস (কোনো পরিবর্তন নেই) */
        .about-banner {
            min-height: 400px;
            background-image: linear-gradient(90deg, rgba(142, 68, 173, 0.8) 0%, rgba(41, 128, 185, 0.8) 100%), 
                              url('library-bg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-bottom: 100px;
            overflow: hidden;
        }
        .instructor-card {
            position: relative;
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            padding: 10px;
            height: 100%;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            transition: all 0.45s ease;
        }
        .instructor-card::before {
            content:""; position:absolute; inset:0; padding:2px; border-radius:20px;
            background: linear-gradient(135deg,#0d6efd,#6610f2,#20c997);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor; mask-composite: exclude; pointer-events:none;
        }
        .instructor-card:hover { transform: translateY(-12px) scale(1.02); }
        .instructor-img { width:100%; height:260px; object-fit:cover; border-radius:16px; }
        .instructor-info { padding:18px 10px 8px; }
        .instructor-info h5 { font-weight:700; color:#2d3954; }
        .instructor-info p { font-size:14px; margin-bottom:12px; }
        .social-icons { display:flex; justify-content:center; gap:12px; }
        .social-icons a {
            width:36px; height:36px; border-radius:50%; display:flex;
            align-items:center; justify-content:center; background:#f1f3f7;
            color:#0d6efd; font-size:14px; transition:.3s;
        }
        .social-icons a:hover { background:linear-gradient(135deg,#0d6efd,#6610f2); color:#fff; }
        .wave-container { position: absolute; bottom: -1px; width: 100%; line-height: 0; z-index: 10; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="about-banner position-relative">
    <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold mt-5">Instructor / Teachers</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white opacity-75">Instructors</li>
            </ol>
        </nav>
    </div>
    <div class="wave-container">
        <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
            <path fill="#ffffff" fill-opacity="1" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
        </svg>
    </div>
</section>

<section class="instructors-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-uppercase text-primary fw-semibold">Our Experts</h6>
            <h2 class="fw-bold" style="color: #2d3954;">Meet Our Instructors</h2>
        </div>

        <div class="row g-4">
            <?php
            // ২. ডাটাবেস থেকে সব টিচার নিয়ে আসা
            $sql = "SELECT * FROM teachers";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
                <div class="col-lg-3 col-md-6">
                    <div class="instructor-card text-center">
                        <img src="img/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" class="img-fluid instructor-img">
                        <div class="instructor-info">
                            <h5 class="fw-bold mb-1"><?php echo $row['name']; ?></h5>
                            <p class="text-muted mb-2"><?php echo $row['designation']; ?></p>
                            <div class="social-icons">
                                <a href="<?php echo $row['facebook_url']; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a href="<?php echo $row['linkedin_url']; ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                }
            } else {
                echo "<div class='col-12 text-center'><p>No data found.</p></div>";
            }
            ?>
        </div>
    </div>
</section>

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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</body>
</html>