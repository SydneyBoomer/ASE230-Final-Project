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

        // start verifying passwrd
        /*$userVerified = verifyPassword($password);

        if ($userVerified) {
            // recreate the authenticated user session
            session_regenerate_id(true);

            header("Location: ../feed/feed.php");
            exit;
        }*/
        
        /*
         *Create an array variable to send the chosen information to the database
         will be included in helper.php
         $newUser = [
            'email' => $email,
            'username' => $username,
            'password' => $password
         ];

         addUser($username, $email, $password);
         */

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

<body>

    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="container">
        
        <h1>Create Account</h1>
        <div class="login">
            <form method="post">
                <div>
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div>
                    <label>Username:</label>
                    <input type="text" name="username" required>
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

                <button type="submit">Create</button>

            
            </form>
        </div>
    </main>

    <script src="../../scripts/navbar.js"></script>

</body>
</html>