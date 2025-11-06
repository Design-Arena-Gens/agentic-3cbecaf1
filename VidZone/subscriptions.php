<?php
require_once __DIR__ . '/common/functions.php';
require_auth();

$user = current_user();
$subscriptions = fetch_user_subscriptions($user['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $channelId = isset($_POST['channel_id']) ? (int) $_POST['channel_id'] : 0;
    if ($channelId) {
        toggle_subscription($user['id'], $channelId);
        redirect_with_message('subscriptions.php', 'Subscription updated.');
    }
}

$pageTitle = 'Subscriptions - VidZone';
include __DIR__ . '/common/header.php';
?>
<section class="max-w-4xl mx-auto px-4 py-10 space-y-6">
    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 space-y-4 shadow-lg">
        <h1 class="text-2xl font-semibold">Your subscriptions</h1>
        <p class="text-sm text-slate-400">Manage the channels you follow and discover new favorites.</p>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <?php foreach ($subscriptions as $channel): ?>
            <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-5 space-y-4 hover:border-indigo-500/40 transition">
                <div class="flex items-center gap-3">
                    <span class="w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center text-indigo-400 text-lg">
                        <i class="fa-solid fa-wave-square"></i>
                    </span>
                    <div>
                        <p class="font-medium text-white"><?php echo sanitize($channel['title']); ?></p>
                        <p class="text-xs text-slate-500"><?php echo date('M j, Y', strtotime($channel['created_at'])); ?></p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a href="channel.php?id=<?php echo (int) $channel['id']; ?>" class="flex-1 inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-700 transition px-4 py-2 rounded-full text-sm text-slate-200">
                        <i class="fa-solid fa-play"></i> Visit
                    </a>
                    <form method="post">
                        <input type="hidden" name="channel_id" value="<?php echo (int) $channel['id']; ?>">
                        <button type="submit" class="inline-flex items-center gap-2 bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/50 px-4 py-2 rounded-full text-sm text-rose-200">
                            <i class="fa-solid fa-bell-slash"></i> Unfollow
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (!$subscriptions): ?>
            <div class="col-span-full text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">
                You are not subscribed to any channels yet.
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
