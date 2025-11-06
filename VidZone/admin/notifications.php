<?php
require_once __DIR__ . '/common/config.php';

$db = vidzone_db();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_notification'])) {
    $userId = (int) ($_POST['user_id'] ?? 0);
    $message = sanitize($_POST['message'] ?? '');
    if (!$userId || !$message) {
        $error = 'Select a user and provide a message.';
    } else {
        $stmt = $db->prepare('INSERT INTO notifications (user_id, message) VALUES (?, ?)');
        $stmt->bind_param('is', $userId, $message);
        if ($stmt->execute()) {
            $success = 'Notification sent.';
        } else {
            $error = 'Could not send notification.';
        }
        $stmt->close();
    }
}

$users = $db->query('SELECT id, name, email FROM users ORDER BY name')->fetch_all(MYSQLI_ASSOC);
$notifications = $db->query('SELECT n.id, n.message, n.created_at, u.name FROM notifications n LEFT JOIN users u ON n.user_id = u.id ORDER BY n.created_at DESC LIMIT 50')->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Manage notifications';
include __DIR__ . '/common/header.php';
?>
<section class="space-y-6">
    <?php if ($error): ?>
        <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
    <?php elseif ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($success); ?></div>
    <?php endif; ?>

    <form method="post" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
        <h2 class="text-sm font-semibold text-white">Send notification</h2>
        <input type="hidden" name="create_notification" value="1">
        <div class="grid md:grid-cols-2 gap-4">
            <div class="space-y-2 text-sm">
                <label class="text-slate-400">Recipient</label>
                <select name="user_id" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Select user</option>
                    <?php foreach ($users as $member): ?>
                        <option value="<?php echo (int) $member['id']; ?>"><?php echo sanitize($member['name']); ?> (<?php echo sanitize($member['email']); ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="space-y-2 text-sm md:col-span-2">
                <label class="text-slate-400">Message</label>
                <textarea name="message" rows="3" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Your message"></textarea>
            </div>
        </div>
        <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 transition px-4 py-2 rounded-full text-white text-sm font-medium">
            <i class="fa-solid fa-paper-plane"></i> Send
        </button>
    </form>

    <div class="space-y-4">
        <?php foreach ($notifications as $note): ?>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span class="text-slate-300">To <?php echo sanitize($note['name'] ?? 'User'); ?></span>
                    <span><?php echo date('M j, Y g:i A', strtotime($note['created_at'])); ?></span>
                </div>
                <p class="text-sm text-slate-200"><?php echo sanitize($note['message']); ?></p>
            </div>
        <?php endforeach; ?>
        <?php if (!$notifications): ?>
            <div class="text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">No notifications sent yet.</div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
