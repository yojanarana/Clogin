<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Log Book</title>
    <link rel="stylesheet" href="CStudentLogbook.css">
</head>
<body>

<header class="top-nav">
    <div class="logo">
        <img src="collage.png" alt="College Logo" width="50">
        <div>
            <h3>College Dashboard</h3>
            <p>Student Internship Tracking System</p>
        </div>
    </div>

    <div class="right">
        <a href="collage.php" class="btn home">Home</a>
        <a href="login.php" class="btn logout">Logout</a>
    </div>
</header>

<div class="container">
    <div class="header-section">
        <h2><span class="book-icon">📚</span> Student Log Book</h2>
       <a href="Adddetails.php" class="add-btn">+ Add Entry</a>

    </div>

    <div id="logList" class="log-list">

        <!-- Example Card Template -->
        <div class="log-card">
            <div class="log-header">
                <h3>Research Paper - Machine Learning</h3>
                <span class="status completed">completed</span>
            </div>

            <p>Completed literature review for ML research project</p>

            <div class="details">
                <span>📅 08/12/2024</span>
                <span>⏳ 4 hours</span>
            </div>

            <div class="actions">
                <button class="edit">✏️</button>
                <button class="delete">🗑️</button>
            </div>
        </div>

    </div>

    <div class="stats">
        <div class="stat-box">
            <h3>4</h3>
            <p>Total Entries</p>
        </div>

        <div class="stat-box green">
            <h3>3</h3>
            <p>Completed</p>
        </div>

        <div class="stat-box blue">
            <h3>1</h3>
            <p>In Progress</p>
        </div>

        <div class="stat-box purple">
            <h3>14</h3>
            <p>Total Hours</p>
        </div>
    </div>
</div>

<script src="CStudentLogbook.js"></script>
</body>
</html>
