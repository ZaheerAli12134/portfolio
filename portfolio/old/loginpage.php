<!DOCTYPE html>
<head>
    <link rel="stylesheet" href ="reset.css">
    <link rel="stylesheet" href ="styles.css">
    <title>Zaheer Mir Ali - Homepage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

    <header>
        <h1>Zaheer Mir Ali</h1>
    </header>

    <nav class ="bar">
        <ul>
            <li class ="navbar"><a href ="homepage.php">Home</a></li>
            <li class ="navbar"><a href="aboutMe.html">About Me</a></li>
            <li class ="navbar"><a href ="education.html">Education & Qualifications</a></li>
            <li class ="navbar"><a href ="education.html">Experience & Achievements</a></li>
            <li class ="navbar"><a href ="viewBlog.php">Blog</a></li>
            <li class ="navbar"><a href ="portfoloio.html">Projects</a></li>
        </ul>
    </nav>

    <section class="loginC">
        <h2>Login</h2>

        <?php if (isset($_SESSION['loginerror'])): ?>
            <h2>Error<h2> 
        <?php unset($_SESSION['loginerror']); ?>
    <?php endif; ?>
    
        <form action="login.php" method = "POST" class ="loginform">
            <label>Email:</label>
            <input type="email"name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <button type="submit" class="adpBut" id="submit">Login</button>
        </form>
    </section>


    <footer>
        Copyright 2025 © Zaheer Mir Ali
    </footer>

</body>