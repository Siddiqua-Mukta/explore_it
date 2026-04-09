<?php 
// আপনার ডাটাবেস কানেকশন ফাইলটি কানেক্ট করা হলো
include 'db.php'; 

// ডাটাবেস থেকে সব ব্লগ ডাটা নিয়ে আসা
$sql = "SELECT * FROM blogs ORDER BY id DESC";
$result = mysqli_query($conn, $sql); // এখানে $conn হলো db.php ফাইলের কানেকশন ভেরিয়েবল
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News & Blog | Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/exploreit/style.css">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        
        /* Navbar Effect */
        .navbar { transition: all 0.4s ease; padding: 15px 0; }
        .navbar.scrolled { background: #ffffff !important; box-shadow: 0 5px 20px rgba(0,0,0,0.1); padding: 10px 0; }
        .navbar.scrolled .nav-link { color: #2d3954 !important; }

        /* Banner */
        .about-banner {
            min-height: 400px;
            background-image: linear-gradient(90deg, rgba(142, 68, 173, 0.8) 0%, rgba(41, 128, 185, 0.8) 100%), url('img/library-bg.jpg');
            background-size: cover; background-position: center; background-attachment: fixed;
            display: flex; flex-direction: column; justify-content: center; position: relative; padding-bottom: 100px; overflow: hidden;
        }

        .wave-container { position: absolute; bottom: -1px; width: 100%; line-height: 0; z-index: 10; }

        /* Blog Card - আগের ডিজাইন অনুযায়ী */
        .blog-card { 
            transition: all 0.3s ease; 
            border: 1px solid #eee; 
            border-radius: 15px; 
            background: #fff; 
            overflow: hidden; 
            cursor: pointer;
            height: 100%;
        }
        .blog-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
        .blog-img img { height: 220px; width: 100%; object-fit: cover; }
        .color-navy { color: #2d3954; }

        /* Modal / Pop-up Style */
        .modal-content { border-radius: 20px; border: none; }
        .blog-modal-img { height: 350px; width: 100%; object-fit: cover; border-radius: 15px; }
    </style>
</head>
<body>

    <?php include 'header.php'; // যদি নেভবার আলাদা ফাইলে থাকে ?>

    <section class="about-banner">
        <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
            <h1 class="display-4 fw-bold mt-5">News / Blog</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase small">
                    <li class="breadcrumb-item"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white opacity-75">Latest News</li>
                </ol>
            </nav>
        </div>
        <div class="wave-container">
            <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
                <path fill="#f8f9fa" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z"></path>
            </svg>
        </div>
    </section>

    <section class="blog-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-uppercase fw-bold text-primary small mb-2">Our Blog</h6>
                <h2 class="display-6 fw-bold color-navy">Latest Articles & Insights</h2>
            </div>

            <div class="row g-4">
                <?php 
                if(mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="blog-card shadow-sm" data-bs-toggle="modal" data-bs-target="#blogModal<?php echo $row['id']; ?>">
                        <div class="blog-img">
                            <img src="img/<?php echo $row['image']; ?>" alt="Blog Image">
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold color-navy mb-2"><?php echo $row['title']; ?></h5>
                            <p class="text-muted small"><?php echo substr($row['short_description'], 0, 80); ?>...</p>
                            <span class="text-primary fw-bold small">Read More <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="blogModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header border-0 pb-0">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 pt-0 text-muted">
                                <img src="img/<?php echo $row['image']; ?>" class="blog-modal-img mb-4 shadow-sm">
                                <h3 class="fw-bold color-navy mb-3"><?php echo $row['title']; ?></h3>
                                <p style="line-height: 1.8;">
                                    <?php echo nl2br($row['full_description']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    } 
                } else {
                    echo "<p class='text-center'>No blogs found.</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; // ফুটার ফাইল ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
    <script src="script.js"></script>

</body>
</html>