<?php
$pageTitle = 'VidZone - Stream your world';
include __DIR__ . '/common/header.php';
$flash = fetch_flash();
$featuredVideos = fetch_featured_videos(6);
$channels = fetch_channels(6);
?>
<section class="max-w-6xl mx-auto px-4 py-12 space-y-10">
    <?php if ($flash): ?>
        <div class="bg-indigo-500/10 border border-indigo-500/30 text-indigo-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($flash['message']); ?></div>
    <?php endif; ?>
    <div class="grid lg:grid-cols-2 gap-8 items-center">
        <div class="space-y-4">
            <h1 class="text-4xl sm:text-5xl font-semibold leading-tight">Discover, stream, and grow with <span class="text-indigo-400">VidZone</span>.</h1>
            <p class="text-slate-400 text-sm sm:text-base">A creator-first video platform built for storytellers. Watch curated channels, follow your favorite creators, and showcase your own content with ease.</p>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="signup.php" class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-500 transition px-6 py-3 rounded-full text-white font-medium gap-2">
                    <i class="fa-solid fa-user-plus"></i> Join VidZone
                </a>
                <a href="explore.php" class="inline-flex items-center justify-center bg-slate-900 hover:bg-slate-800 transition px-6 py-3 rounded-full text-slate-200 font-medium gap-2">
                    <i class="fa-solid fa-compass"></i> Explore
                </a>
            </div>
        </div>
        <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-6 space-y-5 shadow-xl">
            <div class="flex items-center gap-3">
                <span class="w-12 h-12 rounded-full bg-indigo-500/10 flex items-center justify-center">
                    <i class="fa-solid fa-lightbulb text-indigo-400"></i>
                </span>
                <div>
                    <p class="text-lg font-semibold">Creator analytics</p>
                    <p class="text-slate-400 text-sm">Monitor channel growth, video metrics, and engagement insights.</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-12 h-12 rounded-full bg-pink-500/10 flex items-center justify-center">
                    <i class="fa-solid fa-cloud-arrow-up text-pink-400"></i>
                </span>
                <div>
                    <p class="text-lg font-semibold">Effortless uploads</p>
                    <p class="text-slate-400 text-sm">Upload videos with a simple workflow and manage playlists on the fly.</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-12 h-12 rounded-full bg-emerald-500/10 flex items-center justify-center">
                    <i class="fa-solid fa-users text-emerald-400"></i>
                </span>
                <div>
                    <p class="text-lg font-semibold">Community-focused</p>
                    <p class="text-slate-400 text-sm">Engage with subscribers, reply to comments, and grow together.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Trending videos</h2>
            <a href="explore.php" class="text-sm text-indigo-400 hover:text-indigo-300 transition">See all</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($featuredVideos as $video): ?>
                <a href="watch.php?id=<?php echo (int) $video['id']; ?>" class="group bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden hover:border-indigo-500/40 transition">
                    <div class="h-40 bg-slate-800 flex items-center justify-center text-slate-600 text-sm">Thumbnail</div>
                    <div class="p-4 space-y-2">
                        <p class="font-medium text-white group-hover:text-indigo-300 transition line-clamp-2"><?php echo sanitize($video['title']); ?></p>
                        <p class="text-xs text-slate-400 uppercase tracking-wide"><?php echo sanitize($video['channel_title'] ?? 'Unknown Channel'); ?></p>
                        <p class="text-xs text-slate-500"><?php echo (int) $video['views']; ?> views • <?php echo date('M j, Y', strtotime($video['created_at'])); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
            <?php if (!$featuredVideos): ?>
                <div class="col-span-full text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">No videos yet. Be the first to upload!</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Top creators</h2>
            <a href="explore.php?type=channels" class="text-sm text-indigo-400 hover:text-indigo-300 transition">Discover channels</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($channels as $channel): ?>
                <a href="channel.php?id=<?php echo (int) $channel['id']; ?>" class="bg-slate-900/60 border border-slate-800 rounded-2xl p-5 flex items-center gap-4 hover:border-indigo-500/40 transition">
                    <span class="w-14 h-14 rounded-full bg-slate-800 flex items-center justify-center text-indigo-400 text-lg">
                        <i class="fa-solid fa-tower-broadcast"></i>
                    </span>
                    <div>
                        <p class="font-medium text-white"><?php echo sanitize($channel['title']); ?></p>
                        <p class="text-xs text-slate-500"><?php echo date('M Y', strtotime($channel['created_at'])); ?> • <?php echo sanitize(mb_strimwidth($channel['description'] ?? '', 0, 60, '…')); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
            <?php if (!$channels): ?>
                <div class="col-span-full text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">No channels yet. Create yours from the dashboard.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
