<?php

// PHP Data Objects (PDO)  -  connects to database and web server
$host = "127.0.0.1";
$db = "bogr";
$charset = "utf8mb4";

$dbUser = "root";
$pwd = "";

function connectDB() {
    global $host, $db, $charset, $dbUser, $pwd;

    $conn = new PDO(
        "mysql:host=$host;dbname=$db;charset=$charset", $dbUser, $pwd
    );

    return $conn;
}

function executeQuery($conn, $query, $data=[]) {
    $stmt = $conn->prepare($query);
    $stmt->execute($data);

    return $stmt;
}
?>