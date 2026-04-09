<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Playlist - Explore IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/exploreit/style.css">
    <style>
        /* আপনার দেওয়া স্টাইলগুলো হুবহু রাখা হয়েছে */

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
        
        /* Playlist Styles */
        .main-video-container {
            background: #000;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .video-wrapper {
            position: relative; padding-bottom: 56.25%; height: 0;
        }
        .video-wrapper iframe {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        }
        
        .playlist-sidebar {
            height: 500px;
            overflow-y: auto;
            background: #fff;
            border-radius: 15px;
            border: 1px solid #eee;
        }
        .playlist-item {
            cursor: pointer;
            padding: 15px;
            border-bottom: 1px solid #f8f9fa;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: inherit;
        }
        .playlist-item:hover { background: #f0f4f8; }
        .playlist-item.active {
            background: #eef2ff;
            border-left: 4px solid #ff758c;
        }
        .playlist-item i { margin-right: 10px; color: #ff758c; }
        
        /* Custom Scrollbar */
        .playlist-sidebar::-webkit-scrollbar { width: 5px; }
        .playlist-sidebar::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
    </style>
</head>
<body class="bg-light">

<?php include "header.php"; ?>

<section class="about-banner position-relative">

        <div class="container py-5 text-center text-white position-relative" style="z-index: 2;">

            <h1 class="display-4 fw-bold mt-5">Class Videos</h1>
        </div>

        <div class="wave-container">

            <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">

                <path fill="#ffffff" d="M0,224L80,213.3C160,203,320,181,480,181.3C640,181,800,203,960,213.3C1120,224,1280,224,1360,224L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,620,80,320L0,320Z"></path>

            </svg>

        </div>

    </section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            
            <?php
            // ডাটাবেস থেকে সব ভিডিও আনা
            $sql = "SELECT * FROM class_videos ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);
            $videos = [];
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $videos[] = $row;
                }
            }

            if (!empty($videos)): 
                $firstVideo = $videos[0]; // প্রথম ভিডিওটি ডিফল্ট প্লে হবে
            ?>

            <div class="col-lg-8">
                <div class="main-video-container">
                    <div class="video-wrapper">
                        <iframe id="mainPlayer" src="<?php echo $firstVideo['video_url']; ?>" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="mt-4 bg-white p-4 rounded-4 shadow-sm">
                    <h3 id="videoTitle" class="fw-bold color-navy"><?php echo $firstVideo['title']; ?></h3>
                    <span id="videoCategory" class="badge bg-pink mb-3"><?php echo $firstVideo['category']; ?></span>
                    <p id="videoDesc" class="text-muted"><?php echo $firstVideo['description']; ?></p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-list-ul me-2"></i> Class List</h5>
                    </div>
                    <div class="playlist-sidebar">
                        <?php foreach($videos as $index => $v): ?>
                            <div class="playlist-item <?php echo ($index == 0) ? 'active' : ''; ?>" 
                                 onclick="changeVideo('<?php echo $v['video_url']; ?>', '<?php echo addslashes($v['title']); ?>', '<?php echo $v['category']; ?>', '<?php echo addslashes($v['description']); ?>', this)">
                                <i class="fas fa-play-circle"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold small"><?php echo $v['title']; ?></h6>
                                    <small class="text-muted" style="font-size: 11px;"><?php echo $v['category']; ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-video-slash display-1 text-muted mb-3"></i>
                    <p class="text-muted">No videos found in the playlist.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
<a href="javascript:void(0)" id="scrollTop" class="scroll-top-btn">
    <i class="fas fa-arrow-up"></i>
</a>
<?php include 'footer.php'; ?>

<script>
// ভিডিও পরিবর্তন করার ফাংশন
function changeVideo(url, title, category, desc, element) {
    // ১. আইফ্রেমের সোর্স পরিবর্তন
    document.getElementById('mainPlayer').src = url;
    
    // ২. টাইটেল এবং ডিসক্রিপশন আপডেট
    document.getElementById('videoTitle').innerText = title;
    document.getElementById('videoCategory').innerText = category;
    document.getElementById('videoDesc').innerText = desc;
    
    // ৩. অ্যাক্টিভ ক্লাস পরিবর্তন
    let items = document.querySelectorAll('.playlist-item');
    items.forEach(item => item.classList.remove('active'));
    element.classList.add('active');
    
    // ৪. স্ক্রল করে উপরে নেওয়া (মোবাইলের জন্য ভালো)
    window.scrollTo({ top: 400, behavior: 'smooth' });
}
</script>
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