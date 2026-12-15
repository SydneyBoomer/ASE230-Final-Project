<?php
    /* current cookies needed:
        is_logged_in
        username
    */

    require_once __DIR__ . '/../../authorization/helper.php';


    $user_id = "";
    $username = "";
    $email = "";
    $password_hash = "";
    $error = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = trim($_POST["email"]) ?? "";
        $username = trim($_POST["username"]) ?? "";
        $password = $_POST["password"] ?? "";

        if ($email === "") {
            $error = "Email is required.";
        }

        if ($username === ""){
            $error = $error . "Username is required.";
        }

        if ($password === "") {
            $error = $error . "Password is required.";
        }


         if ($error === "") {          
            if (addUser($username, $email, $password)){
                header('Location: ../login/login.php');
                exit;
            }
            else{
                echo "Account already exists for this email.";
                header('Location: ../login/login.php');
                exit;
            }
         }

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="../../images/favicon.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr</title>

    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="createAccount.css">
</head>

<body class="createAccount-body">

    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="createAccount-page">
    
        <section class="createAccount-card" aria-labelledby="createAccount-title">
            <header class="createAccount-brand">
                <img class="createAccount-logo" src="../../images/logo.png" alt="Bogr logo">
                <h1 id="createAccount-title">Create Account</h1>
            </header>

            <form method="post" class="createAccount-form">
                <div class="createAccount-field">
                    <label class="visually-hidden" for="email">Email:</label>
                    <input 
                        class="createAccount-input"
                        type="email" 
                        name="email"
                        placeholder="Email Address"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="createAccount-field">
                    <label class="visually-hidden" for="username">Username:</label>
                    <input 
                        class="createAccount-input"
                        type="text"
                        name="username" 
                        placeholder="Username"
                        value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="createAccount-field">
                    <label class="visually-hidden" for="password">Password:</label>
                    <input 
                        class="createAccount-input"
                        type="password" 
                        name="password" 
                        placeholder="Password"
                        required
                    >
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

                <button class="btn createAccount-submit" type="submit">Create</button>
                
                <p class="createAccount-register">
                    Already Have an Account?
                    <a href="../login/login.php">Login</a>
                </p>
            </form>
        </section>
    </main>

    <script src="../../scripts/navbar.js"></script>

</body>
</html>