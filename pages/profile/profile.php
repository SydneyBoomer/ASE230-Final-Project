<?php

require_once __DIR__ . '/../../authorization/helper.php';
require_once __DIR__ . '/../../authorization/auth.php';

// Check if the user is logged in
requireLogin();

// Get the currently logged-in user
$user = currentUser();

// Connect to database
$conn = connectDB();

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
    <link rel="stylesheet" href="profile.css">
</head>

<body>

    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="container">

        <h1>Welcome, <?= htmlspecialchars($user['username']) ?></h1>

        <h2>My Posts</h2>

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
