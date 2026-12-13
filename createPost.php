<?php

    require_once "helper.php";
    require_once __DIR__ . '/profileLogic/auth.php';

    // Check if the user is logged in
    requireLogin();

    $user = currentUser();
    $post_id = "";
    $user_id = "";
    $title = "";
    $content = "";
    $image_path = "";
    $created_at = "";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr</title>

    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <?php include 'navbar.php'; ?>

    <main class="container">
        
        <h1>CREATE POST</h1>

        <div class="create-post">

        <h3>What's on your mind...?</h3>

            <form method="post" class="post-content">
                <div>
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div>
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>

                <?php if ($error !== ""): ?>
                    <span>
                        <?= htmlspecialchars($error) ?>
                    </span><br>
                <?php endif; ?>

                <?php if (isset($userVerified) && $userVerified): ?>
                    <span>
                        User Is Authenticated.
                    </span><br>
                <?php endif; ?>

                <?php if (isset($userVerified) && !$userVerified): ?>
                    <span>
                        Cannot verify user password.
                    </span><br>
                <?php endif; ?>

                <button type="submit">Log In</button>

            </form>
        </div>
    </main>

    <script src="scripts/navbar.js"></script>

</body>
</html>