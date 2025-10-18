<?php

require 'conn.php';

$users = getAllUsers();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <table style="border: 1px solid black;">
        <tr>
            <td>ID</td>
            <td>Username</td>
            <td>Email</td>
            <td>Action</td>
        </tr>

        <?php foreach($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['username']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $user['id']?>">Edit</a>
                    <a href="delete.php?id=<?php echo $user['id']?>">Delete</a>
                </td>

            </tr>


        <?php endforeach; ?>
    </table>
</head>
<body>
    
</body>
</html>