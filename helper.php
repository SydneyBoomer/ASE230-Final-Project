<?php

require_once __DIR__ . '..\db\db.php';

function verifyPassword ($email, $pwd) {
    
    //create password hash
    //$hash = password_hash($storedPwd, PASSWORD_DEFAULT);

    $conn = connectDB();

    $query = "SELECT password_hash FROM users WHERE email = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if user exists
    if (!$user) {
        return false;
    }

    // Verify password
    $isVerified = password_verify($pwd, $user["password_hash"]);

    return $isVerified;
}

?>