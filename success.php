<?php 
// ডাটাবেস কানেকশন ইনক্লুড করা (যদি ভবিষ্যতে ডাটাবেস থেকে টেক্সট আনতে চান)
include 'db.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Successful Students - Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/exploreit/style.css">
    
    <style>
        /* Unique Video Card Design */
        .video-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            border: none;
        }

        .video-thumb-container {
            position: relative;
            cursor: pointer;
            overflow: hidden;
        }

        .video-thumb-container img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .play-btn {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            background: rgba(233, 30, 99, 0.9);
            color: #white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            z-index: 5;
            transition: 0.3s;
            border: 4px solid #fff;
            color: #fff;
        }

        .video-card:hover .video-thumb-container img {
            transform: scale(1.1);
        }

        .video-card:hover .play-btn {
            background: #2d3954;
            transform: translate(-50%, -50%) scale(1.1);
        }

        .story-info {
            padding: 20px;
            background: #fff;
        }

        .story-info h5 {
            font-weight: 700;
            color: #2d3954;
            margin-bottom: 5px;
        }

        .badge-course {
            background: #f1f3f7;
            color: #e91e63;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Banner styling (As per your request) */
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
        .wave-container { position: absolute; bottom: -1px; width: 100%; line-height: 0; z-index: 10; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="about-banner position-relative">
    <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold mt-5">Success Journey</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white opacity-75">Success Journey</li>
            </ol>
        </nav>
    </div>
    <div class="wave-container">
        <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
            <path fill="#ffffff" fill-opacity="1" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
        </svg>
    </div>
</section>

<section class="success-gallery py-5">
    <div class="container py-lg-5">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold text-primary spacing-1">Inspiration</h6>
            <h2 class="display-6 fw-bold color-navy">Watch Their Success Journey</h2>
        </div>

        <div class="row g-4">
            <?php
            $sql = "SELECT * FROM success_stories ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="video-card">
                        <div class="video-thumb-container" onclick="openVideo('<?php echo $row['video_url']; ?>')">
                            <img src="img/<?php echo $row['thumbnail']; ?>" alt="Success Story">
                            <div class="play-btn">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <div class="story-info">
                            <span class="badge-course mb-2 d-inline-block"><?php echo $row['course_name']; ?></span>
                            <h5><?php echo $row['student_name']; ?></h5>
                            <p class="text-muted small">Success at Explore IT</p>
                        </div>
                    </div>
                </div>
            <?php 
                }
            } else {
                echo "<p class='text-center'>No stories found.</p>";
            }
            ?>
        </div>
    </div>
</section>

<div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-header border-0 p-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="videoFrame" src="" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
    function openVideo(url) {
        // ইউটিউব লিঙ্ক হলে এম্বেড ফরম্যাটে রূপান্তর (সহজ করার জন্য)
        let embedUrl = url.replace("watch?v=", "embed/");
        document.getElementById('videoFrame').src = embedUrl + "?autoplay=1";
        var myModal = new bootstrap.Modal(document.getElementById('videoModal'));
        myModal.show();
    }

    // Modal বন্ধ হলে ভিডিও বন্ধ হওয়া
    document.getElementById('videoModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('videoFrame').src = "";
    });
</script>
<script src="script.js"></script>

</body>
</html>