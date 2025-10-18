<?php

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "contoh_db";

$conn = new mysqli($servername, $username, $password, $dbname);

function getAllUsers(){
    global $conn;
    $sql = "SELECT * FROM users";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function deleteUserByID($id){
    global $conn;
    $sql = "DELETE FROM users WHERE id = '$id'";
    $conn->query($sql);
}

function getUserDetailsByID($id){
    global $conn;
    $sql = "SELECT * FROM users WHERE id = '$id'";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

function updateUserByID($id, $username, $email){
    global $conn;
    $sql = "UPDATE users SET username = '$username', email = '$email' WHERE id = '$id'";
    $conn->query($sql);
}













?>