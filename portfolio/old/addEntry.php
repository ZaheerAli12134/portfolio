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
            <li class="navbar"><a href="homepage.php">Home</a></li>
            <li class="navbar"><a href="aboutMe.html">About Me</a></li>
            <li class="navbar"><a href="education.html">Education & Qualifications</a></li>
            <li class="navbar"><a href="education.html">Experience & Achievements</a></li>
            <li class="navbar"><a href="viewBlog.php">Blog</a></li>
            <li class="navbar"><a href="portfoloio.html">Projects</a></li>
        </ul>
    </nav>

    <article>

        <section class ="addPC">
            <header><h4>Add Post</h4></header>
            <form method ="POST" action="addPost.php" class ="addPostFourm">
                <label>Title: </label>
                <input type="text" name="title" id="title" value="<?php echo isset($_SESSION['previewp']['title']) ? $_SESSION['previewp']['title']: ''; ?>">

                <label>Text: </label>
                <textarea name ="content" id="textarea"><?php echo isset($_SESSION['previewp']['content']) ? $_SESSION['previewp']['content'] : '';
                ?> </textarea>

                <button type="button" class ="reset" id ="clear">Clear</button>

                <button type ="submit" class ="adpBut" name ="preview">Preview</button>

                <div class="addpost">
                <button type="submit" class="adpBut" id="submit">Add Post</button>
                </div>

            </form>
        </section>
    </article>




    <footer>
        Copyright 2025 © Zaheer Mir Ali
    </footer>
    <script src="clear.js" defer></script>
</body>