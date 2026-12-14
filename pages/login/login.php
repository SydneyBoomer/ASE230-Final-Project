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
    <title>Bogr</title>

    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="container">
        
        <h1>Login</h1>
        <div class="login">
            <form method="post">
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

                <br>
                <strong> IF NEW: </strong>
                <button type="button" onclick="window.location.href='../createAccount/createAccount.php'">
                    CREATE ACCOUNT
                </button>

            </form>
        </div>
    </main>

    <script src="../../scripts/navbar.js"></script>

</body>
</html>