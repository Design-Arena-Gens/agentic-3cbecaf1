<?php
require_once __DIR__ . '/common/config.php';

$db = vidzone_db();
$stats = [
    'users' => (int) $db->query('SELECT COUNT(*) AS total FROM users')->fetch_assoc()['total'],
    'channels' => (int) $db->query('SELECT COUNT(*) AS total FROM channels')->fetch_assoc()['total'],
    'videos' => (int) $db->query('SELECT COUNT(*) AS total FROM videos')->fetch_assoc()['total'],
    'comments' => (int) $db->query('SELECT COUNT(*) AS total FROM comments')->fetch_assoc()['total'],
];
$recentUsers = $db->query('SELECT name, email, created_at FROM users ORDER BY created_at DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);
$recentVideos = $db->query('SELECT title, created_at FROM videos ORDER BY created_at DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/common/header.php';
?>
<section class="space-y-6">
    <div class="grid md:grid-cols-4 gap-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
            <p class="text-xs text-slate-500 uppercase tracking-wide">Users</p>
            <p class="text-2xl font-semibold text-white"><?php echo $stats['users']; ?></p>
            <p class="text-xs text-slate-500">Registered members</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
            <p class="text-xs text-slate-500 uppercase tracking-wide">Channels</p>
            <p class="text-2xl font-semibold text-white"><?php echo $stats['channels']; ?></p>
            <p class="text-xs text-slate-500">Creator hubs</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
            <p class="text-xs text-slate-500 uppercase tracking-wide">Videos</p>
            <p class="text-2xl font-semibold text-white"><?php echo $stats['videos']; ?></p>
            <p class="text-xs text-slate-500">Published content</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
            <p class="text-xs text-slate-500 uppercase tracking-wide">Comments</p>
            <p class="text-2xl font-semibold text-white"><?php echo $stats['comments']; ?></p>
            <p class="text-xs text-slate-500">Community replies</p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-4">
            <h2 class="text-sm font-semibold text-white">Recent users</h2>
            <div class="space-y-3">
                <?php foreach ($recentUsers as $member): ?>
                    <div class="flex items-center justify-between text-xs text-slate-400">
                        <div>
                            <p class="text-sm text-white"><?php echo sanitize($member['name']); ?></p>
                            <p><?php echo sanitize($member['email']); ?></p>
                        </div>
                        <span><?php echo date('M j', strtotime($member['created_at'])); ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (!$recentUsers): ?>
                    <p class="text-xs text-slate-500">No users yet.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-4">
            <h2 class="text-sm font-semibold text-white">Recent videos</h2>
            <div class="space-y-3">
                <?php foreach ($recentVideos as $item): ?>
                    <div class="flex items-center justify-between text-xs text-slate-400">
                        <p class="text-sm text-white line-clamp-1"><?php echo sanitize($item['title']); ?></p>
                        <span><?php echo date('M j', strtotime($item['created_at'])); ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (!$recentVideos): ?>
                    <p class="text-xs text-slate-500">No videos yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
