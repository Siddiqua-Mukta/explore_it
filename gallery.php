<?php 
include "db.php"; // ডাটাবেস কানেকশন
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Explore IT</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/exploreit/style.css">
    
    <style>
        /* আপনার দেওয়া স্টাইলগুলো এখানে থাকবে */
        .about-banner {
            min-height: 400px;
            background: linear-gradient(90deg, rgba(142, 68, 173, 0.8) 0%, rgba(41, 128, 185, 0.8) 100%), url('img/library-bg.jpg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-bottom: 100px;
            overflow: hidden;
        }

        .wave-container {
            position: absolute;
            bottom: -1px;
            width: 100%;
            line-height: 0;
            z-index: 10;
        }

        .gallery-item {
            height: 280px;
            cursor: pointer;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(142, 68, 173, 0.2), rgba(41, 128, 185, 0.8));
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.4s ease-in-out;
        }

        .gallery-item:hover img { transform: scale(1.1); }
        .gallery-item:hover .gallery-overlay { opacity: 1; }
        
        .color-navy { color: #2d3954; }
        .spacing-1 { letter-spacing: 2px; }

        .partner-logo {
    transition: all 0.3s ease;
    cursor: pointer;
}
.partner-logo:hover {
    filter: grayscale(0%) !important;
    transform: scale(1.1);
    opacity: 1 !important;
}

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

    <section class="about-banner position-relative">
        <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
            <h1 class="display-4 fw-bold mt-5">Gallery</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white opacity-75" aria-current="page">Gallery</li>
                </ol>
            </nav>
        </div>
        <div class="wave-container">
            <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
                <path fill="#ffffff" fill-opacity="1" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
            </svg>
        </div>
    </section>

    <section class="gallery-section py-5 bg-white">
        <div class="container py-lg-5">
            <div class="text-center mb-5">
                <h6 class="text-uppercase fw-bold text-secondary small spacing-1 mb-2">Our Moments</h6>
                <h2 class="display-6 fw-bold color-navy">Our Photo Gallery</h2>
            </div>

            <div class="row g-4">
                <?php
                // যদি ডাটাবেস থেকে ছবি আনতে চান তবে নিচের লজিকটি কাজ করবে
                // নতুবা স্ট্যাটিক ছবির জন্য সরাসরি HTML রাখতে পারেন
                $sql = "SELECT * FROM gallery ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);

                if ($result && mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item rounded-4 overflow-hidden position-relative shadow-sm">
                        <img src="img/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>" class="img-fluid w-100">
                        <div class="gallery-overlay">
                            <div class="overlay-content text-center text-white">
                                <i class="fas fa-search-plus fs-3 mb-2"></i>
                                <p class="fw-bold mb-0"><?php echo $row['title']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    }
                } else {
                    // ডাটাবেসে ডাটা না থাকলে আপনার আগের স্ট্যাটিক ডেমো ছবিগুলো দেখাবে
                    for($i=1; $i<=6; $i++) {
                ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item rounded-4 overflow-hidden position-relative shadow-sm">
                            <img src="img/gallery<?php echo $i; ?>.jpg" alt="Moment" class="img-fluid w-100">
                            <div class="gallery-overlay">
                                <div class="overlay-content text-center text-white">
                                    <i class="fas fa-search-plus fs-3 mb-2"></i>
                                    <p class="fw-bold mb-0">Explore Moment</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php 
                    }
                } 
                ?>
            </div>
        </div>
    </section>

    <section class="cta-section position-relative py-5">
    <div class="cta-overlay"></div>
    
    <div class="container position-relative py-5" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <p class="text-uppercase small fw-bold spacing-2 mb-3">Start Learning With Us !!</p>
                <h2 class="display-4 fw-bold mb-5">Enhance Your Skills With Best Courses</h2>
                
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <a href="apply.php" class="btn btn-outline-apply px-5 py-3 rounded-pill fw-bold">Apply Now</a>
                    <a href="contact.php" class="btn btn-contact px-5 py-3 rounded-pill fw-bold">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- ================= logo here   ================= -->
<?php
// Partner logos array
$partners = [
    ["src" => "img/amazon-logo.png", "alt" => "Amazon"],
    ["src" => "img/freelancer-logo.png", "alt" => "Freelancer"],
    ["src" => "img/fiverr-logo.png", "alt" => "Fiverr"],
    ["src" => "img/upwork-logo.png", "alt" => "Upwork"],
    ["src" => "img/toptal-logo.png", "alt" => "Toptal"]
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



    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled', 'navbar-light', 'bg-white', 'shadow');
                navbar.classList.remove('navbar-dark');
            } else {
                navbar.classList.remove('scrolled', 'navbar-light', 'bg-white', 'shadow');
                navbar.classList.add('navbar-dark');
            }
        });
    </script>
    <script src="script.js"></script>

</body>
</html>