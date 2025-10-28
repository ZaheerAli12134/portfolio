<?php
session_start();

$host = 'localhost';
$dbname = 'webtech';
$username = 'root';
$password = '';

$connection = new mysqli($host, $username, $password, $dbname);

    try {

        $title = $_SESSION['previewp']['title'];
        $content = $_SESSION['previewp']['content'];
        $datetime = (new DateTime("now", new DateTimeZone("UTC")))->format('Y-m-d H:i:s');
        $userid = $_SESSION['userid'];
        $state = $connection->prepare("INSERT INTO blogs (userid, datetime, title, content) VALUES (?, ?, ?, ?)");
        $state->bind_param("isss", $userid, $datetime, $title, $content);

        if ($state->execute()) {
            unset($_SESSION['previewp']);
            header('Location: viewBlog.php');
            exit();
        } 
        else {
        throw new Exception("error");
    }

} catch (Exception $e) {
    
}

?>