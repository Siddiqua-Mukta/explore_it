<?php 
// ১. সবার উপরে সেশন স্টার্ট করুন
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; 

// ২. ফর্ম সাবমিট হ্যান্ডেল করা
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, phone, subject, message) 
            VALUES ('$name', '$email', '$phone', '$subject', '$message')";

    if (mysqli_query($conn, $sql)) {
        // মেসেজটি সেশনে সেভ করুন
        $_SESSION['status_msg'] = "Thank you! Your message has been sent.";
        $_SESSION['status_type'] = "success";
    } else {
        $_SESSION['status_msg'] = "Error: Something went wrong!";
        $_SESSION['status_type'] = "danger";
    }

    // ৩. রিডাইরেক্ট (এটিই ডুপ্লিকেট এন্ট্রি এবং মেসেজ আটকে থাকা বন্ধ করবে)
    header("Location: contact.php");
    exit();
}

// ৪. রিডাইরেক্ট হয়ে আসার পর মেসেজটি ভ্যারিয়েবলে নেওয়া
$display_msg = "";
if (isset($_SESSION['status_msg'])) {
    $display_msg = "<div class='alert alert-" . $_SESSION['status_type'] . " mt-3'>" . $_SESSION['status_msg'] . "</div>";
    
    // ৫. গুরুত্বপূর্ণ: মেসেজটি সেশন থেকে মুছে ফেলা (যাতে রিফ্রেশ করলে আর না দেখায়)
    unset($_SESSION['status_msg']);
    unset($_SESSION['status_type']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/exploreit/style.css">
    
    <style>
        /* আপনার দেওয়া স্টাইলগুলো হুবহু রাখা হয়েছে */
        .about-banner {
            min-height: 400px;
            background-image: linear-gradient(90deg, rgba(142, 68, 173, 0.8) 0%, rgba(41, 128, 185, 0.8) 100%), 
                              url('library-bg.jpg'); 
            background-size: cover; background-position: center; background-attachment: fixed;
            display: flex; flex-direction: column; justify-content: center; padding-bottom: 100px; overflow: hidden;
        }
        .wave-container { position: absolute; bottom: -1px; width: 100%; line-height: 0; z-index: 10; }
        .color-navy { color: #2d3954; }
        .spacing-1 { letter-spacing: 2px; }
        .leading-relaxed { line-height: 1.8; font-size: 1rem; }
        .contact-icon { color: #f86191; font-size: 1.2rem; margin-top: 3px; }
        .custom-input { border: none; padding: 15px 20px; border-radius: 10px; font-size: 0.95rem; margin-bottom: 5px; }
        .btn-send { background-color: #f86191; color: white; border: none; transition: all 0.3s ease; }
        .btn-send:hover { background-color: #e04e7d; color: white; transform: translateY(-2px); shadow: 0 5px 15px rgba(248, 97, 145, 0.3); }
        .map-section { line-height: 0; border-top: 5px solid #f86191; }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="about-banner position-relative">
        <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">
            <h1 class="display-4 fw-bold mt-5">Contact</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white opacity-75">Contact</li>
                </ol>
            </nav>
        </div>
        <div class="wave-container">
            <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
                <path fill="#ffffff" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>
            </svg>
        </div>
    </section>

    <section class="contact-section py-5 bg-white">
        <div class="container py-lg-5">
            <div class="row g-5 align-items-center">
                
                <div class="col-lg-5">
                    <h6 class="text-uppercase fw-bold text-secondary small spacing-1 mb-2">Get In Touch</h6>
                    <h2 class="display-6 fw-bold color-navy mb-5">Feel free to contact us</h2>
                    
                    <div class="contact-item d-flex mb-4">
                        <div class="contact-icon me-3"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <h5 class="fw-bold color-navy mb-1">Office Address</h5>
                            <p class="text-muted small mb-0">Palisas. House No-4 Road no-6, G block, Boropool more. Halishahar, Chittagong</p>
                        </div>
                    </div>

                    <div class="contact-item d-flex mb-4">
                        <div class="contact-icon me-3"><i class="fas fa-phone-alt"></i></div>
                        <div>
                            <h5 class="fw-bold color-navy mb-1">Call for help</h5>
                            <p class="text-muted small mb-0">+880-1857333733</p>
                        </div>
                    </div>

                    <div class="contact-item d-flex">
                        <div class="contact-icon me-3"><i class="far fa-envelope"></i></div>
                        <div>
                            <h5 class="fw-bold color-navy mb-1">Email</h5>
                            <p class="text-muted small mb-0">contact@exploreit.com.co</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="contact-form-card p-4 p-md-5 rounded-4 shadow-sm border-0 bg-light">
                        <h3 class="fw-bold color-navy mb-4">Write to us</h3>
                        
                        <?php echo $display_msg; ?>

        <form action="contact.php" method="POST">
            </form>

                        <form action="contact.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control custom-input" placeholder="Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control custom-input" placeholder="Email" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="phone" class="form-control custom-input" placeholder="Phone">
                                </div>
                                <div class="col-12">
                                    <input type="text" name="subject" class="form-control custom-input" placeholder="Subject" required>
                                </div>
                                <div class="col-12">
                                    <textarea name="message" class="form-control custom-input" rows="4" placeholder="Message" required></textarea>
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-send px-5 py-3 rounded-pill fw-bold">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="map-section py-4">
        <div class="container-fluid p-0">
            <div class="map-container shadow-sm rounded-3 overflow-hidden" style="border: 2px solid #eee;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3690.462846152431!2d91.782071!3d22.336154!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjLCsDIwJzEwLjIiTiA5McKwNDYnNTUuNSJF!5e0!3m2!1sen!2sbd!4v1614589254845!5m2!1sen!2sbd" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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