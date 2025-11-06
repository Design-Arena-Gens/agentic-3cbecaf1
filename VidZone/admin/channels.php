<?php
require_once __DIR__ . '/common/config.php';

$db = vidzone_db();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $channelId = (int) $_POST['delete_id'];
    $stmt = $db->prepare('DELETE FROM channels WHERE id = ?');
    $stmt->bind_param('i', $channelId);
    if ($stmt->execute()) {
        $success = 'Channel removed.';
    } else {
        $error = 'Could not delete channel.';
    }
    $stmt->close();
}

$channels = $db->query('SELECT c.id, c.title, c.description, c.created_at, u.name AS owner FROM channels c LEFT JOIN users u ON c.owner_id = u.id ORDER BY c.created_at DESC')->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Manage channels';
include __DIR__ . '/common/header.php';
?>
<section class="space-y-4">
    <?php if ($error): ?>
        <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
    <?php elseif ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($success); ?></div>
    <?php endif; ?>
    <div class="grid gap-4 md:grid-cols-2">
        <?php foreach ($channels as $channel): ?>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3 hover:border-indigo-500/40 transition">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="font-semibold text-white"><?php echo sanitize($channel['title']); ?></p>
                        <p class="text-xs text-slate-500">Owner: <?php echo sanitize($channel['owner'] ?? 'Unknown'); ?></p>
                    </div>
                    <form method="post">
                        <input type="hidden" name="delete_id" value="<?php echo (int) $channel['id']; ?>">
                        <button type="submit" class="text-rose-300 hover:text-rose-200 text-xs uppercase tracking-wide">Delete</button>
                    </form>
                </div>
                <p class="text-sm text-slate-300 line-clamp-3"><?php echo sanitize($channel['description'] ?? 'No description.'); ?></p>
                <div class="text-xs text-slate-500">Created <?php echo date('M j, Y', strtotime($channel['created_at'])); ?></div>
            </div>
        <?php endforeach; ?>
        <?php if (!$channels): ?>
            <div class="col-span-full text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">No channels found.</div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
