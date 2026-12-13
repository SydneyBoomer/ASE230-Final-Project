
<?php

require_once "helper.php";
require_once __DIR__ . '/profileLogic/auth.php';

// Check if the user is logged in
requireLogin();

// Get the currently logged-in user
$user = currentUser();
$userId = $user['id'];

// Connect to database
$conn = connectDB();

$message = "";
$search = trim($_GET['search'] ?? "");

// Handle adding or removing friends
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $targetId = (int)($_POST['user_id'] ?? 0);
    $action = $_POST['action'] ?? "";

    // Prevent users from adding or removing themselves
    if ($targetId > 0 && $targetId !== $userId) {

        if ($action === "add") {

            // Check whether a friendship already exists in either direction
            $query = "SELECT friendship_id
                      FROM friendships
                      WHERE (requester_id = ? AND receiver_id = ?)
                         OR (requester_id = ? AND receiver_id = ?)";

            $stmt = $conn->prepare($query);
            $stmt->execute([$userId, $targetId, $targetId, $userId]);

            if (!$stmt->fetch()) {

                // Send a friend request
                $query = "INSERT INTO friendships (requester_id, receiver_id, status)
                          VALUES (?, ?, 'pending')";

                $stmt = $conn->prepare($query);
                $stmt->execute([$userId, $targetId]);

                $message = "Friend request sent!";

            } else {
                $message = "A friendship or request already exists.";
            }

        } elseif ($action === "remove") {

            // Remove the friendship, regardless of who originally requested it
            $query = "DELETE FROM friendships
                      WHERE status = 'accepted'
                      AND ((requester_id = ? AND receiver_id = ?)
                        OR (requester_id = ? AND receiver_id = ?))";

            $stmt = $conn->prepare($query);
            $stmt->execute([$userId, $targetId, $targetId, $userId]);

            $message = "Friend removed.";
        }
    }

    // Redirect to prevent the form from submitting again on refresh
    header("Location: friends.php?search=" . urlencode($search));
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
                  WHERE (f.requester_id = ? AND f.receiver_id = u.user_id)
                     OR (f.requester_id = u.user_id AND f.receiver_id = ?)
              )
              ORDER BY u.username";

    $stmt = $conn->prepare($query);
    $stmt->execute(["%" . $search . "%", $userId, $userId, $userId]);

    $searchResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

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
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr - Find Friends</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <?php include 'navbar.php'; ?>

    <main class="container">

        <h1>Find Friends</h1>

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

                                <form method="post" action="friends.php?search=<?= urlencode($search) ?>">
                                    <input type="hidden" name="user_id"
                                           value="<?= $result['user_id'] ?>">

                                    <input type="hidden" name="action" value="add">

                                    <button type="submit" class="btn">
                                        Add Friend
                                    </button>
                                </form>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <p>No users found.</p>

                    <?php endif; ?>

                </div>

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

                            <input type="hidden" name="action" value="remove">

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

    <script src="scripts/navbar.js"></script>

</body>
</html>
