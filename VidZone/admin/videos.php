<?php
require_once __DIR__ . '/common/config.php';

$db = vidzone_db();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $videoId = (int) $_POST['delete_id'];
    $stmt = $db->prepare('DELETE FROM videos WHERE id = ?');
    $stmt->bind_param('i', $videoId);
    if ($stmt->execute()) {
        $success = 'Video removed.';
    } else {
        $error = 'Could not delete video.';
    }
    $stmt->close();
}

$videos = $db->query('SELECT v.id, v.title, v.views, v.created_at, c.title AS channel FROM videos v LEFT JOIN channels c ON v.channel_id = c.id ORDER BY v.created_at DESC')->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Manage videos';
include __DIR__ . '/common/header.php';
?>
<section class="space-y-4">
    <?php if ($error): ?>
        <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
    <?php elseif ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($success); ?></div>
    <?php endif; ?>
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-900/80 text-slate-400 uppercase text-xs tracking-wide">
            <tr>
                <th class="px-4 py-3 text-left">Title</th>
                <th class="px-4 py-3 text-left">Channel</th>
                <th class="px-4 py-3 text-left">Views</th>
                <th class="px-4 py-3 text-left">Published</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/60 text-slate-200">
            <?php foreach ($videos as $video): ?>
                <tr class="hover:bg-slate-900/60 transition">
                    <td class="px-4 py-3"><?php echo sanitize($video['title']); ?></td>
                    <td class="px-4 py-3 text-xs text-slate-400"><?php echo sanitize($video['channel'] ?? 'Unknown'); ?></td>
                    <td class="px-4 py-3"><?php echo (int) $video['views']; ?></td>
                    <td class="px-4 py-3 text-xs text-slate-500"><?php echo date('M j, Y', strtotime($video['created_at'])); ?></td>
                    <td class="px-4 py-3 text-right">
                        <form method="post" class="inline-block">
                            <input type="hidden" name="delete_id" value="<?php echo (int) $video['id']; ?>">
                            <button type="submit" class="text-rose-300 hover:text-rose-200 text-xs uppercase tracking-wide">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$videos): ?>
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500 text-sm">No videos found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
