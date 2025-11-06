<?php
require_once __DIR__ . '/common/functions.php';

$videoId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$videoId) {
    header('Location: explore.php');
    exit;
}

$video = fetch_video($videoId);
if (!$video) {
    header('Location: explore.php');
    exit;
}

$user = current_user();
$db = vidzone_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $content = sanitize($_POST['comment'] ?? '');
    if ($content) {
        create_comment($videoId, $user['id'], $content);
        redirect_with_message('watch.php?id=' . $videoId, 'Comment posted.');
    }
}

$comments = fetch_video_comments($videoId);
$ads = fetch_ads();

// increment views
$stmt = $db->prepare('UPDATE videos SET views = views + 1 WHERE id = ?');
$stmt->bind_param('i', $videoId);
$stmt->execute();
$stmt->close();

$pageTitle = sanitize($video['title']) . ' - Watch';
include __DIR__ . '/common/header.php';
$flash = fetch_flash();
?>
<section class="max-w-6xl mx-auto px-4 py-10 space-y-8">
    <?php if ($flash): ?>
        <div class="bg-indigo-500/10 border border-indigo-500/30 text-indigo-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($flash['message']); ?></div>
    <?php endif; ?>

    <div class="grid lg:grid-cols-[2fr,1fr] gap-8">
        <div class="space-y-6">
            <div class="bg-slate-900/60 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
                <div class="bg-black aspect-video flex items-center justify-center">
                    <?php if ($video['file_path']): ?>
                        <video controls class="w-full h-full" poster="<?php echo sanitize($video['thumbnail_path']); ?>">
                            <source src="<?php echo sanitize($video['file_path']); ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    <?php else: ?>
                        <div class="text-slate-500 text-sm">No video file available.</div>
                    <?php endif; ?>
                </div>
                <div class="p-6 space-y-4">
                    <h1 class="text-2xl font-semibold text-white"><?php echo sanitize($video['title']); ?></h1>
                    <div class="flex flex-wrap gap-3 text-xs text-slate-400">
                        <span><?php echo (int) $video['views']; ?> views</span>
                        <span>Published <?php echo date('M j, Y', strtotime($video['created_at'])); ?></span>
                        <span><?php echo sanitize($video['duration']); ?></span>
                    </div>
                    <p class="text-sm text-slate-300 leading-6"><?php echo nl2br(sanitize($video['description'] ?? 'No description provided.')); ?></p>
                </div>
            </div>

            <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-6 space-y-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Comments</h2>
                    <span class="text-xs text-slate-500"><?php echo count($comments); ?> total</span>
                </div>
                <?php if ($user): ?>
                    <form method="post" class="space-y-3">
                        <textarea name="comment" rows="3" placeholder="Share your thoughts..." class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm"></textarea>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 transition px-4 py-2 rounded-full text-white text-sm font-medium">Post comment</button>
                    </form>
                <?php else: ?>
                    <p class="text-sm text-slate-400">Sign in to join the conversation. <a href="login.php" class="text-indigo-400 hover:text-indigo-300">Log in</a></p>
                <?php endif; ?>

                <div class="space-y-4">
                    <?php foreach ($comments as $comment): ?>
                        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 space-y-2">
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span class="font-semibold text-slate-300"><?php echo sanitize($comment['user_name'] ?? 'Viewer'); ?></span>
                                <span><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></span>
                            </div>
                            <p class="text-sm text-slate-300 leading-6"><?php echo nl2br(sanitize($comment['content'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$comments): ?>
                        <div class="text-sm text-slate-500 border border-dashed border-slate-700 rounded-2xl px-4 py-6 text-center">No comments yet. Start the conversation!</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <aside class="space-y-4">
            <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-6 space-y-4 shadow-lg">
                <div class="flex items-center gap-3">
                    <span class="w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center text-indigo-400 text-lg">
                        <i class="fa-solid fa-broadcast-tower"></i>
                    </span>
                    <div>
                        <p class="font-semibold text-white"><?php echo sanitize($video['channel_title']); ?></p>
                        <p class="text-xs text-slate-500">Channel</p>
                    </div>
                </div>
                <a href="channel.php?id=<?php echo (int) $video['channel_id']; ?>" class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 transition px-4 py-2 rounded-full text-sm text-slate-200">
                    <i class="fa-solid fa-arrow-right"></i> Visit channel
                </a>
            </div>

            <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-6 space-y-4 shadow-lg">
                <h3 class="font-semibold text-white">Sponsored</h3>
                <?php foreach ($ads as $ad): ?>
                    <a href="<?php echo sanitize($ad['link_url']); ?>" class="block bg-slate-900 border border-slate-800 rounded-2xl p-4 hover:border-indigo-500/40 transition space-y-2">
                        <p class="text-sm font-semibold text-indigo-300 uppercase tracking-wide">Ad</p>
                        <p class="text-sm text-slate-200"><?php echo sanitize($ad['title']); ?></p>
                    </a>
                <?php endforeach; ?>
                <?php if (!$ads): ?>
                    <p class="text-sm text-slate-500">No ads to show right now.</p>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
