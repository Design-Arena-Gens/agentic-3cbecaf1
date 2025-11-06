<?php
require_once __DIR__ . '/common/config.php';

$db = vidzone_db();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $commentId = (int) $_POST['delete_id'];
    $stmt = $db->prepare('DELETE FROM comments WHERE id = ?');
    $stmt->bind_param('i', $commentId);
    if ($stmt->execute()) {
        $success = 'Comment deleted.';
    } else {
        $error = 'Could not delete comment.';
    }
    $stmt->close();
}

$comments = $db->query('SELECT cm.id, cm.content, cm.created_at, u.name AS user_name, v.title AS video_title FROM comments cm LEFT JOIN users u ON cm.user_id = u.id LEFT JOIN videos v ON cm.video_id = v.id ORDER BY cm.created_at DESC LIMIT 100')->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Manage comments';
include __DIR__ . '/common/header.php';
?>
<section class="space-y-4">
    <?php if ($error): ?>
        <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
    <?php elseif ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($success); ?></div>
    <?php endif; ?>
    <div class="space-y-4">
        <?php foreach ($comments as $comment): ?>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-3">
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span class="text-slate-300">By <?php echo sanitize($comment['user_name'] ?? 'Viewer'); ?> on <?php echo sanitize($comment['video_title'] ?? 'Unknown video'); ?></span>
                    <span><?php echo date('M j, Y g:i A', strtotime($comment['created_at'])); ?></span>
                </div>
                <p class="text-sm text-slate-200 leading-6"><?php echo nl2br(sanitize($comment['content'])); ?></p>
                <form method="post" class="text-right">
                    <input type="hidden" name="delete_id" value="<?php echo (int) $comment['id']; ?>">
                    <button type="submit" class="text-xs uppercase tracking-wide text-rose-300 hover:text-rose-200">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
        <?php if (!$comments): ?>
            <div class="text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">No comments yet.</div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
