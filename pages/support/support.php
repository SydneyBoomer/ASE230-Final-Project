<?php

require_once __DIR__ . '/../../authorization/helper.php';
require_once __DIR__ . '/../../authorization/auth.php';
require_once __DIR__ . '/../../authorization/tickets.php';

requireLogin();

$user = currentUser();
$userId = (int)$user['id'];
$conn = connectDB();
$message = getFlash();
$errors = [];
$values = [
    'category' => '',
    'subject' => '',
    'description' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $value) {
        $postedValue = $_POST[$field] ?? '';
        $values[$field] = is_string($postedValue) ? trim($postedValue) : '';
    }

    if (!array_key_exists($values['category'], SUPPORT_TICKET_CATEGORIES)) {
        $errors[] = 'Choose a support topic.';
    }

    if ($values['subject'] === '' || strlen($values['subject']) > 120) {
        $errors[] = 'Add a subject with no more than 120 characters.';
    }

    $descriptionLength = strlen($values['description']);
    if ($descriptionLength < 20 || $descriptionLength > 5000) {
        $errors[] = 'Describe the issue in 20 to 5,000 characters.';
    }

    if ($errors === []) {
        $stmt = $conn->prepare(
            'INSERT INTO support_tickets (user_id, category, subject, description)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $values['category'],
            $values['subject'],
            $values['description']
        ]);

        setFlash('Your support request has been sent.');
        header('Location: support.php');
        exit;
    }
}

$stmt = $conn->prepare(
    'SELECT ticket_id, category, subject, description, status, created_at, updated_at
     FROM support_tickets
     WHERE user_id = ?
     ORDER BY created_at DESC'
);
$stmt->execute([$userId]);
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bogr - Support</title>
    <link rel="icon" type="image/x-icon" href="../../images/favicon.ico">
    <link rel="stylesheet" href="../../css/global.css">
    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="support.css">
</head>
<body>
    <?php require_once __DIR__ . '/../../navbar.php'; ?>

    <main class="container support-page">
        <header class="support-heading">
            <h1>Need a hand with your blog?</h1>
            <p>Tell us what’s going on and the Bogr team will take a look.</p>
        </header>

        <?php if ($message): ?>
            <p class="support-notice" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($errors !== []): ?>
            <div class="support-errors" role="alert">
                <strong>Please check your request:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="support-columns">
            <section class="card support-form-card">
                <p class="support-kicker">Send a request</p>
                <h2>What can we help with?</h2>
                <p class="support-muted">Pick the closest topic and give us enough detail to investigate.</p>

                <form method="post" action="support.php">
                    <div class="form-group">
                        <label class="form-label" for="category">Support topic</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Choose a topic</option>
                            <?php foreach (SUPPORT_TICKET_CATEGORIES as $key => $label): ?>
                                <option value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= $values['category'] === $key ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="subject">Subject</label>
                        <input
                            class="form-input"
                            type="text"
                            id="subject"
                            name="subject"
                            maxlength="120"
                            value="<?= htmlspecialchars($values['subject'], ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="A short summary of the issue"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="description">Details</label>
                        <textarea
                            class="form-textarea"
                            id="description"
                            name="description"
                            minlength="20"
                            maxlength="5000"
                            placeholder="What happened? What did you expect to happen?"
                            required
                        ><?= htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <button class="btn btn-primary" type="submit">Send to Bogr Support</button>
                </form>
            </section>

            <section class="support-history">
                <div class="support-section-heading">
                    <div>
                        <p class="support-kicker">Your inbox</p>
                        <h2>Your requests</h2>
                    </div>
                    <span class="support-count"><?= count($tickets) ?></span>
                </div>

                <?php if ($tickets === []): ?>
                    <div class="support-empty">
                        <h3>No requests yet</h3>
                        <p>When you contact support, your requests and their status will show up here.</p>
                    </div>
                <?php else: ?>
                    <div class="support-ticket-list">
                        <?php foreach ($tickets as $ticket): ?>
                            <?php
                            $categoryLabel = SUPPORT_TICKET_CATEGORIES[$ticket['category']]
                                ?? ucfirst(str_replace('_', ' ', $ticket['category']));
                            $statusLabel = SUPPORT_TICKET_STATUSES[$ticket['status']]
                                ?? ucfirst(str_replace('_', ' ', $ticket['status']));
                            ?>
                            <article class="support-ticket">
                                <div class="support-ticket-topline">
                                    <span class="support-ticket-id">Request #<?= (int)$ticket['ticket_id'] ?></span>
                                    <span class="ticket-status status-<?= htmlspecialchars($ticket['status'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </div>
                                <h3><?= htmlspecialchars($ticket['subject'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p class="support-ticket-category"><?= htmlspecialchars($categoryLabel, ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="support-ticket-description"><?= nl2br(htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                                <time datetime="<?= htmlspecialchars($ticket['created_at'], ENT_QUOTES, 'UTF-8') ?>">
                                    Sent <?= date('M j, Y', strtotime($ticket['created_at'])) ?>
                                </time>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <script src="../../scripts/navbar.js"></script>
</body>
</html>
