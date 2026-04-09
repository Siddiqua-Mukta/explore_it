<?php 
// ডাটাবেস কানেকশন ইনক্লুড করা (যদি ভবিষ্যতে ডাটাবেস থেকে টেক্সট আনতে চান)
include 'db.php'; 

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
    <title>About Us | Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/exploreit/style.css">
    
    <style>
        /* আপনার দেওয়া স্টাইলগুলো হুবহু রাখা হয়েছে */
        .about-banner {
            min-height: 400px;
            background-image: linear-gradient(90deg, rgba(142, 68, 173, 0.8) 0%, rgba(41, 128, 185, 0.8) 100%), 
                              url('img/library-bg.jpg'); 
            background-size: cover; background-position: center; background-attachment: fixed;
            display: flex; flex-direction: column; justify-content: center; padding-bottom: 100px; overflow: hidden;
        }
        .wave-container { position: absolute; bottom: -1px; width: 100%; line-height: 0; z-index: 10; }
        .color-navy { color: #1e293b; }
        .spacing-1 { letter-spacing: 2px; }
        .leading-relaxed { line-height: 1.75; font-size: 15.5px; }
        .icon-box { width: 58px; height: 58px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 22px; flex-shrink: 0; }
        .mission-icon { background: linear-gradient(135deg, #0d6efd, #5b9bff); }
        .vision-icon { background: linear-gradient(135deg, #ff758c, #ff9a9e); }
        .info-card { border: none; transition: all 0.4s ease; position: relative; overflow: hidden; }
        .info-card:hover { transform: translateY(-8px); box-shadow: 0 18px 45px rgba(0, 0, 0, 0.15); }
        .info-card::before { content: ""; position: absolute; top: 0; left: 0; height: 4px; width: 100%; background: linear-gradient(90deg, #0d6efd, #ff758c); }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="about-banner position-relative">
        <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
            <h1 class="display-4 fw-bold mt-5">About Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white opacity-75">About</li>
                </ol>
            </nav>
        </div>
        <div class="wave-container">
            <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
                <path fill="#ffffff" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
            </svg>
        </div>
    </section>

    <section class="about-details py-5">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h6 class="text-uppercase fw-bold text-secondary small spacing-1 mb-2">About</h6>
                    <h2 class="display-5 fw-bold color-navy mb-4">About Us</h2>
                    <div class="about-text text-muted">
                        <p class="mb-4 leading-relaxed">
                            Welcome to <strong>Explore IT</strong>, your premier destination for technology and professional education. We specialize in delivering high-quality IT training and career development programs to help you thrive in the digital world.
                        </p>
                        <p class="mb-4 leading-relaxed">
                            Founded in 2022, Explore IT has rapidly earned a reputation for excellence. Our mission is simple: to empower individuals with technical proficiency to navigate a globalized world with confidence.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-img-box shadow-lg rounded-4 overflow-hidden">
                        <img src="img/gallery3.jpg" alt="Classroom Study" class="img-fluid w-100">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mission-vision py-5 bg-light">
    <div class="container py-lg-4">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="info-card p-4 p-md-5 bg-white shadow-sm rounded-4 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box mission-icon me-3"><i class="fas fa-graduation-cap"></i></div>
                        <h3 class="fw-bold color-navy mb-0">Our Mission</h3>
                    </div>
                    <div class="text-muted leading-relaxed mb-4">
                        <p>To create an Local/Global community & deliver IT Training services, quality career Training & consultancy to them that will foster human resources & IT development for building an unemployment-free enriched Digital Bangladesh.</p>
                        <p>"The mission of Explore IT is to enhance the quality of life by creating self employment scope for unemployed youth leading to promote millions of small entrepreneurs. To make a trained work force for the Bangladesh that can work on Information Technology. To build a professional team which can work in any organization or be capable of being self-employed? Poverty frees Bangladesh, living a very luxurious life happily with handsome revenue."</p>
                    </div>
                    <p class="fw-semibold mb-2 text-dark"><i class="fas fa-bullseye text-pink me-2"></i>Key Goals:</p>
                    
                    <ul class="text-muted leading-relaxed ps-3 list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Including 1 million Students by the end of 2030.</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Be the Biggest tax Payer IT Company in the country.</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Establish itself as a welfare company for unprivileged segment the population.</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="info-card p-4 p-md-5 bg-white shadow-sm rounded-4 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box vision-icon me-3"><i class="fas fa-eye"></i></div>
                        <h3 class="fw-bold color-navy mb-0">Our Vision</h3>
                    </div>
                    <div class="text-muted leading-relaxed">
                        <p>Explore Information Technology has a unique and optimistic vision as a Specialized IT Training and services Provider Institute:</p>
                        <ul class="ps-3">
                            <li class="mb-2">We will strive to be one of the most desirable companies in our industry. We will continually add value to our Human relationships, with an emphasis on providing IT Training services on a global scale.</li>
                            <li class="mb-2">We will actively pursue internal growth of our business by providing all possible support to business generators and Human’s alike.</li>
                            <li class="mb-2">We will grow our Timber Service both in terms of assets and revenue generation.</li>
                        </ul>
                    </div>
                    <div class="mt-4 p-3 rounded-3" style="background: #f8f9fa; border-left: 4px solid #ff758c;">
                        <h6 class="fw-bold color-navy mb-1">Description</h6>
                        <p class="text-muted small mb-0">An IT spreading organization that willing to help the people of Bangladesh to be IT skilled and take the advantages of Information Technology to develop their financial condition.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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

<!-- ================= TEACHERS ================= -->

<section class="teachers-section py-5 bg-white">
    <div class="container py-lg-5">
        <div class="row align-items-center">
            
            <div class="col-lg-5 mb-5 mb-lg-0">
                <h6 class="text-uppercase fw-bold text-secondary small spacing-1 mb-2">Experienced Professionals</h6>
                <h2 class="display-6 fw-bold color-navy mb-4">Meet Our Teachers</h2>
                
                <div class="teacher-description text-muted">
                    <p class="mb-4">
                        Curabitur id gravida risus. Fusce eget ex fermentum, ultricies nisi ac sed, lacinia est. 
                        Quisque ut lectus consequat, venenatis eros et, commodo risus. Nullam sit amet laoreet elit. 
                        Suspendisse non magna a velit efficitur.
                    </p>
                    <p>
                        Lorem ipsum dolor sit, amet consectetur adipisicing elit. Voluptas ab qui impedit, 
                        libero illo quia sequi quibusdam iure. Error minus quod reprehenderit quae dolor velit 
                        soluta animi voluptate dicta enim? Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                        Odio, provident!
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="row g-3">
                    <?php if(!empty($teachers)): ?>
                        <?php foreach($teachers as $teacher): ?>
                        <div class="col-6">
                            <div class="teacher-card position-relative overflow-hidden rounded-4">
                                <img src="img/<?php echo $teacher['image']; ?>" class="img-fluid w-100" alt="<?php echo $teacher['name']; ?>">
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

<a href="javascript:void(0)" id="scrollTop" class="scroll-top-btn">
    <i class="fas fa-arrow-up"></i>
</a>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // আপনার দেওয়া কাউন্টার এবং স্ক্রল স্ক্রিপ্ট
        const counters = document.querySelectorAll('.counter');
        const speed = 200;

        const startCounter = () => {
            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;
                    const inc = target / speed;
                    if (count < target) {
                        counter.innerText = Math.ceil(count + inc);
                        setTimeout(updateCount, 15);
                    } else {
                        counter.innerText = target + " +";
                    }
                };
                counter.innerText = "0";
                updateCount();
            });
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) startCounter();
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => observer.observe(counter));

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