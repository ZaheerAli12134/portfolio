<?php
session_start(); 
?>
<html>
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

    <nav class="bar">
        <ul>
            <li class="navbar"><a href="homepage.php">Home</a></li>
            <li class="navbar"><a href="aboutMe.html">About Me</a></li>
            <li class="navbar"><a href="education.html">Education & Qualifications</a></li>
            <li class="navbar"><a href="education.html">Experience & Achievements</a></li>
            <li class="navbar"><a href="viewBlog.php">Blog</a></li>
            <li class="navbar"><a href="portfoloio.html">Projects</a></li>
        </ul>
    </nav>

    <article>
    <section class="blog">
        
     <header><h2>Blog</h2></header>

     <div class="addpost">
            <form method="GET" class="loginform">
                <label for="month">Filter Blog by Month</label>
                <select name="month" id="month">
                    <option value="">All Posts</option>
                    <?php
                    $host = 'localhost';
                    $dbname = 'webtech';
                    $username = 'root';
                    $password = '';
                    
                    $connection = new mysqli($host, $username, $password, $dbname);
                    
                    $result = $connection->query("
                        SELECT DISTINCT DATE_FORMAT(datetime, '%Y-%m') as month
                        FROM blogs
                        ORDER BY datetime DESC
                    ");
                    
                    $currentMonth = isset($_GET['month']) ? $_GET['month'] : '';
                    
                    while ($row = $result->fetch_assoc()) {
                        $month = $row['month'];
                        $monthName = date('F-y', strtotime($month));
                        $selected = ($currentMonth === $month) ? 'selected' : '';
                        echo "<option value='$month' $selected>$monthName</option>";
                    }
                    ?>
                </select>
                <input type="submit" value="Filter" class="adpBut">
            </form>
        </div>
        
        <div class="addpost">
        <?php if (isset($_SESSION['loggedin'])): ?>
            <a href="addEntry.php" class="adpBut">Add Post</a>
        <?php else: ?>
            <a href="loginpage.php" class="adpBut">Login to Add Post</a>
     <?php endif; ?>
    </div>

    <div class ="addPost">
    <?php if (isset($_SESSION['loggedin'])): ?>
        <a href ="logout.php" class ="logBut">Logout</a>
        <?php endif; ?>
    </div>

       

        <?php

            $host = 'localhost';
            $dbname = 'webtech';
            $username = 'root';
            $password = '';

            $connection = new mysqli($host, $username, $password, $dbname);

            try {

                if (isset($_GET['month']) && $_GET['month'] !== '') {
                    $month = $_GET['month'];
                    $result = $connection->query("SELECT * FROM blogs");
                
                    $blogs = [];
                    while ($row = $result->fetch_assoc()) {
                     
                        $postMonth = date('Y-m', strtotime($row['datetime']));
                        if ($postMonth === $month) {
                            $blogs[] = $row;
                        }
                    }
                    
                    $times = array_column($blogs, 'datetime');
                    array_multisort($times, SORT_DESC, $blogs);
                } 
                else {
                    $result = $connection->query("SELECT * FROM blogs");
                    $blogs = [];
                    while ($row = $result->fetch_assoc()) {
                        $blogs[] = $row;
                    }
                
                    $times = array_column($blogs, 'datetime');
                    array_multisort($times, SORT_DESC, $blogs);
                }


                

                if (count($blogs) > 0) {
                    foreach ($blogs as $blog) {
                        $date = new DateTime($blog['datetime']);
                        $newDate = $date->format('F j, Y'); 
                        $time = $date->format('H:i:s');

                        
                        
                        echo '<div class="blogP">';
                        echo '<h3>' . $blog['title'] . '</h3>';
                        echo '<p class="blogdate">' . $newDate . ' at ' . $time . ' UTC</p>';
                        echo '<p class = "contentB">' . $blog['content'] . '</p>';
                        echo '</div>';
                    }
                } 
                else {
                    echo '<p>No blog posts yet.</p>';
                }
            }   
            catch (Exception $e) {

            }
            ?>

    </section>
    </article>

    <footer>
        Copyright 2025 © Zaheer Mir Ali
    </footer>

</body>
</html>