<?php
require 'conn.php';

$id = $_GET['id'];

$user = getUserDetailsByID($id);

if($_POST){
    $username = $_POST['username'];
    $email = $_POST['email'];
    updateUserByID($id, $username, $email);
    header('Location: index.php');
    exit();

    
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="POST">
    <input type="text"  name="username" placeholder="Enter usernamme" value="<?php echo $user['username'];?>"> <br>
    <input type="email" name="email" placeholder="Enter email" value="<?php echo $user['email'];?>"> <br>
    <input type="submit" value="Update Value">
</form>
    
</body>
</html>