<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Gallery | Bright Future Academy</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --emerald: #059669;
            --emerald-dark: #064e3b;
            --white: #ffffff;
            --gray-bg: #f8fafc;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: var(--gray-bg); margin: 0; }

        /* --- SIDEBAR --- */
        .sidebar {
            height: 100%; width: 0; position: fixed; z-index: 3000;
            top: 0; left: 0; background-color: var(--emerald-dark);
            overflow-x: hidden; transition: 0.5s; padding-top: 80px;
        }
        .sidebar a {
            padding: 15px 35px; text-decoration: none; font-size: 1.1rem;
            color: #d1fae5; display: block; font-weight: 600; transition: 0.3s;
            border-bottom: 1px solid rgba(255,255,255,0.05); cursor: pointer;
        }
        .sidebar a:hover { color: white; background: var(--emerald); padding-left: 50px; }
        .closebtn { position: absolute; top: 20px; right: 25px; font-size: 36px; color: white; cursor: pointer; }

        /* --- WHITE NAVBAR --- */
        .top-nav {
            background: var(--white);
            padding: 15px 5%;
            display: flex; justify-content: flex-start; align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky; top: 0; z-index: 2000; gap: 20px;
        }
        .menu-icon {
            color: white; background: var(--emerald); width: 45px; height: 45px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 8px; cursor: pointer;
        }
        .logo-text { color: var(--emerald); font-size: 1.5rem; font-weight: 900; text-transform: uppercase; }

        /* --- HEADER --- */
        .gallery-header {
            background: linear-gradient(rgba(5, 150, 105, 0.9), rgba(6, 78, 59, 0.9)), 
                        url('https://images.unsplash.com/photo-1541339907198-e08756ebafe3?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
            border-radius: 0 0 50px 50px;
        }

        /* --- FACILITY CARDS --- */
        .facility-card {
            background: #ffffff;
            border: none;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
            border-bottom: 5px solid #e2e8f0;
        }

        .facility-card:hover {
            transform: translateY(-10px);
            border-bottom: 5px solid var(--emerald);
            box-shadow: 0 15px 30px rgba(5, 150, 105, 0.1);
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background: var(--gray-bg);
            color: var(--emerald);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px;
            font-size: 2rem;
            transition: 0.3s;
        }

        .facility-card:hover .icon-circle {
            background: var(--emerald);
            color: white;
        }

        /* --- CONTACT SECTION --- */
        .contact-section {
            background: white;
            max-width: 1100px;
            margin: 50px auto;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border-top: 6px solid var(--emerald);
        }
    </style>
</head>
<body>

  <div id="schoolSidebar" class="sidebar">
    <a href="javascript:void(0)" onclick="closeNav()" style="font-size: 30px;">&times;</a>
    <a href="index.php"><i class="fas fa-home me-2"></i> HOME</a>
    <a href="about.php"><i class="fas fa-info-circle me-2"></i> ABOUT SCHOOL</a>
    <a href="faculty.php"><i class="fas fa-user-graduate me-2"></i> FACULTY</a>
    <a href="courses.php"><i class="fas fa-book me-2"></i> COURSES</a>
    <a href="campus.php"><i class="fas fa-images me-2"></i> CAMPUS</a>
    <a href="contact.php"><i class="fas fa-envelope me-2"></i> CONTACT US</a>
</div>

    <div class="top-nav">
        <div class="menu-icon" onclick="openNav()"><i class="fas fa-bars"></i></div>
        <div class="logo-text">Bright Future Academy</div>
    </div>

    <header class="gallery-header">
        <div class="container">
            <h1 class="display-4 fw-bold">Explore Our Campus</h1>
            <p class="lead">Pioneering infrastructure for future computer engineers and scientists.</p>
        </div>
    </header>

    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="facility-card">
                    <div class="icon-circle"><i class="fas fa-microchip"></i></div>
                    <h4 class="fw-bold">Advanced IT Lab</h4>
                    <p class="text-muted">Equipped with latest systems for SQL database management and Full-stack web development projects.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="facility-card">
                    <div class="icon-circle"><i class="fas fa-book-reader"></i></div>
                    <h4 class="fw-bold">Digital Library</h4>
                    <p class="text-muted">Access to over 5,000+ technical journals and e-books focusing on Architecture and DLD.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="facility-card">
                    <div class="icon-circle"><i class="fas fa-basketball-ball"></i></div>
                    <h4 class="fw-bold">Sports Complex</h4>
                    <p class="text-muted">Standard size football ground and indoor facilities for physical and mental fitness.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="facility-card">
                    <div class="icon-circle"><i class="fas fa-flask"></i></div>
                    <h4 class="fw-bold">Science Arena</h4>
                    <p class="text-muted">A dedicated space for physics experiments and embedded system hardware prototyping.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="facility-card">
                    <div class="icon-circle"><i class="fas fa-laptop-code"></i></div>
                    <h4 class="fw-bold">Coding Studio</h4>
                    <p class="text-muted">A creative hub for students to host GitHub portfolios and work on technical tools.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="facility-card">
                    <div class="icon-circle"><i class="fas fa-utensils"></i></div>
                    <h4 class="fw-bold">Hygienic Cafeteria</h4>
                    <p class="text-muted">Ensuring nutritious meals and a healthy social environment for our bright minds.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="contact-section">
        <div class="row align-items-center">
            <div class="col-md-5">
                <h2 class="fw-bold text-success mb-4">Contact Us</h2>
                <p class="text-muted"><i class="fas fa-map-marker-alt text-success me-2"></i> Sector 11-B, North Karachi, Pakistan</p>
                <p class="text-muted"><i class="fas fa-phone-alt text-success me-2"></i> +92 21 3456789</p>
                <p class="text-muted"><i class="fas fa-envelope text-success me-2"></i> info@brightfuture.edu.pk</p>
            </div>
            <div class="col-md-7">
                <form onsubmit="event.preventDefault(); alert('Inquiry Sent! We will get back to you soon.');">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="email" class="form-control" placeholder="Email" required>
                        </div>
                    </div>
                    <textarea class="form-control mb-3" rows="3" placeholder="Message about campus facilities..."></textarea>
                    <button class="btn btn-success w-100 py-3 fw-bold rounded-pill shadow">SEND MESSAGE</button>
                </form>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 bg-white border-top">
        <p class="m-0 text-muted">&copy; 2026 Bright Future Academy | Project by Nimra</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openNav() { document.getElementById("schoolSidebar").style.width = "280px"; }
        function closeNav() { document.getElementById("schoolSidebar").style.width = "0"; }
    </script>
</body>
</html>