<?php
require_once __DIR__ . '/common/config.php';

$db = vidzone_db();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_ad'])) {
        $title = sanitize($_POST['title'] ?? '');
        $imageUrl = sanitize($_POST['image_url'] ?? '');
        $linkUrl = sanitize($_POST['link_url'] ?? '');
        if (!$title || !$imageUrl || !$linkUrl) {
            $error = 'All fields are required.';
        } else {
            $stmt = $db->prepare('INSERT INTO ads (title, image_url, link_url) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $title, $imageUrl, $linkUrl);
            if ($stmt->execute()) {
                $success = 'Ad created.';
            } else {
                $error = 'Could not create ad.';
            }
            $stmt->close();
        }
    } elseif (isset($_POST['delete_id'])) {
        $adId = (int) $_POST['delete_id'];
        $stmt = $db->prepare('DELETE FROM ads WHERE id = ?');
        $stmt->bind_param('i', $adId);
        if ($stmt->execute()) {
            $success = 'Ad removed.';
        } else {
            $error = 'Could not delete ad.';
        }
        $stmt->close();
    }
}

$ads = $db->query('SELECT * FROM ads ORDER BY created_at DESC')->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Manage ads';
include __DIR__ . '/common/header.php';
?>
<section class="space-y-6">
    <?php if ($error): ?>
        <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
    <?php elseif ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($success); ?></div>
    <?php endif; ?>

    <form method="post" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
        <h2 class="text-sm font-semibold text-white">Create advertisement</h2>
        <input type="hidden" name="create_ad" value="1">
        <div class="grid md:grid-cols-3 gap-4 text-sm">
            <div class="space-y-2">
                <label class="text-slate-400">Title</label>
                <input type="text" name="title" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
            </div>
            <div class="space-y-2">
                <label class="text-slate-400">Image URL</label>
                <input type="text" name="image_url" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
            </div>
            <div class="space-y-2">
                <label class="text-slate-400">Link URL</label>
                <input type="text" name="link_url" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
            </div>
        </div>
        <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 transition px-4 py-2 rounded-full text-white text-sm font-medium">
            <i class="fa-solid fa-plus"></i> Add ad
        </button>
    </form>

    <div class="grid md:grid-cols-2 gap-4">
        <?php foreach ($ads as $ad): ?>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="font-semibold text-white"><?php echo sanitize($ad['title']); ?></p>
                        <p class="text-xs text-slate-500"><?php echo date('M j, Y', strtotime($ad['created_at'])); ?></p>
                    </div>
                    <form method="post">
                        <input type="hidden" name="delete_id" value="<?php echo (int) $ad['id']; ?>">
                        <button type="submit" class="text-rose-300 hover:text-rose-200 text-xs uppercase tracking-wide">Delete</button>
                    </form>
                </div>
                <p class="text-xs text-slate-400">Image: <?php echo sanitize($ad['image_url']); ?></p>
                <p class="text-xs text-slate-400">Link: <?php echo sanitize($ad['link_url']); ?></p>
            </div>
        <?php endforeach; ?>
        <?php if (!$ads): ?>
            <div class="col-span-full text-center text-slate-500 text-sm border border-dashed border-slate-700 rounded-2xl py-12">No ads yet.</div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
