<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bright Future Academy | Official Portal</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --emerald: #059669;
            --emerald-dark: #064e3b;
            --white: #ffffff;
            --gray-bg: #f3f4f6;
        }

        body { font-family: 'Segoe UI', sans-serif; background: var(--gray-bg); margin: 0; overflow-x: hidden; }

        /* --- NAVIGATION --- */
        .sidebar {
            height: 100%; width: 0; position: fixed; z-index: 3000;
            top: 0; left: 0; background-color: var(--emerald-dark);
            overflow-x: hidden; transition: 0.5s; padding-top: 80px;
        }
        .sidebar a {
            padding: 15px 35px; text-decoration: none; font-size: 1.1rem;
            color: #d1fae5; display: block; font-weight: 600; transition: 0.3s;
        }
        .sidebar a:hover { color: white; background: var(--emerald); padding-left: 45px; }
        .closebtn { position: absolute; top: 20px; right: 25px; font-size: 36px; color: white; cursor: pointer; }

        .top-nav {
            background: var(--white); padding: 15px 5%;
            display: flex; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky; top: 0; z-index: 2000; gap: 20px;
        }
        .menu-icon {
            color: white; background: var(--emerald); width: 45px; height: 45px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 8px; cursor: pointer;
        }

        /* --- FULL DESKTOP HERO SECTION --- */
        .hero-box {
            background: white; border-radius: 20px; overflow: hidden;
            display: flex; flex-wrap: wrap; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 20px; min-height: 500px; /* Increased height for desktop */
        }
        .hero-text-side {
            flex: 1 1 500px; padding: 60px; color: white;
            background: linear-gradient(rgba(6, 78, 59, 0.95), rgba(5, 150, 105, 0.9));
            display: flex; flex-direction: column; justify-content: center;
        }
        .hero-img-side {
            flex: 1 1 500px; 
            min-height: 500px; /* Matching text side height */
            background-image: url('img.jpg'); 
            background-size: cover; /* This ensures the image fills the area */
            background-position: center; /* This keeps the kids' faces centered */
            background-repeat: no-repeat;
        }

        /* --- UI COMPONENTS --- */
        .page-section { display: none; padding: 40px 0; animation: fadeIn 0.6s ease; }
        .active-page { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .custom-card { 
            background: white; padding: 30px; border-radius: 15px; 
            border-left: 5px solid var(--emerald); box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            height: 100%; transition: 0.3s;
        }

        .footer-bottom { background: var(--emerald-dark); color: white; padding: 25px; text-align: center; margin-top: 50px; }

        @media (max-width: 992px) {
            .hero-img-side { min-height: 350px; flex: 1 1 100%; }
            .hero-text-side { flex: 1 1 100%; padding: 40px 20px; text-align: center; }
            .hero-box { min-height: auto; }
        }
    </style>
</head>
<body>

    <div id="schoolSidebar" class="sidebar">
        <span class="closebtn" onclick="closeNav()">&times;</span>
        <a href="#" onclick="showPage('home')"><i class="fas fa-home me-2"></i> HOME</a>
        <a href="#" onclick="showPage('about')"><i class="fas fa-info-circle me-2"></i> ABOUT</a>
        <a href="faculty.php"><i class="fas fa-user-graduate me-2"></i> FACULTY</a>
        <a href="#" onclick="showPage('courses')"><i class="fas fa-book me-2"></i> COURSES</a>
        <a href="#" onclick="showPage('campus')"><i class="fas fa-images me-2"></i> CAMPUS</a>
        <a href="#" onclick="scrollToContact()"><i class="fas fa-envelope me-2"></i> CONTACT US</a>
    </div>

    <div class="top-nav">
        <div class="menu-icon" onclick="openNav()"><i class="fas fa-bars"></i></div>
        <div style="color: var(--emerald); font-weight: 900; font-size: 1.5rem;">BRIGHT FUTURE ACADEMY</div>
    </div>

    <div class="container">
        <section id="home" class="page-section active-page">
            <div class="hero-box">
                <div class="hero-text-side">
                    <h5 class="text-uppercase" style="letter-spacing: 2px;">Excellence in Education</h5>
                    <h1 class="display-4 fw-bold">Nurturing Tomorrow's Leaders</h1>
                    <p class="fs-5">From Montessori to Matric — Providing high-quality education with a focus on modern technology and character building.</p>
                    <button class="btn btn-light mt-3 py-3 px-5 rounded-pill fw-bold" style="color: var(--emerald-dark); width: fit-content;" onclick="showPage('about')">Discover More</button>
                </div>
                <div class="hero-img-side"></div>
            </div>
        </section>

        <section id="about" class="page-section">
            <div class="custom-card">
                <h2 class="fw-bold text-success mb-4">Our Mission</h2>
                <p class="lead">We educate students starting from Montessori levels, integrating modern technology with ethical values. Our Matriculation program follows the Karachi Board Science and Computer Science tracks.</p>
            </div>
        </section>

        <section id="courses" class="page-section">
            <div class="custom-card">
                <h3 class="fw-bold mb-4">Academic Syllabus</h3>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr><th>Level</th><th>Subjects</th><th>Main Books</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Junior</td><td>Mathematics, English, Science</td><td>Oxford Press</td></tr>
                            <tr><td>Secondary</td><td>Physics, Chemistry, Computer Science</td><td>Sindh Textbook Board</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section id="campus" class="page-section">
            <div class="row g-4">
                <div class="col-md-4"><div class="custom-card text-center"><i class="fas fa-laptop-code fa-3x text-success mb-3"></i><h5>IT Lab</h5></div></div>
                <div class="col-md-4"><div class="custom-card text-center"><i class="fas fa-flask fa-3x text-success mb-3"></i><h5>Science Lab</h5></div></div>
                <div class="col-md-4"><div class="custom-card text-center"><i class="fas fa-running fa-3x text-success mb-3"></i><h5>Playground</h5></div></div>
            </div>
        </section>

        <div id="contact-page" class="bg-white rounded-4 p-5 shadow-sm mt-5" style="border-top: 6px solid var(--emerald);">
            <div class="row">
                <div class="col-md-5">
                    <h2 class="fw-bold text-success mb-4">Get In Touch</h2>
                    <p><i class="fas fa-map-marker-alt text-success me-2"></i> Sector 11-B, North Karachi</p>
                    <p><i class="fas fa-phone-alt text-success me-2"></i> +92 21 3456789</p>
                </div>
                <div class="col-md-7">
                    <form onsubmit="event.preventDefault(); alert('Inquiry Sent Successfully!');">
                        <div class="row g-3">
                            <div class="col-md-6"><input type="text" class="form-control p-3" placeholder="Name" required></div>
                            <div class="col-md-6"><input type="email" class="form-control p-3" placeholder="Email" required></div>
                            <div class="col-12"><textarea class="form-control p-3" rows="4" placeholder="Your Message"></textarea></div>
                            <div class="col-12"><button class="btn btn-success w-100 py-3 fw-bold">SUBMIT</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-bottom">
        <p class="m-0">&copy; 2026 Bright Future Academy | Developed by Nimra Khan, Computer Engineering Graduate</p>
    </footer>

    <script>
        function openNav() { document.getElementById("schoolSidebar").style.width = "280px"; }
        function closeNav() { document.getElementById("schoolSidebar").style.width = "0"; }

        function showPage(pageId) {
            const sections = document.querySelectorAll('.page-section');
            sections.forEach(s => s.classList.remove('active-page'));
            document.getElementById(pageId).classList.add('active-page');
            closeNav();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function scrollToContact() {
            document.getElementById('contact-page').scrollIntoView({ behavior: 'smooth' });
            closeNav();
        }
    </script>
</body>
</html>