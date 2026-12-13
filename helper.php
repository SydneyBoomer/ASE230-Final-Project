
<?php

require_once __DIR__ . '/db/db.php';

function verifyPassword($email, $password) {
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
    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }

    return $user;
}

function addUser($username, $email, $password) {

    $conn = connectDB();

    // Check if an account already exists with this email
    $query = "SELECT user_id
              FROM users
              WHERE email = ?";

    $stmt = $conn->prepare($query);
    $stmt->execute([$email]);

    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
        return false;
    }

    // Hash the password before storing it
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    if ($user) {
        //if the user already exists, send them to login.php
        header('Location: login.php');
        echo "Account already exists under this email."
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

    // Create the new account
    // SQL automatically assigns the default role of 'user'
    $query = "INSERT INTO users (username, email, password_hash)
              VALUES (?, ?, ?)";

    $stmt = $conn->prepare($query);

    $stmt->execute([
        $username,
        $email,
        $passwordHash
    ]);

    return true;
}

?>