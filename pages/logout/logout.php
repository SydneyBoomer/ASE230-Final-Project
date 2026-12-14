<?php
    require_once __DIR__ . '/../../authorization/auth.php';
    logoutUser();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="../../images/favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr - Signed Out</title>

    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="logout.css?v=1">
</head>

<body>

    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="logout-page">
        <section class="logout-card" aria-labelledby="logout-title">
            <div class="logout-mark" aria-hidden="true">✓</div>
            <p class="logout-eyebrow">Signed out</p>
            <h1 id="logout-title">You’re all logged out.</h1>
            <p class="logout-message">
                Thanks for spending a little time on Bogr. Your posts are still here whenever you’re ready to come back.
            </p>
            <div class="logout-actions">
                <a class="btn btn-primary" href="../login/login.php">Log in again</a>
                <a class="logout-home-link" href="../home/index.php">Visit the home page</a>
            </div>
        </section>
    </main>

    <script src="../../scripts/navbar.js"></script>

</body>
</html>