
<?php

require_once __DIR__ . '/../../authorization/helper.php';
require_once __DIR__ . '/../../authorization/auth.php';

// Check if the user is logged in
requireLogin();

// Get the currently logged-in user
$user = currentUser();
$userId = (int)$user['id'];

// Connect to database
$conn = connectDB();

$search = trim($_GET['search'] ?? "");
$message = getFlash();

// Handle friend actions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $targetId = (int)($_POST['user_id'] ?? 0);
    $action = $_POST['action'] ?? "";
    $search = trim($_POST['search'] ?? "");

    if ($targetId > 0 && $targetId !== $userId) {

        // Send a friend request
        if ($action === "add") {

            // Check whether a friendship already exists
            $query = "SELECT friendship_id, status
                      FROM friendships
                      WHERE (requester_id = ? AND receiver_id = ?)
                         OR (requester_id = ? AND receiver_id = ?)";

            $stmt = $conn->prepare($query);
            $stmt->execute([$userId, $targetId, $targetId, $userId]);

            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$existing) {

                $query = "INSERT INTO friendships
                          (requester_id, receiver_id, status)
                          VALUES (?, ?, 'pending')";

                $stmt = $conn->prepare($query);
                $stmt->execute([$userId, $targetId]);

                setFlash("Friend request sent!");

            } elseif ($existing['status'] === 'rejected') {

                // Allow a new request after a previous rejection
                $query = "UPDATE friendships
                          SET requester_id = ?,
                              receiver_id = ?,
                              status = 'pending'
                          WHERE friendship_id = ?";

                $stmt = $conn->prepare($query);
                $stmt->execute([
                    $userId,
                    $targetId,
                    $existing['friendship_id']
                ]);

                setFlash("Friend request sent again!");

            } else {
                setFlash("A friend request or friendship already exists.");
            }
        }

        // Accept an incoming friend request
        elseif ($action === "accept") {

            $query = "UPDATE friendships
                      SET status = 'accepted'
                      WHERE requester_id = ?
                      AND receiver_id = ?
                      AND status = 'pending'";

            $stmt = $conn->prepare($query);
            $stmt->execute([$targetId, $userId]);

            if ($stmt->rowCount() > 0) {
                setFlash("Friend request accepted!");
            } else {
                setFlash("That friend request could not be found.");
            }
        }

        // Reject an incoming friend request
        elseif ($action === "reject") {

            $query = "UPDATE friendships
                      SET status = 'rejected'
                      WHERE requester_id = ?
                      AND receiver_id = ?
                      AND status = 'pending'";

            $stmt = $conn->prepare($query);
            $stmt->execute([$targetId, $userId]);

            if ($stmt->rowCount() > 0) {
                setFlash("Friend request rejected.");
            } else {
                setFlash("That friend request could not be found.");
            }
        }

        // Remove an existing friend
        elseif ($action === "remove") {

            $query = "DELETE FROM friendships
                      WHERE status = 'accepted'
                      AND ((requester_id = ? AND receiver_id = ?)
                        OR (requester_id = ? AND receiver_id = ?))";

            $stmt = $conn->prepare($query);
            $stmt->execute([$userId, $targetId, $targetId, $userId]);

            if ($stmt->rowCount() > 0) {
                setFlash("Friend removed.");
            }
        }
    }

    // Refresh the page after submitting a form
    $redirect = "friends.php";

    if ($search !== "") {
        $redirect .= "?search=" . urlencode($search);
    }

    header("Location: " . $redirect);
    exit;
}

// Search for users
$searchResults = [];

if ($search !== "") {

    $query = "SELECT u.user_id, u.username
              FROM users u
              WHERE u.username LIKE ?
              AND u.user_id != ?
              AND NOT EXISTS (
                  SELECT 1
                  FROM friendships f
                  WHERE (
                      (f.requester_id = ? AND f.receiver_id = u.user_id)
                      OR
                      (f.requester_id = u.user_id AND f.receiver_id = ?)
                  )
                  AND f.status IN ('pending', 'accepted')
              )
              ORDER BY u.username";

    $stmt = $conn->prepare($query);
    $stmt->execute([
        "%" . $search . "%",
        $userId,
        $userId,
        $userId
    ]);

    $searchResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get incoming friend requests
$query = "SELECT
            u.user_id,
            u.username AS requester_username,
            f.created_at
          FROM friendships f
          JOIN users u ON u.user_id = f.requester_id
          WHERE f.receiver_id = ?
          AND f.status = 'pending'
          ORDER BY f.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->execute([$userId]);

$incomingRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get current friends
$query = "SELECT u.user_id, u.username
          FROM friendships f
          JOIN users u
            ON u.user_id = CASE
                WHEN f.requester_id = ? THEN f.receiver_id
                ELSE f.requester_id
            END
          WHERE (f.requester_id = ? OR f.receiver_id = ?)
          AND f.status = 'accepted'
          ORDER BY u.username";

$stmt = $conn->prepare($query);
$stmt->execute([$userId, $userId, $userId]);

$friends = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr - Find Friends</title>
    <link rel="icon" type="image/x-icon" href="../../images/favicon.ico">
    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="friends.css">
</head>

<body>

    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="container">

        <h1>Find Friends</h1>
        <h3>Search for Friends to Grow Your Bog</h3>

        <?php if ($message): ?>
            <p class="friend-message">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <!-- Search for users -->
        <section class="friend-search">

            <h2>Search for Users</h2>

            <form method="get" action="friends.php" class="friend-search-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Search by username..."
                    value="<?= htmlspecialchars($search) ?>"
                    class="form-input"
                >

                <button type="submit" class="btn">Search</button>

            </form>

            <?php if ($search !== ""): ?>

                <div class="search-results">

                    <h3>Search Results</h3>

                    <?php if (count($searchResults) > 0): ?>

                        <?php foreach ($searchResults as $result): ?>

                            <div class="friend-item">

                                <span>
                                    <?= htmlspecialchars($result['username']) ?>
                                </span>

                                <form method="post" action="friends.php">

                                    <input type="hidden" name="user_id"
                                           value="<?= $result['user_id'] ?>">

                                    <input type="hidden" name="action"
                                           value="add">

                                    <input type="hidden" name="search"
                                           value="<?= htmlspecialchars($search) ?>">

                                    <button type="submit" class="btn">
                                        Add Friend
                                    </button>

                                </form>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <p>No available users found.</p>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

        </section>
 
        <!-- Incoming friend requests -->
        <section class="incoming-requests">

            <h2>Incoming Friend Requests</h2>

            <?php if (count($incomingRequests) > 0): ?>

                <?php foreach ($incomingRequests as $request): ?>

                    <div class="friend-item">

                        <span class="friend-request-name">
                            <?= htmlspecialchars($request['requester_username']) ?>
                        </span>

                        <div class="friend-actions">

                            <form method="post" action="friends.php">
                                <input type="hidden" name="user_id"
                                    value="<?= $request['user_id'] ?>">
                                <input type="hidden" name="action"
                                    value="accept">

                                <button type="submit" class="btn">
                                    Accept
                                </button>
                            </form>

                            <form method="post" action="friends.php">
                                <input type="hidden" name="user_id"
                                    value="<?= $request['user_id'] ?>">
                                <input type="hidden" name="action"
                                    value="reject">

                                <button type="submit" class="btn btn-danger">
                                    Reject
                                </button>
                            </form>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>You don't have any incoming friend requests.</p>

            <?php endif; ?>

        </section>



        <!-- Current friends -->
        <section class="current-friends">

            <h2>Your Friends</h2>

            <?php if (count($friends) > 0): ?>

                <?php foreach ($friends as $friend): ?>

                    <div class="friend-item">

                        <span>
                            <?= htmlspecialchars($friend['username']) ?>
                        </span>

                        <form method="post" action="friends.php">

                            <input type="hidden" name="user_id"
                                   value="<?= $friend['user_id'] ?>">

                            <input type="hidden" name="action"
                                   value="remove">

                            <button type="submit" class="btn btn-danger">
                                Remove Friend
                            </button>

                        </form>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>You don't have any friends yet.</p>

            <?php endif; ?>

        </section>

    </main>

    <script src="../../scripts/navbar.js"></script>

</body>
</html>
