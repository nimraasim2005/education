<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Bright Future Academy</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --emerald: #059669;
            --emerald-dark: #064e3b;
            --white: #ffffff;
            --gray-bg: #f8fafc;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--gray-bg); margin: 0; }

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

        /* --- CONTACT SECTION --- */
        .contact-container {
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .contact-card {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-top: 6px solid var(--emerald);
        }
        .info-item i { width: 30px; font-size: 1.2rem; }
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

    <div class="container contact-container">
        <div class="row justify-content-center">
            <div class="col-md-10 contact-card">
                <h2 class="fw-bold text-success mb-5 text-center">Get In Touch</h2>
                <div class="row">
                    <div class="col-md-5 info-item">
                        <h4 class="fw-bold mb-4" style="color: var(--emerald-dark);">Contact Details</h4>
                        <p><i class="fas fa-map-marker-alt text-success"></i> <strong>Address:</strong><br>Sector 11-B, North Karachi, Pakistan</p>
                        <p><i class="fas fa-phone text-success"></i> <strong>Phone:</strong><br>+92 21 3456789</p>
                        <p><i class="fas fa-envelope text-success"></i> <strong>Email:</strong><br>info@brightfuture.edu.pk</p>
                        <hr class="my-4">
                        <div class="d-flex gap-3">
                            <a href="#" class="text-success fs-4"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="text-success fs-4"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-success fs-4"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                    <div class="col-md-7 border-start ps-md-5">
                        <form action="javascript:alert('Thank you! Your message has been sent.')">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Full Name</label>
                                <input type="text" class="form-control" placeholder="Enter your name..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control" placeholder="Enter your email..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Message</label>
                                <textarea class="form-control" rows="4" placeholder="How can we help you?"></textarea>
                            </div>
                            <button class="btn btn-success w-100 py-3 fw-bold rounded-pill shadow">SEND MESSAGE</button>
                        </form>
                    </div>
                </div>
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