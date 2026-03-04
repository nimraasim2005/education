<?php
$servername = "sql103.infinityfree.com"; 
$username = "if0_41298587";
$password = "5tiyAz9qnY4t8Zj";
$dbname = "if0_41298587_school_db"; 

// Connection create 
$conn = new mysqli($servername, $username, $password, $dbname);

// Connection check
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Faculty data 
$sql = "SELECT * FROM faculty";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty | Bright Future Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --emerald: #059669; --emerald-dark: #064e3b; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8fafc; margin: 0; }
        
        /* Sidebar & Nav Styles */
        .sidebar { height: 100%; width: 0; position: fixed; z-index: 3000; top: 0; left: 0; background: var(--emerald-dark); overflow-x: hidden; transition: 0.5s; padding-top: 60px; }
        .sidebar a { padding: 15px 30px; text-decoration: none; font-size: 1.1rem; color: #d1fae5; display: block; }
        .top-nav { background: white; padding: 15px 5%; display: flex; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 2000; gap: 20px; }
        .menu-icon { color: white; background: var(--emerald); width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 8px; cursor: pointer; }

        /* Faculty Card Styles */
        .faculty-card { background: white; border-radius: 15px; padding: 30px; border-left: 6px solid var(--emerald); box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; height: 100%; }
        .faculty-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(5, 150, 105, 0.1); }
        .icon-box { width: 50px; height: 50px; background: var(--emerald); color: white; display: flex; align-items: center; justify-content: center; border-radius: 10px; margin-bottom: 15px; }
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
    <div style="color: var(--emerald); font-size: 1.5rem; font-weight: 900;">Bright Future Academy</div>
</div>

<div class="container py-5">
    <h2 class="text-center fw-bold mb-5" style="color: var(--emerald-dark);">Our Expert Educators</h2>
    <div class="row g-4">
        <?php 
     
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()): 
        ?>
            <div class="col-md-6">
                <div class="faculty-card">
                    <div class="icon-box">
                        <i class="fas <?php echo htmlspecialchars($row['icon_class']); ?>"></i>
                    </div>
                    <h4 class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></h4>
                    <p class="text-success fw-bold small"><?php echo htmlspecialchars($row['department']); ?></p>
                    <p class="text-muted"><strong>Expertise:</strong> <?php echo htmlspecialchars($row['expertise']); ?></p>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                </div>
            </div>
        <?php 
            endwhile; 
        } else {
            echo "<div class='col-12 text-center'><div class='alert alert-info'>Abhi tak koi data nahi mila. PHPMyAdmin mein ja kar 'faculty' table mein data insert karein.</div></div>";
        }
        $conn->close();
        ?>
    </div>
</div>

<script>
    function openNav() { document.getElementById("schoolSidebar").style.width = "280px"; }
    function closeNav() { document.getElementById("schoolSidebar").style.width = "0"; }
</script>

</body>
</html>