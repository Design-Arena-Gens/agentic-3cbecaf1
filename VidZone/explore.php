<?php
require_once __DIR__ . '/common/functions.php';

$query = sanitize($_GET['q'] ?? '');
$type = $_GET['type'] ?? 'videos';
$pageTitle = 'Explore - VidZone';
$videos = [];
$channels = [];

$db = vidzone_db();

if ($type === 'channels') {
    if ($query) {
        $stmt = $db->prepare('SELECT * FROM channels WHERE title LIKE CONCAT("%", ?, "%") ORDER BY created_at DESC');
        $stmt->bind_param('s', $query);
    } else {
        $stmt = $db->prepare('SELECT * FROM channels ORDER BY created_at DESC LIMIT 18');
    }
    $stmt->execute();
    $channels = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    if ($query) {
        $stmt = $db->prepare('SELECT v.*, c.title AS channel_title FROM videos v LEFT JOIN channels c ON v.channel_id = c.id WHERE v.title LIKE CONCAT("%", ?, "%") ORDER BY v.created_at DESC');
        $stmt->bind_param('s', $query);
    } else {
        $stmt = $db->prepare('SELECT v.*, c.title AS channel_title FROM videos v LEFT JOIN channels c ON v.channel_id = c.id ORDER BY v.created_at DESC LIMIT 18');
    }
    $stmt->execute();
    $videos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

include __DIR__ . '/common/header.php';
?>
<section class="max-w-6xl mx-auto px-4 py-10 space-y-8">
    <div class="flex flex-wrap items-center gap-3">
        <a href="?type=videos" class="px-4 py-2 rounded-full text-sm border <?php echo $type === 'channels' ? 'border-slate-800 bg-slate-900/60 text-slate-300' : 'border-indigo-600 bg-indigo-600/20 text-indigo-300'; ?>">Videos</a>
        <a href="?type=channels" class="px-4 py-2 rounded-full text-sm border <?php echo $type === 'channels' ? 'border-indigo-600 bg-indigo-600/20 text-indigo-300' : 'border-slate-800 bg-slate-900/60 text-slate-300'; ?>">Channels</a>
    </div>

    <?php if ($type === 'channels'): ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($channels as $channel): ?>
                <a href="channel.php?id=<?php echo (int) $channel['id']; ?>" class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 space-y-3 hover:border-indigo-500/40 transition">
                    <div class="flex items-center gap-3">
                        <span class="w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center text-indigo-400 text-lg">
                            <i class="fa-solid fa-tower-cell"></i>
                        </span>
                        <div>
                            <p class="font-medium text-white"><?php echo sanitize($channel['title']); ?></p>
                            <p class="text-xs text-slate-500"><?php echo date('M j, Y', strtotime($channel['created_at'])); ?></p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 line-clamp-3"><?php echo sanitize($channel['description'] ?? 'No description yet.'); ?></p>
                </a>
            <?php endforeach; ?>
            <?php if (!$channels): ?>
                <div class="col-span-full text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">No channels found.</div>
            <?php endif; ?>
        </div>
    <?php else: ?>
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
                <div class="col-span-full text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">No videos found.</div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
