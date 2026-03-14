<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Portal</title>
    <link rel="stylesheet" href="collage.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">
            <img src="collage.png" class="logo-icon">
            <div>
                <h2>College Dashboard</h2>
                <p>Student Internship Tracking System</p>
            </div>
        </div>

        <button class="logout-btn" onclick="logout()">
            <span></span> Logout
        </button>
    </header>

    <section class="hero">
        <h1>Welcome to College Dashboard</h1>
        <p>Select a section to view or manage your information</p>
    </section>

    <section class="cards">

        <div class="card" onclick="openPage('Student.php')">
            <div class="icon user-icon">👤</div>
            <h3>Student Details</h3>
            <p>View and edit your personal information, contact details, and academic status</p>
        </div>

        <div class="card" onclick="openPage('Cdepartment.php')">
            <div class="icon department-icon">🏢</div>
            <h3>Department</h3>
            <p>View department information, faculty details, and department statistics</p>
        </div>

        <div class="card" onclick="openPage('CStudentLogbook.php')">
            <div class="icon log-icon">📘</div>
            <h3>Student Log Book</h3>
            <p>Track your activities, assignments, and projects with detailed logs</p>
        </div>

    </section>

    <script src="collage.js"></script>
</body>
</html>
