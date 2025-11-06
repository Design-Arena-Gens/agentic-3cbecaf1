<?php
require_once __DIR__ . '/common/functions.php';
require_auth();

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    mark_notifications_read($user['id']);
    redirect_with_message('notifications.php', 'Notifications cleared.');
}

$notifications = fetch_notifications($user['id']);
$pageTitle = 'Notifications - VidZone';
include __DIR__ . '/common/header.php';
?>
<section class="max-w-4xl mx-auto px-4 py-10 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Notifications</h1>
        <form method="post">
            <input type="hidden" name="mark_read" value="1">
            <button type="submit" class="text-sm text-indigo-400 hover:text-indigo-300">Mark all as read</button>
        </form>
    </div>
    <div class="space-y-4">
        <?php foreach ($notifications as $note): ?>
            <div class="bg-slate-900/60 border <?php echo $note['is_read'] ? 'border-slate-800' : 'border-indigo-500/40'; ?> rounded-2xl p-4 space-y-2">
                <p class="text-sm text-slate-200"><?php echo sanitize($note['message']); ?></p>
                <p class="text-xs text-slate-500"><?php echo date('M j, Y g:i A', strtotime($note['created_at'])); ?></p>
            </div>
        <?php endforeach; ?>
        <?php if (!$notifications): ?>
            <div class="text-center text-sm text-slate-500 border border-dashed border-slate-700 rounded-2xl px-4 py-10">No notifications yet.</div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
