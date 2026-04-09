var myCarousel = document.querySelector('#heroCarousel')
		var carousel = new bootstrap.Carousel(myCarousel, {
		interval: 5000, // Changes slides every 5 seconds
		wrap: true
})

window.addEventListener('scroll', function () {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
	
	
	
	const counters = document.querySelectorAll('.counter');
    const speed = 200; // Counting speed (beshi hole slow hobe)

    const startCounter = () => {
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(updateCount, 15); // Refresh rate
                } else {
                    counter.innerText = target + " +";
                }
            };
            
            // Reset to 0 before starting for repeating effect
            counter.innerText = "0";
            updateCount();
        });
    };

    
	
	// Scroll detect korar jonno Intersection Observer
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startCounter();
                // Jotobar scroll korbe totobar hobe tar jonno unobserve kora holo na
            }
        });
    }, { threshold: 0.5 }); // 50% section screen e asle start hobe

    counters.forEach(counter => observer.observe(counter));
	const scrollBtn = document.getElementById("scrollTop");

    // Scroll korle button show/hide kora
    window.addEventListener('scroll', function () {
        if (window.scrollY > 300) {
            scrollBtn.classList.add('show');
        } else {
            scrollBtn.classList.remove('show');
        }
    });

    // Click korle top-e niye jaoa
    scrollBtn.addEventListener('click', function () {
        window.scrollTo({
            top: 0,
            behavior: 'smooth' // Smooth scroll effect
        });
    });
	
	
const themeToggle = document.getElementById('themeToggle');
const body = document.body;

// পেজ লোড হওয়ার সময় আগের সেভ করা থিম চেক করা
if (localStorage.getItem('theme') === 'dark') {
    body.classList.add('dark-theme');
    themeToggle.classList.replace('fa-moon', 'fa-sun'); 
}

themeToggle.addEventListener('click', () => {
    body.classList.toggle('dark-theme');
    
    if (body.classList.contains('dark-theme')) {
        themeToggle.classList.replace('fa-moon', 'fa-sun');
        localStorage.setItem('theme', 'dark'); 
    } else {
        themeToggle.classList.replace('fa-sun', 'fa-moon');
        localStorage.setItem('theme', 'light');
    }
});