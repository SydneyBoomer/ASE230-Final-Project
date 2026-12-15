<?php

require_once __DIR__ . '/../../authorization/helper.php';
require_once __DIR__ . '/../../authorization/auth.php';

// Check if the user is logged in
requireLogin();

// Get the currently logged-in user
$user = currentUser();

$userId = $user['id'];

/**
 * structure for real feed
 * select all from posts where any of the user_id's match the any the
 * current user is friends with
 */

$conn = connectDB();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'])) {
    likePosts($conn, $userId, $_POST['post_id']);
    header("Location: feed.php");
    exit;
}

/*this will get triggered when the like post button is*/
function likePosts($conn, $userId, $postId){
    //has the user already liked the post
    $checkQ = "SELECT like_id FROM likes WHERE post_id = ? AND user_id = ?";
    $checkS = $conn->prepare($checkQ);
    $checkS->execute([$postId, $userId]);
    $existingLike = $checkS->fetch(PDO::FETCH_ASSOC);

    if ($existingLike){
        //if the post is already liked, remove it
        $deleteLikeQ = "DELETE FROM likes WHERE like_id = ?";
        $deleteLikeS = $conn->prepare($deleteLikeQ);
        $deleteLikeS->execute([$existingLike['like_id']]);
    }
    else{
        //not liked yet, add a like
        $addLikeQ = "INSERT INTO likes (post_id, user_id) VALUES (?, ?)";
        $addLikeS = $conn->prepare($addLikeQ);
        $addLikeS->execute([$postId, $userId]);
    }

}


$query = "SELECT 
        p.post_id,
        p.user_id,
        p.title,
        p.content,
        p.image_path,
        p.created_at,
        u.username,
        (SELECT COUNT(*)
            FROM likes l
            WHERE l.post_id = p.post_id) AS like_count
        FROM posts p
        JOIN users u ON u.user_id = p.user_id
        WHERE p.user_id IN (
            SELECT receiver_id FROM friendships
            WHERE requester_id = ? AND status = 'accepted'
            UNION
            SELECT requester_id FROM friendships
            WHERE receiver_id = ? AND status = 'accepted'
        )
        ORDER BY p.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute([$userId, $userId]);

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
    <link rel="stylesheet" href="feed.css?v=2">
</head>

<body>

    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="container">
        <h1>Your Feed</h1>
        <h3>Step into your friends' Bogs</h3>

        <div class="feed-posts">

            <?php if (count($posts) > 0): ?>

                <?php foreach ($posts as $post): ?>

                    <div class="post feed-post">

                        <div class="post-header">
                            <div>
                                <span class="post-user">
                                    <?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?>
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
                                    <form method="post" class="post-likes">
                                        <input type="hidden" name="post_id" value="<?= $post['post_id'] ?>">
                                        <button type="submit" name="like">
                                        ♥ <?= $post['like_count'] ?>
                                        <?= $post['like_count'] == 1 ? 'Like' : 'Likes' ?>
                                        </button>
                                    </form>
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