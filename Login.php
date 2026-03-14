<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>College Login</title>
    <link rel="stylesheet" href="login.css" />
</head>
<body>
<div class="container">
    <div class="logo">
        <img src="collage.png" alt="College Logo" width="150">

    </div>

    <h2>College Dashboard</h2>
    <p class="subtitle">Student Internship Tracking System</p>

    <form id="loginForm">
        <label>Email</label>
        <div class="input-box">
            <span class="icon"></span>
            <input type="email" id="email" placeholder="" required />
        </div>

        <label>Password</label>
        <div class="input-box">
            <span class="icon"></span>
            <input type="password" id="password" placeholder="" required />
        </div>
        <a href= "collage.php"a>
        <button type="submit" class="btn">Sign In</button>

        <p class="register">
            Don't have an account?
            <a href="Register.php">Register here</a>
        </p>
    </form>
</div>

<script src="login.js"></script>

</body>
</html>
