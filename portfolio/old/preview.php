<?php
session_start(); 
?>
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

    <nav class="bar">
        <ul>
            <li class="navbar"><a>Home</a></li>
            <li class="navbar"><a>About Me</a></li>
            <li class="navbar"><a>Education & Qualifications</a></li>
            <li class="navbar"><a>Experience & Achievements</a></li>
            <li class="navbar"><a>Blog</a></li>
            <li class="navbar"><a>Projects</a></li>
        </ul>
    </nav>

    <article>
    <section class="blog">
        <header><h2>Blog Preview</h2></header>
        
        <div class="addpost">
        <a href="confirm.php" class="adpBut">Confirm Submission</a>
        <a href="addentry.php" class="adpBut">Back to Editing Blog</a>

    </div>


        <?php

            $host = 'localhost';
            $dbname = 'webtech';
            $username = 'root';
            $password = '';

            $connection = new mysqli($host, $username, $password, $dbname);

            try {
                $result = $connection->query("SELECT * FROM blogs");
                $blogs = [];
                 while ($row = $result->fetch_assoc()) {
                    $blogs[] = $row;
                
                }
                $times = array_column($blogs, 'datetime');
                array_multisort($times, SORT_DESC, $blogs);

                $previewTitle = $_SESSION['previewp']['title'];
                $previewContent =$_SESSION['previewp']['content'];
                $now = new DateTime("now", new DateTimeZone("UTC"));
                $date = $now->format('F j, Y');
                $time = $now->format('H:i:s');

                echo '<div class="blogP preview">';
                echo '<h3>' . $previewTitle . ' </h3>';
                echo '<p class="blogdate">' . $date . ' at ' . $time . ' UTC</p>';
                echo '<p class = "contentB">' . $previewContent . '</p>';
                echo '</div>';

                if (count($blogs) > 0) {
                    foreach ($blogs as $blog) {
                        $date = new DateTime($blog['datetime']);
                        $newDate = $date->format('F j, Y'); 
                        $time = $date->format('H:i:s');
                        
                        echo '<div class="blogP">';
                        echo '<h3>' . $blog['title'] . '</h3>';
                        echo '<p class="blogdate">' . $newDate . ' at ' . $time . ' UTC</p>';
                        echo '<p class ="contentB">' . $blog['content'] . '</p>';
                        echo '</div>';
                    }
                } else {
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