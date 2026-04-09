<?php 
// ডাটাবেস কানেকশন ইনক্লুড করা (যদি ভবিষ্যতে ডাটাবেস থেকে জব পোস্ট আনতে চান)
include 'db.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Placement Support | Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/exploreit/style.css">
    
    <style>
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
        /* Unique Custom Styling for Placement Page */
        
        .career-hero {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            padding: 120px 0;
            color: white;
            border-radius: 0 0 80px 80px;
            position: relative;
            overflow: hidden;
        }
        .career-hero::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: 0;
            width: 100%;
            height: 100px;
            background: white;
            border-radius: 50%;
        }

        .section-title h2 { color: #1e293b; }
        
        /* Step Cards (Neumorphic Style) */
        .step-card {
            border: none;
            border-radius: 25px;
            background: #ffffff;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .step-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .step-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 100px;
            height: 100px;
            background: rgba(59, 130, 246, 0.1);
            border-radius: 50%;
            z-index: -1;
            transition: all 0.6s ease;
        }
        .step-card:hover::before {
            width: 100%;
            height: 100%;
            top: 0;
            right: 0;
            border-radius: 25px;
            background: rgba(59, 130, 246, 0.05);
        }
        .step-icon {
            font-size: 40px;
            color: #3b82f6;
            margin-bottom: 20px;
            display: inline-block;
        }
        
        /* Success Story Cards */
        .story-card {
            border: none;
            border-radius: 20px;
            background: white;
            transition: all 0.3s ease;
            position: relative;
        }
        .story-card:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .student-img {
            width: 80px; height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f1f5f9;
            margin-top: -40px;
            position: relative;
            z-index: 2;
        }
        .quote-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 30px;
            color: #f1f5f9;
        }
        
        /* Partner Logos */
        .partner-logo {
            max-width: 140px;
            
            opacity: 0.6;
            transition: all 0.3s ease;
        }
        .partner-logo:hover {
           
            opacity: 2;
        }
        
        /* Floating CTA Box */
        .floating-cta {
            background: #fff;
            border-radius: 25px;
            padding: 50px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            margin-top: -100px;
            position: relative;
            z-index: 5;
        }
        .btn-career {
            background: #ff758c;
            color: white;
            border-radius: 30px;
            padding: 12px 30px;
            border: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-career:hover { background: #ff5e78; transform: scale(1.05); color: white; }
    </style>
</head>
<body class="bg-light">

    <?php include 'header.php'; ?>

<section class="about-banner position-relative">
    <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold mt-5">Your Career, Our Priority</h1>
    </div>
    <div class="wave-container">
        <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
            <path fill="#ffffff" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
        </svg>
    </div>
</section>

    <section class="py-5" style="margin-top: -30px;">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h6 class="text-uppercase fw-bold text-primary small spacing-1 mb-2">How it Works</h6>
                <h2 class="display-6 fw-bold">Our 4-Step Placement Process</h2>
            </div>
            
            <div class="row g-4 justify-content-center">
                <div class="col-lg-3 col-md-6">
                    <div class="card step-card p-4 text-center h-100 shadow-sm">
                        <div class="step-icon"><i class="fas fa-file-signature"></i></div>
                        <h5 class="fw-bold mb-3">Resume Building</h5>
                        <p class="text-muted small mb-0">Craft a professional, industry-standard resume that gets noticed by recruiters.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card step-card p-4 text-center h-100 shadow-sm">
                        <div class="step-icon"><i class="fas fa-user-tie"></i></div>
                        <h5 class="fw-bold mb-3">Interview Prep</h5>
                        <p class="text-muted small mb-0">Mock interviews and personalized feedback to boost your confidence.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card step-card p-4 text-center h-100 shadow-sm">
                        <div class="step-icon"><i class="fas fa-briefcase"></i></div>
                        <h5 class="fw-bold mb-3">Portfolio Review</h5>
                        <p class="text-muted small mb-0">Showcase your projects in a compelling way that demonstrates your skills.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card step-card p-4 text-center h-100 shadow-sm">
                        <div class="step-icon"><i class="fas fa-handshake"></i></div>
                        <h5 class="fw-bold mb-3">Job Matching</h5>
                        <p class="text-muted small mb-0">Get connected with our network of hiring partners for relevant job openings.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="section-title text-center mb-5">
                <h6 class="text-uppercase fw-bold text-primary small spacing-1 mb-2">Success Stories</h6>
                <h2 class="display-6 fw-bold">From Student to Professional</h2>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card story-card p-4 shadow-sm h-100">
                        <i class="fas fa-quote-right quote-icon"></i>
                        <img src="img/student1.jpg" alt="Student 1" class="student-img mx-auto mb-3">
                        <div class="card-body text-center p-0">
                            <p class="text-muted small leading-relaxed mb-4">"Explore IT's career support was a game-changer! From resume tips to mock interviews, they guided me at every step. I'm now happily employed!"</p>
                            <h6 class="fw-bold color-navy mb-1">Esmotara Sukhy</h6>
                            <small class="text-primary fw-semibold">Front End Developer</small>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

    <section class="py-5 bg-lightpartner">
        <div class="container text-center py-lg-4">
            <h5 class="fw-bold text-muted mb-5">Our Students Work At</h5>
            <div class="row g-4 justify-content-center align-items-center opacity-75">
                <div class="col-4 col-md-2"><img src="img/fiverr-logo.png" alt="Partner 1" class="img-fluid partner-logo"></div>
                <div class="col-4 col-md-2"><img src="img/upwork-logo.png" alt="Partner 2" class="img-fluid partner-logo"></div>
                <div class="col-4 col-md-2"><img src="img/freelancer-logo.png" alt="Partner 3" class="img-fluid partner-logo"></div>
                <div class="col-4 col-md-2"><img src="img/pph-logo.png" alt="Partner 4" class="img-fluid partner-logo"></div>
                <div class="col-4 col-md-2"><img src="img/toptal-logo.png" alt="Partner 5" class="img-fluid partner-logo"></div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="floating-cta text-center shadow-lg">
                        <h2 class="display-6 fw-bold color-navy mb-3">Ready to Launch Your Career?</h2>
                        <p class="text-muted leading-relaxed mb-4 mx-auto" style="max-width: 600px;">Submit your resume today and our career advisors will review it. Start your journey towards a rewarding professional future with Explore IT.</p>
                        <a href="mailto:placement@exploreit.com" class="btn btn-career shadow px-5 py-3">Submit Your Resume <i class="fas fa-paper-plane ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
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

</body>
</html>