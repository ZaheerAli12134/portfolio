<?php
session_start();

$host = 'localhost';
$dbname = 'webtech';
$username = 'root';
$password = '';

if (isset($_POST['preview'])) {

    $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
    $_SESSION['previewp'] = [
        'title' => $title,
        'content' => $content

    ];

    header("Location: preview.php");
    exit();
}

else{

$connection = new mysqli($host, $username, $password, $dbname);


    try {

        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
        $userid = $_SESSION['userid'];
        $datetime = gmdate('Y-m-d H:i:s');
        $state = $connection->prepare("INSERT INTO blogs (userid, datetime, title, content) VALUES (?, ?, ?, ?)");
        $state->bind_param("isss", $userid, $datetime, $title, $content);

        if ($state->execute()) {
            header('Location: viewBlog.php');
            exit();
        } 
        else {
        throw new Exception("error");
    }

} catch (Exception $e) {
}

    
}
?>