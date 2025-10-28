<?php
session_start();

$host = 'localhost';
$dbname = 'webtech';
$username = 'root';
$password = '';


$connection = new mysqli($host, $username, $password, $dbname);

try {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $state = $connection->prepare("SELECT userid, password FROM userinfo WHERE email = ?");
    $state->bind_param("s", $email);
    $state->execute();
    
    $result = $state->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if ($password === $user['password']) {
            $_SESSION['loggedin'] = true;
            $_SESSION['userid'] = $user['userid'];
            $_SESSION['email'] = $email;
            header('Location: addEntry.php');
            exit();
        }

    }
    else{

    }
}
catch (Exception $e) {

}
$_SESSION['loginerror'] = true;
header('Location: loginpage.php');

exit();
?>


