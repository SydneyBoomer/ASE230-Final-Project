<?php

//file is included by pages accessible only with login behavior
//(like personal bog, feed, friends, and viewing tickets)
// session start must be before any HTML is sent to the browser
// the session cookie from here is used by PHP to reconnect the request
//  with the server-side from any previous requests

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/*
 * Return the currently authenticated user stored in the session.
 *
 * We store only the information the application needs. We DO NOT store
 * the user's password or password hash in the session.
 */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

function loginUser(array $user): void
{
    // create a login session with the user's information being pulled from our database
    // includes values necessary for loading their bog, feed, and friends
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'role' => $user['role']
    ];
}

function requireLogin(): void
{
    //this function checks to make sure that the user is logged in
    //if they are, they may proceed
    //if they are not, the session will remember where they were trying to go and redirect them to login first
    
    if (!isLoggedIn()) {
        $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];

        header('Location: login.php');
        exit;
    }
}

function requireRole(string $requiredRole): void
{
    // this function tackles authorization for a user to access a page
    //their account must contain the role level required for the page

    requireLogin();

    if (currentUser()['role'] !== $requiredRole) {
        http_response_code(403);
        exit("403: You don't have permission to access this page");
    }
}

function setFlash(string $message): void
{
    //if there is an error, set a flash message for it
    $_SESSION['flash'] = $message;
}

function getFlash(): ?string
{
    //make sure the flash message does not appear on every page-- i.e., it gets cleared after its done
    $message = $_SESSION['flash'] ?? null;

    unset($_SESSION['flash']);

    return $message;
}

function logoutUser(): void
{
    //clear $_SESSION, expire any session cookies, and destroy the server-side session

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}
