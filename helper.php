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

?>