<?php

// PHP Data Objects (PDO)  -  connects to database and web server
$host = "127.0.0.1";
$db = "bogr";
$charset = "utf8";

$user = "root";
$pwd = "";

function connectDB() {
    global $host, $db, $charset, $user, $pwd;

    // use pdo to create a reusable connection
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pwd);

    return $conn;
}

function executeQuery($conn, $query, $data=[]) {
    // prepare statement
    $stmt = $conn->prepare($query);

    // execute query
    $stmt->execute($data);
    return $stmt; 
}
?>