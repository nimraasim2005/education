<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses & Syllabus | Bright Future Academy</title>
    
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

        /* --- COURSE CARDS --- */
        .course-card { 
            border: none; 
            border-radius: 15px; 
            padding: 30px; 
            background: white; 
            height: 100%; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-top: 5px solid var(--emerald);
            transition: 0.3s;
        }
        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(5, 150, 105, 0.1);
        }
        .book-list { list-style: none; padding-left: 0; margin-top: 15px; }
        .book-list li { margin-bottom: 10px; color: #4b5563; }
        .book-list li::before { content: "📖 "; margin-right: 8px; }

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

    <div class="container py-5">
        <h2 class="text-center fw-bold mb-5" style="color: var(--emerald-dark);">Class-wise Syllabus & Books</h2>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="course-card">
                    <h5 class="fw-bold text-success mb-3"><i class="fas fa-pencil-alt me-2"></i>Primary (Grade 1-5)</h5>
                    <ul class="book-list">
                        <li>Oxford Progressive English</li>
                        <li>New Syllabus Primary Maths</li>
                        <li>Amazing Science</li>
                        <li>Urdu (Sadaf Series)</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-4">
                <div class="course-card">
                    <h5 class="fw-bold text-success mb-3"><i class="fas fa-microscope me-2"></i>Middle (Grade 6-8)</h5>
                    <ul class="book-list">
                        <li>Modern English Literature</li>
                        <li>Advanced Mathematics</li>
                        <li>Integrated Science</li>
                        <li>Computer (Intro to Coding)</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-4">
                <div class="course-card">
                    <h5 class="fw-bold text-success mb-3"><i class="fas fa-laptop-code me-2"></i>Matric (9th & 10th)</h5>
                    <ul class="book-list">
                        <li>Physics (STBB)</li>
                        <li>Chemistry (STBB)</li>
                        <li>Computer Science (C Language)</li>
                        <li>Biology (Practical Guide)</li>
                    </ul>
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
                <form onsubmit="event.preventDefault(); alert('Thank you! We have received your inquiry.');">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="text" class="form-control" placeholder="Student Name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="email" class="form-control" placeholder="Email Address" required>
                        </div>
                    </div>
                    <textarea class="form-control mb-3" rows="3" placeholder="Questions about the syllabus?"></textarea>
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