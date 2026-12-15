<?php
require_once __DIR__ . '/../../authorization/helper.php';
require_once __DIR__ . '/../../authorization/auth.php';

if (isLoggedIn()) {
    // if logged in, redirect to their feed
    header("Location: ../feed/feed.php");
    exit;
}

$conn = connectDB();

$query = "SELECT * FROM example_feed ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute();

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr</title>
    <link rel="icon" type="image/x-icon" href="../../images/favicon.ico">
    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="container">
        <h1>Welcome to Bogr</h1>
        <h4>This is what your Bog could look like...</h4>

        <div class="feed-posts">

            <?php if (count($posts) > 0): ?>

                <?php foreach ($posts as $post): ?>

                    <div class="post feed-post">

                        <div class="post-header">
                            <div>
                                <span class="post-user">
                                    <?= htmlspecialchars($post['username'] ?? 'Bogr User', ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span class="post-date">
                                    <?= date("M j, Y g:i A", strtotime($post['created_at'])) ?>
                                </span>
                            </div>
                        </div>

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
                                 <span class="post-likes">
                                    ♥ <?= $post['like_count'] ?? 10 ?>
                                    <?= ($post['like_count'] ?? 10) == 1 ? 'Like' : 'Likes' ?>
                                </span>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p><?php echo "Your friends haven't created any posts yet. :(";?></p>

            <?php endif; ?>

        </div>
    </main>

    <script src="../../scripts/navbar.js"></script>

</body>
</html>