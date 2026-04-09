<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lifetime Support | Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .support-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }
        .support-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .icon-circle {
            width: 70px;
            height: 70px;
            background: #fff0f3;
            color: #ff758c;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 20px;
        }
        .accordion-item { border: none; margin-bottom: 10px; border-radius: 10px !important; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .contact-box {
            background: #1e293b;
            color: white;
            border-radius: 25px;
            padding: 40px;
        }
        .btn-support {
            background: #ff758c;
            color: white;
            border-radius: 30px;
            padding: 12px 30px;
            border: none;
            font-weight: 600;
        }
        .btn-support:hover { background: #ff5e78; color: white; }
    </style>
</head>
<body class="bg-light">

<?php include "header.php"; ?>

<section class="about-banner position-relative">
    <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold mt-5">Lifetime Support Center</h1>
    </div>
    <div class="wave-container">
        <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
            <path fill="#ffffff" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
        </svg>
    </div>
</section>

<section class="py-5" style="margin-top: -50px;">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card support-card p-4 text-center shadow-sm">
                    <div class="icon-circle mx-auto"><i class="fas fa-headset"></i></div>
                    <h4>Online Mentoring</h4>
                    <p class="text-muted">Get 1-on-1 support from our expert mentors via Zoom or Google Meet.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card support-card p-4 text-center shadow-sm">
                    <div class="icon-circle mx-auto" style="background: #eef2ff; color: #4f46e5;"><i class="fas fa-comments"></i></div>
                    <h4>Private Group</h4>
                    <p class="text-muted">Access our exclusive Facebook/WhatsApp groups for instant solutions.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card support-card p-4 text-center shadow-sm">
                    <div class="icon-circle mx-auto" style="background: #ecfdf5; color: #10b981;"><i class="fas fa-tools"></i></div>
                    <h4>Problem Solving</h4>
                    <p class="text-muted">Face-to-face practice lab support for complex project issues.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <h2 class="fw-bold mb-4 color-navy">Frequently Asked Questions</h2>
                <div class="accordion" id="supportFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How long can I get support after the course?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#supportFAQ">
                            <div class="accordion-body text-muted">
                                As an Explore IT student, you get **Lifetime Support**. No matter when you completed your course, you can always reach out to us.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Is there any extra fee for lifetime support?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#supportFAQ">
                            <div class="accordion-body text-muted">
                                No, this is a free value-added service for our registered students to ensure their career success.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                What courses does Explore IT offer?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#supportFAQ">
                            <div class="accordion-body text-muted">
                                We offer a wide range of professional courses including **Web Design & Development, Graphic Design, Computer Office Application, and Freelancing Guidelines.**
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Can I access class recordings if I miss a live session?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#supportFAQ">
                            <div class="accordion-body text-muted">
                                Yes! Every live class is recorded and uploaded to our **Learning Library**. You can watch them anytime from your dashboard.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Will I get a certificate after completing the course?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#supportFAQ">
                            <div class="accordion-body text-muted">
                                Absolutely! Upon successful completion of the course and projects, Explore IT provides an **Official Certificate** for your professional career.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                Do you provide job placement support?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#supportFAQ">
                            <div class="accordion-body text-muted">
                                Yes, we have a dedicated **Career Placement Cell** to help top-performing students with internship and job opportunities.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                Can I practice in the lab at the Institute?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#supportFAQ">
                            <div class="accordion-body text-muted">
                                Yes, our students can use the modern **Practice Lab** facility for their projects under the guidance of our mentors.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="contact-box shadow-lg h-100">
                    <h3 class="fw-bold mb-3">Still Need Help?</h3>
                    <p class="opacity-75 mb-4">Send us a message and our support team will get back to you within 24 hours.</p>
                    <form action="support_process.php" method="POST">
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control bg-dark border-secondary text-white py-2" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control bg-dark border-secondary text-white py-2" placeholder="Student ID/Email" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="message" class="form-control bg-dark border-secondary text-white" rows="4" placeholder="Describe your problem..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-support w-100 shadow mt-2">Submit Request <i class="fas fa-paper-plane ms-2"></i></button>
                    </form>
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