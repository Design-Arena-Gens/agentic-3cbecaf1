<?php
require_once __DIR__ . '/common/functions.php';
require_auth();

$user = current_user();
$pageTitle = 'Home - VidZone';
$flash = fetch_flash();
$subscriptions = fetch_user_subscriptions($user['id']);
$videos = fetch_featured_videos(12);
include __DIR__ . '/common/header.php';
?>
<section class="max-w-6xl mx-auto px-4 py-8 space-y-8">
    <?php if ($flash): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm">
            <?php echo sanitize($flash['message']); ?>
        </div>
    <?php endif; ?>

    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-6 space-y-4 shadow-lg">
        <div class="flex flex-col sm:flex-row sm:items-center gap-3 justify-between">
            <div>
                <p class="text-sm text-slate-400">Welcome back</p>
                <h1 class="text-2xl font-semibold"><?php echo sanitize($user['name']); ?></h1>
            </div>
            <a href="upload.php" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 transition px-4 py-2 rounded-full text-white text-sm font-medium">
                <i class="fa-solid fa-cloud-arrow-up"></i> Upload video
            </a>
        </div>
        <div class="flex flex-wrap gap-4 text-xs text-slate-400">
            <span class="inline-flex items-center gap-2 bg-slate-900 border border-slate-800 px-3 py-1.5 rounded-full"><i class="fa-solid fa-badge-check text-indigo-400"></i> Verified account-ready</span>
            <span class="inline-flex items-center gap-2 bg-slate-900 border border-slate-800 px-3 py-1.5 rounded-full"><i class="fa-solid fa-chart-simple text-emerald-400"></i> Track your growth</span>
        </div>
    </div>

    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">From your subscriptions</h2>
            <a href="subscriptions.php" class="text-sm text-indigo-400 hover:text-indigo-300">Manage</a>
        </div>
        <div class="flex gap-3 overflow-x-auto pb-2">
            <?php foreach ($subscriptions as $channel): ?>
                <a href="channel.php?id=<?php echo (int) $channel['id']; ?>" class="min-w-[160px] bg-slate-900/60 border border-slate-800 rounded-2xl p-4 space-y-2 hover:border-indigo-500/40 transition">
                    <span class="w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center text-indigo-400 text-lg">
                        <i class="fa-solid fa-video"></i>
                    </span>
                    <p class="text-sm font-medium text-white line-clamp-2"><?php echo sanitize($channel['title']); ?></p>
                </a>
            <?php endforeach; ?>
            <?php if (!$subscriptions): ?>
                <div class="text-sm text-slate-500 border border-dashed border-slate-700 rounded-2xl px-6 py-8">
                    Subscribe to channels to get a personalized feed.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="space-y-4">
        <h2 class="text-lg font-semibold">Latest videos for you</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($videos as $video): ?>
                <a href="watch.php?id=<?php echo (int) $video['id']; ?>" class="group bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden hover:border-indigo-500/40 transition">
                    <div class="h-40 bg-slate-800 flex items-center justify-center text-slate-600 text-sm">Thumbnail</div>
                    <div class="p-4 space-y-2">
                        <p class="font-medium text-white group-hover:text-indigo-300 transition line-clamp-2"><?php echo sanitize($video['title']); ?></p>
                        <p class="text-xs text-slate-400 uppercase"><?php echo sanitize($video['channel_title'] ?? 'Unknown Channel'); ?></p>
                        <p class="text-xs text-slate-500"><?php echo (int) $video['views']; ?> views • <?php echo date('M j, Y', strtotime($video['created_at'])); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
            <?php if (!$videos): ?>
                <div class="col-span-full text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">No videos yet. Upload your first one!</div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
