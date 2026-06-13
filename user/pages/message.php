<?php
require_once __DIR__ . '/../includes/config.php';
require_user();
$userId = $_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiver = (int)($_POST['to_user_id'] ?? 0);
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (!$receiver || !$subject || !$message) {
        $error = 'Please complete all fields before sending your message.';
    } elseif ($receiver === $userId) {
        $error = 'You cannot send a message to yourself.';
    } else {
        query('INSERT INTO messages (from_user_id, to_user_id, subject, message) VALUES (' . $userId . ', ' . $receiver . ', "' . escape($subject) . '", "' . escape($message) . '")');
        flash_message('Message sent successfully.');
        redirect('message.php?to=' . $receiver);
    }
}

$users = fetch_all(query('SELECT id, name FROM users WHERE id != ' . $userId . ' ORDER BY name'));
$selectedUser = (int)($_GET['to'] ?? 0);
$conversations = fetch_all(query(
    'SELECT u.id AS user_id, u.name, lm.subject, lm.message, lm.created_at FROM users u
     JOIN (
         SELECT CASE WHEN from_user_id = ' . $userId . ' THEN to_user_id ELSE from_user_id END AS other_user_id,
                MAX(created_at) AS created_at
         FROM messages
         WHERE from_user_id = ' . $userId . ' OR to_user_id = ' . $userId . '
         GROUP BY other_user_id
     ) latest ON u.id = latest.other_user_id
     JOIN messages lm ON ((lm.from_user_id = ' . $userId . ' AND lm.to_user_id = u.id) OR (lm.from_user_id = u.id AND lm.to_user_id = ' . $userId . '))
         AND lm.created_at = latest.created_at
     ORDER BY latest.created_at DESC'
));

$conversationMessages = [];
$conversationUser = null;
if ($selectedUser) {
    $conversationUser = fetch_one(query('SELECT id, name FROM users WHERE id = ' . $selectedUser . ' LIMIT 1'));
    if ($conversationUser) {
        $conversationMessages = fetch_all(query(
            'SELECT m.*, ufrom.name AS from_name, uto.name AS to_name FROM messages m
             LEFT JOIN users ufrom ON m.from_user_id = ufrom.id
             LEFT JOIN users uto ON m.to_user_id = uto.id
             WHERE (m.from_user_id = ' . $userId . ' AND m.to_user_id = ' . $selectedUser . ') OR (m.from_user_id = ' . $selectedUser . ' AND m.to_user_id = ' . $userId . ')
             ORDER BY m.created_at ASC'
        ));
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1><i class="fas fa-envelope me-2"></i>Messages</h1>
    <p>Send and receive messages with other users in one place.</p>
</div>

<div class="card table-wrap">
    <h2>Conversations</h2>
    <?php if (!$conversations): ?>
        <p>You don&#39;t have any conversations yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>With</th>
                    <th>Latest message</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($conversations as $conversation): ?>
                    <tr>
                        <td><?php echo sanitize($conversation['name']); ?></td>
                        <td><?php echo sanitize($conversation['subject']); ?></td>
                        <td><?php echo sanitize($conversation['created_at']); ?></td>
                        <td><a class="action-link" href="message.php?to=<?php echo (int)$conversation['user_id']; ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="card">
    <?php if ($error): ?>
        <div class="flash-message"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    <form action="message.php" method="post" class="form-grid">
        <label>Send to</label>
        <select name="to_user_id" required>
            <option value="">Select a user</option>
            <?php foreach ($users as $user): ?>
                <option value="<?php echo (int)$user['id']; ?>" <?php echo $selectedUser === (int)$user['id'] ? 'selected' : ''; ?>><?php echo sanitize($user['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <label>Subject</label>
        <input type="text" name="subject" required>
        <label>Message</label>
        <textarea name="message" required></textarea>
        <button class="button button-secondary"><i class="fas fa-paper-plane me-2"></i>Send message</button>
    </form>
</div>

<?php if ($conversationUser): ?>
    <div class="card table-wrap">
        <h2>Conversation with <?php echo sanitize($conversationUser['name']); ?></h2>
        <?php if (!$conversationMessages): ?>
            <p>No messages yet. Send the first message below.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>From</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($conversationMessages as $message): ?>
                        <tr>
                            <td><?php echo sanitize($message['from_name']); ?></td>
                            <td><?php echo sanitize($message['message']); ?></td>
                            <td><?php echo sanitize($message['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php';
