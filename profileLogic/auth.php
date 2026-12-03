<?php

/*
 * This file is included by pages that need session/authentication behavior.
 *
 * IMPORTANT:
 * session_start() must happen BEFORE any HTML is sent to the browser.
 * PHP uses the session cookie to reconnect this request with server-side
 * session data from an earlier request.
 */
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
    /*
     * TODO 1 — Complete login session creation.
     *
     * 1. Regenerate the session ID after successful authentication.
     *    Why? The user's authentication state has just changed.
     *
     * 2. Store ONLY the fields the application needs in $_SESSION['user']:
     *      id, name, email, role
     *
     * Do not store password_hash in the session.
     */

    // Example structure AFTER you implement it:
    // $_SESSION['user'] = [
    //     'id' => ...,
    //     'name' => ...,
    //     'email' => ...,
    //     'role' => ...
    // ];
    // 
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
