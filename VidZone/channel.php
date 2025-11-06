<?php
require_once __DIR__ . '/common/functions.php';

$channelId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$channelId) {
    header('Location: explore.php?type=channels');
    exit;
}

$channel = fetch_channel($channelId);
if (!$channel) {
    header('Location: explore.php?type=channels');
    exit;
}

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    toggle_subscription($user['id'], $channelId);
    redirect_with_message('channel.php?id=' . $channelId, 'Subscription updated.');
}

$videos = fetch_channel_videos($channelId);
$pageTitle = sanitize($channel['title']) . ' - Channel';
include __DIR__ . '/common/header.php';
$isSubscribed = $user ? is_subscribed($user['id'], $channelId) : false;
?>
<section class="max-w-6xl mx-auto px-4 py-10 space-y-8">
    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 space-y-6 shadow-xl">
        <div class="flex flex-col sm:flex-row gap-6 sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <span class="w-16 h-16 rounded-full bg-indigo-500/10 flex items-center justify-center text-indigo-400 text-2xl">
                    <i class="fa-solid fa-signal"></i>
                </span>
                <div>
                    <h1 class="text-2xl font-semibold"><?php echo sanitize($channel['title']); ?></h1>
                    <p class="text-sm text-slate-400">Creator: <?php echo sanitize($channel['owner_name'] ?? 'Unknown'); ?> • Joined <?php echo date('M Y', strtotime($channel['created_at'])); ?></p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <?php if ($user): ?>
                    <form method="post">
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center gap-2 <?php echo $isSubscribed ? 'bg-slate-900 border border-slate-700' : 'bg-indigo-600'; ?> hover:bg-indigo-500 transition px-6 py-2 rounded-full text-white text-sm font-medium">
                            <i class="fa-solid <?php echo $isSubscribed ? 'fa-bell-slash' : 'fa-bell'; ?>"></i>
                            <?php echo $isSubscribed ? 'Subscribed' : 'Subscribe'; ?>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="login.php" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 transition px-6 py-2 rounded-full text-white text-sm font-medium">
                        <i class="fa-solid fa-right-to-bracket"></i> Sign in to subscribe
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <p class="text-sm text-slate-300 leading-6"><?php echo nl2br(sanitize($channel['description'] ?? 'No channel description yet.')); ?></p>
    </div>

    <div class="space-y-4">
        <h2 class="text-lg font-semibold">Uploads</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($videos as $video): ?>
                <a href="watch.php?id=<?php echo (int) $video['id']; ?>" class="group bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden hover:border-indigo-500/40 transition">
                    <div class="h-40 bg-slate-800 flex items-center justify-center text-slate-600 text-sm">Thumbnail</div>
                    <div class="p-4 space-y-2">
                        <p class="font-medium text-white group-hover:text-indigo-300 transition line-clamp-2"><?php echo sanitize($video['title']); ?></p>
                        <p class="text-xs text-slate-500"><?php echo date('M j, Y', strtotime($video['created_at'])); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
            <?php if (!$videos): ?>
                <div class="col-span-full text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">No videos uploaded yet.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
