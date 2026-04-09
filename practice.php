<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practice Lab Support | Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .color-navy { color: #1e293b; }
        .spacing-1 { letter-spacing: 2px; }
        .leading-relaxed { line-height: 1.75; font-size: 15.5px; }
        
        .lab-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            overflow: hidden;
            background: #fff;
        }
        .lab-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .feature-icon-box {
            width: 60px;
            height: 60px;
            background: #e0e7ff;
            color: #4f46e5;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .lab-status {
            background: #ecfdf5;
            color: #059669;
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 600;
            font-size: 14px;
        }
        .lab-sidebar-box {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .btn-lab {
            background: #4f46e5;
            color: white;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-lab:hover {
            background: #4338ca;
            color: white;
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.4);
        }
    </style>
</head>
<body class="bg-light">

<?php include "header.php"; ?>
<section class="about-banner position-relative">
    <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
        
        <h1 class="display-4 fw-bold mt-5">Advanced Practice Lab</h1>
        <p class="lead opacity-75">Don't just learn, build projects in our high-tech practice environment.</p>
    </div>
    <div class="wave-container">
        <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
            <path fill="#ffffff" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
        </svg>
    </div>
</section>



<section class="py-5" style="margin-top: -60px;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="lab-card p-4 shadow-sm h-100">
                            <div class="feature-icon-box"><i class="fas fa-desktop"></i></div>
                            <h5 class="fw-bold">High-End PCs</h5>
                            <p class="text-muted small">Access powerful workstations pre-loaded with all the software you need for coding and design.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="lab-card p-4 shadow-sm h-100">
                            <div class="feature-icon-box" style="background: #fff7ed; color: #ea580c;"><i class="fas fa-wifi"></i></div>
                            <h5 class="fw-bold">High-Speed Internet</h5>
                            <p class="text-muted small">Experience seamless browsing and resource downloading with our dedicated fiber-optic connection.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="lab-card p-4 shadow-sm h-100">
                            <div class="feature-icon-box" style="background: #f0fdf4; color: #16a34a;"><i class="fas fa-user-shield"></i></div>
                            <h5 class="fw-bold">Mentor Supervision</h5>
                            <p class="text-muted small">Stuck on a bug? Our lab assistants are always available to help you solve technical issues.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="lab-card p-4 shadow-sm h-100">
                            <div class="feature-icon-box" style="background: #faf5ff; color: #9333ea;"><i class="fas fa-clock"></i></div>
                            <h5 class="fw-bold">Flexible Hours</h5>
                            <p class="text-muted small">Choose your preferred slot between 10 AM to 8 PM to come and practice at your own pace.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 p-4 bg-white rounded-4 shadow-sm">
                    <h4 class="fw-bold mb-4">Lab Guidelines</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-check-circle text-success mt-1 me-3"></i>
                            <span>Must bring your **Student ID Card** for entry.</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-check-circle text-success mt-1 me-3"></i>
                            <span>Maintain silence and follow the lab decorum.</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-check-circle text-success mt-1 me-3"></i>
                            <span>Prior booking is recommended for busy hours.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="lab-sidebar-box shadow-sm mb-4">
                    <h5 class="fw-bold mb-3">Book Your Slot</h5>
                    <p class="text-muted small mb-4">Are you planning to visit the lab tomorrow? Let us know to reserve your seat.</p>
                    <form>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Select Date</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Preferred Time</label>
                            <select class="form-select">
                                <option>Morning (10:00 AM - 1:00 PM)</option>
                                <option>Afternoon (2:00 PM - 5:00 PM)</option>
                                <option>Evening (5:00 PM - 8:00 PM)</option>
                            </select>
                        </div>
                        <button class="btn btn-lab w-100">Reserve My Seat</button>
                    </form>
                </div>

                <div class="lab-sidebar-box bg-dark text-white shadow-sm">
                    <h5 class="fw-bold mb-3">Need Technical Help?</h5>
                    <p class="opacity-75 small">If you are facing issues with Lab software or hardware, contact our lab in-charge.</p>
                    <hr class="opacity-25">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-phone-alt me-3 text-primary"></i>
                        <div>
                            <p class="mb-0 small opacity-75">Lab In-charge</p>
                            <h6 class="mb-0">+880 **********</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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
</body>
</html>