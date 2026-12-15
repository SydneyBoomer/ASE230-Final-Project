<?php

require_once __DIR__ . '/../../authorization/helper.php';
require_once __DIR__ . '/../../authorization/auth.php';

// Check if the user is logged in
requireLogin();

// Get the currently logged-in user
$user = currentUser();

// Connect to database
$conn = connectDB();
$csrfToken = $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        http_response_code(403);
        exit('Invalid request token.');
    }

    $postedPostId = $_POST['post_id'] ?? null;
    $postId = is_scalar($postedPostId)
        ? filter_var($postedPostId, FILTER_VALIDATE_INT)
        : false;

    if ($postId === false || $postId === null || $postId < 1) {
        http_response_code(400);
        exit('Invalid post ID.');
    }

    $conn->beginTransaction();

    $stmt = $conn->prepare(
        'SELECT post_id FROM posts WHERE post_id = ? AND user_id = ? FOR UPDATE'
    );
    $stmt->execute([$postId, $user['id']]);

    if (!$stmt->fetchColumn()) {
        $conn->rollBack();
        http_response_code(404);
        exit('Post not found.');
    }

    $stmt = $conn->prepare('DELETE FROM likes WHERE post_id = ?');
    $stmt->execute([$postId]);

    $stmt = $conn->prepare('DELETE FROM posts WHERE post_id = ? AND user_id = ?');
    $stmt->execute([$postId, $user['id']]);

    if ($stmt->rowCount() !== 1) {
        $conn->rollBack();
        http_response_code(404);
        exit('Post not found.');
    }

    $conn->commit();
    setFlash('Your post and its likes were deleted.');
    header('Location: profile.php');
    exit;
}

$message = getFlash();

// Get all posts created by the logged-in user, including their like counts
$query = "SELECT 
            p.post_id,
            p.title,
            p.content,
            p.image_path,
            p.created_at,
            (SELECT COUNT(*)
             FROM likes l
             WHERE l.post_id = p.post_id) AS like_count
          FROM posts p
          WHERE p.user_id = ?
          ORDER BY p.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->execute([$user['id']]);

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="../../images/favicon.ico">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr - Profile</title>

    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="profile.css?v=2">
</head>

<body>

    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="container">

        <h1>Welcome, <?= htmlspecialchars($user['username']) ?></h1>

        <h4>My Posts</h4>

        <?php if ($message): ?>
            <p class="profile-notice" role="status">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <div class="profile-posts">

            <?php if (count($posts) > 0): ?>

                <?php foreach ($posts as $post): ?>

                    <div class="post profile-post">

                        <div class="post-content">

                            <?php if (!empty($post['title'])): ?>
                                <h3>
                                    <?= htmlspecialchars($post['title']) ?>
                                </h3>
                            <?php endif; ?>

                            <p>
                                <?= nl2br(htmlspecialchars($post['content'])) ?>
                            </p>

                            <?php if (!empty($post['image_path'])): ?>
                                <img
                                    src="../../<?= htmlspecialchars($post['image_path']) ?>"
                                    alt="Post image"
                                    class="profile-post-image"
                                >
                            <?php endif; ?>

                            <div class="post-meta">

                                <span>
                                    <?= date("M j, Y g:i A", strtotime($post['created_at'])) ?>
                                </span>

                                <span class="post-likes">
                                    ♥ <?= $post['like_count'] ?>
                                    <?= $post['like_count'] == 1 ? 'Like' : 'Likes' ?>
                                </span>

                                <form
                                    method="post"
                                    action="profile.php"
                                    class="delete-post-form"
                                    onsubmit="return confirm('Delete this post and its likes? This cannot be undone.');"
                                >
                                    <input type="hidden" name="post_id" value="<?= (int)$post['post_id'] ?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <button class="btn btn-danger delete-post-button" type="submit">
                                        Delete post
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>You haven't created any posts yet.</p>

            <?php endif; ?>

        </div>

    </main>

    <script src="../../scripts/navbar.js"></script>

</body>
</html>
