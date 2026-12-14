<?php

require_once __DIR__ . '/../../authorization/helper.php';
require_once __DIR__ . '/../../authorization/auth.php';
require_once __DIR__ . '/../../authorization/tickets.php';

requireRole('admin');

$conn = connectDB();
$message = getFlash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedTicketId = $_POST['ticket_id'] ?? null;
    $ticketId = is_scalar($postedTicketId)
        ? filter_var($postedTicketId, FILTER_VALIDATE_INT)
        : false;
    $status = $_POST['status'] ?? '';

    if ($ticketId === false || $ticketId === null || $ticketId < 1) {
        http_response_code(400);
        exit('Invalid support request ID.');
    }

    if (!is_string($status) || !array_key_exists($status, SUPPORT_TICKET_STATUSES)) {
        http_response_code(400);
        exit('Invalid support request status.');
    }

    $stmt = $conn->prepare('SELECT ticket_id FROM support_tickets WHERE ticket_id = ?');
    $stmt->execute([$ticketId]);
    if (!$stmt->fetchColumn()) {
        http_response_code(404);
        exit('Support request not found.');
    }

    $stmt = $conn->prepare('UPDATE support_tickets SET status = ? WHERE ticket_id = ?');
    $stmt->execute([$status, $ticketId]);

    setFlash('Request #' . $ticketId . ' updated to ' . SUPPORT_TICKET_STATUSES[$status] . '.');
    header('Location: admin.php');
    exit;
}

$requestedStatus = $_GET['status'] ?? '';
$status = is_string($requestedStatus) && array_key_exists($requestedStatus, SUPPORT_TICKET_STATUSES)
    ? $requestedStatus
    : '';
$requestedCategory = $_GET['category'] ?? '';
$category = is_string($requestedCategory) && array_key_exists($requestedCategory, SUPPORT_TICKET_CATEGORIES)
    ? $requestedCategory
    : '';
$requestedQuery = $_GET['q'] ?? '';
$query = is_string($requestedQuery) ? trim($requestedQuery) : '';
$query = substr($query, 0, 100);

$conditions = [];
$parameters = [];

if ($status !== '') {
    $conditions[] = 't.status = ?';
    $parameters[] = $status;
}

if ($category !== '') {
    $conditions[] = 't.category = ?';
    $parameters[] = $category;
}

if ($query !== '') {
    $conditions[] = '(t.subject LIKE ? OR t.description LIKE ? OR u.username LIKE ? OR u.email LIKE ?)';
    $searchTerm = '%' . $query . '%';
    array_push($parameters, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
}

$where = $conditions === [] ? '' : 'WHERE ' . implode(' AND ', $conditions);
$stmt = $conn->prepare(
    "SELECT t.ticket_id, t.user_id, t.category, t.subject, t.description, t.status, t.created_at, t.updated_at,
            u.username, u.email
     FROM support_tickets t
     JOIN users u ON u.user_id = t.user_id
     $where
     ORDER BY FIELD(t.status, 'open', 'in_progress', 'resolved'), t.created_at DESC"
);
$stmt->execute($parameters);
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr - Support Inbox</title>
    <link rel="icon" type="image/x-icon" href="../../images/favicon.ico">
    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="container admin-page">
        <header class="admin-heading">
            <div>
                <p class="admin-kicker">Bogr Help Desk</p>
                <h1>Support inbox</h1>
                <p>Review community requests and keep each conversation moving.</p>
            </div>
            <span class="admin-ticket-count"><?= count($tickets) ?> requests</span>
        </header>

        <?php if ($message): ?>
            <p class="admin-notice" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <section class="admin-filters">
            <form method="get" action="admin.php" class="admin-filter-form">
                <div class="form-group">
                    <label class="form-label" for="q">Search requests</label>
                    <input
                        class="form-input"
                        type="search"
                        id="q"
                        name="q"
                        value="<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Subject, details, username, or email"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All statuses</option>
                        <?php foreach (SUPPORT_TICKET_STATUSES as $key => $label): ?>
                            <option value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $status === $key ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="category">Topic</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">All topics</option>
                        <?php foreach (SUPPORT_TICKET_CATEGORIES as $key => $label): ?>
                            <option value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $category === $key ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="admin-filter-actions">
                    <button class="btn btn-primary" type="submit">Filter</button>
                    <a href="admin.php">Clear</a>
                </div>
            </form>
        </section>

        <section class="admin-ticket-list" aria-label="Support requests">
            <?php if ($tickets === []): ?>
                <div class="admin-empty">
                    <h2>No requests found</h2>
                    <p>Try changing your filters, or check back when someone sends a request.</p>
                </div>
            <?php else: ?>
                <?php foreach ($tickets as $ticket): ?>
                    <?php
                    $categoryLabel = SUPPORT_TICKET_CATEGORIES[$ticket['category']]
                        ?? ucfirst(str_replace('_', ' ', $ticket['category']));
                    $statusLabel = SUPPORT_TICKET_STATUSES[$ticket['status']]
                        ?? ucfirst(str_replace('_', ' ', $ticket['status']));
                    ?>
                    <article class="admin-ticket">
                        <div class="admin-ticket-heading">
                            <div>
                                <p class="admin-ticket-id">Request #<?= (int)$ticket['ticket_id'] ?> · <?= htmlspecialchars($categoryLabel, ENT_QUOTES, 'UTF-8') ?></p>
                                <h2><?= htmlspecialchars($ticket['subject'], ENT_QUOTES, 'UTF-8') ?></h2>
                            </div>
                            <span class="ticket-status status-<?= htmlspecialchars($ticket['status'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>

                        <p class="admin-ticket-owner">
                            From <strong><?= htmlspecialchars($ticket['username'], ENT_QUOTES, 'UTF-8') ?></strong>
                            · <?= htmlspecialchars($ticket['email'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <p class="admin-ticket-description"><?= nl2br(htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <p class="admin-ticket-date">
                            Submitted <?= date('M j, Y \a\t g:i a', strtotime($ticket['created_at'])) ?>
                            · Updated <?= date('M j, Y \a\t g:i a', strtotime($ticket['updated_at'])) ?>
                        </p>

                        <form method="post" action="admin.php" class="admin-status-form">
                            <input type="hidden" name="ticket_id" value="<?= (int)$ticket['ticket_id'] ?>">
                            <label class="form-label" for="status-<?= (int)$ticket['ticket_id'] ?>">Update status</label>
                            <select
                                class="form-select"
                                id="status-<?= (int)$ticket['ticket_id'] ?>"
                                name="status"
                            >
                                <?php foreach (SUPPORT_TICKET_STATUSES as $key => $label): ?>
                                    <option value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= $ticket['status'] === $key ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-secondary" type="submit">Save status</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <script src="../../scripts/navbar.js"></script>
</body>
</html>
