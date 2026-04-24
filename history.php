<?php
require_once 'config/db.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM chat_history ORDER BY created_at DESC");
$chats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="history-header">
    <div>
        <div class="hero-tag">Saved Conversations</div>
        <h1>Chat History</h1>
        <p>Review previous questions, AI responses, and selected study modes.</p>
    </div>

    <div class="history-actions">
        <a href="index.php" class="link-btn">Back to Assistant</a>
        <a href="clear_history.php" class="danger-link" onclick="return confirm('Clear all chat history?')">Clear History</a>
    </div>
</section>

<section class="history-list">
    <?php if (count($chats) > 0): ?>
        <?php foreach ($chats as $chat): ?>
            <article class="history-card">
                <div class="history-top">
                    <span class="mode-chip"><?= htmlspecialchars($chat["mode"]); ?></span>
                    <span class="date-text"><?= htmlspecialchars($chat["created_at"]); ?></span>
                </div>

                <div class="history-block user-block">
                    <h3>Your Question</h3>
                    <p><?= nl2br(htmlspecialchars($chat["user_message"])); ?></p>
                </div>

                <div class="history-block ai-block">
                    <h3>AI Response</h3>
                    <p><?= nl2br(htmlspecialchars($chat["ai_response"])); ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <h2>No chat history yet</h2>
            <p>Start using the assistant and your conversations will appear here.</p>
            <a href="index.php" class="link-btn">Start Chatting</a>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>