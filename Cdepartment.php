<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Page</title>
    <link rel="stylesheet" href="cdepartment.css">
</head>
<body>

    <header class="navbar">
        <div class="logo-section">
            <img src="collage.png" alt="logo" class="logo">
            <div class="logo-text">
                <h2>College Dashboard</h2>
                <p>Student Internship Tracking System</p>
            </div>
        </div>

        <div class="nav-buttons">
            <a href="collage.php" class="btn home"><span></span> Home</a>
            <a href="login.php" class="btn logout"><span></span> Logout</a>
        </div>
    </header>

    <div class="container">

        <div class="card">
            <div class="section-title">
                <span class="icon">🏛️</span>  
                <h3>Department</h3>
            </div>

            <div class="row">
                <p class="label">Department Name</p>
                <p class="value">Computer Science</p>
            </div>

            <div class="row">
                <p class="label">Department Code</p>
                <p class="value">CS</p>
            </div>

            <div class="row">
                <p class="label">Location</p>
                <p class="value">Gates Hall - Room 301</p>
            </div>

            <div class="row">
                <p class="label">Department Head</p>
                <div class="head-details">
                    <p>👩‍🏫 Dr. Sarah Mitchell</p>
                    <p>✉️ cs.dept@college.edu</p>
                    <p>📞 +1 (555) 987-6543</p>
                </div>
            </div>

            <h4 class="stats-title">Statistics</h4>

            <div class="stats-box">
                <div class="stat-card blue">
                    <h2>450</h2>
                    <p>Students</p>
                </div>

                <div class="stat-card green">
                    <h2>32</h2>
                    <p>Faculty</p>
                </div>
            </div>

        </div>
    </div>

    <script src="Cdepartment.js"></script>
</body>
</html>
