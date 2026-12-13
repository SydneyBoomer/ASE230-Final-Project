<?php

require_once __DIR__ . '../db/db.php';

function verifyPassword($email, $pwd) {

    $conn = connectDB();

    $query = "SELECT user_id, username, email, role, password_hash
              FROM users
              WHERE email = ?";

    $stmt = $conn->prepare($query);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if user exists
    if (!$user) {
        return false;
    }

    // Verify password
    $isVerified = password_verify($pwd, $user["password_hash"]);

    if (!$isVerified) {
        return false;
    }

    return $user;
}

function addUser($username, $email, $password){

    $query = "SELECT user_id, username, email, role, password_hash
              FROM users
              WHERE email = ?";

    $stmt = $conn->prepare($query);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if user exists
    if ($user) {
        //if the user already exists, send them to login.php
        header('Location: login.php');
        echo "Account already exists under this email.";
        exit;
    }
    else{

        $conn = connectDB();

        $query = "INSERT INTO users (username, email, password)
                    VALUES (?, ?, ?)";

        $stmt = $conn->prepare($query);

        $stmt->execute([
            $username,
            $email,
            $password
        ]);

        // Return user to their feed after creating the account
        header("Location: feed.php");
        exit;
    }

}

?>