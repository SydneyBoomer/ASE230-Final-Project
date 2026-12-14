<?php
    require_once __DIR__ . '/../../authorization/helper.php';
    require_once __DIR__ . '/../../authorization/auth.php';

    $email = "";
    $password = "";
    $error = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($email === "") {
            $error = "Email is required.";
        }

        if ($password === "") {
            $error .= " Password is required.";
        }

        if ($error === "") {
            // Verify the user and retrieve their information
            $user = verifyPassword($email, $password);

            if ($user) {
                // Store the authenticated user in the session
                loginUser($user);

                header("Location: ../feed/feed.php");
                exit;
            } else {
                $error = "Cannot verify user password.";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="../../images/favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr - Login</title>

    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="login.css?v=7">
</head>

<body class="login-body">
    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="login-page">
        <section class="login-card" aria-labelledby="login-title">
            <header class="login-brand">
                <img class="login-logo" src="../../images/logo.png" alt="Bogr logo">
                <h1 id="login-title">Bogr Login</h1>
            </header>

            <form method="post" action="login.php" class="login-form">
                <div class="login-field">
                    <label class="visually-hidden" for="email">Email address</label>
                    <input
                        class="login-input"
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Email address"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                        autocomplete="username"
                        required
                    >
                </div>
                <div class="login-field">
                    <label class="visually-hidden" for="password">Password</label>
                    <input
                        class="login-input"
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <?php if ($error !== ""): ?>
                    <p class="login-error" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <button class="btn login-submit" type="submit">Log in</button>
            </form>

            <p class="login-register">
                New to Bogr?
                <a href="../createAccount/createAccount.php">Create an account</a>
            </p>
        </section>
    </main>

    <script src="../../scripts/navbar.js"></script>
</body>
</html>