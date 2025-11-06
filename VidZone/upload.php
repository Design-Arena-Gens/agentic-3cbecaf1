<?php
require_once __DIR__ . '/common/functions.php';
require_auth();

$user = current_user();
$channels = fetch_user_channels($user['id']);
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $channelId = isset($_POST['channel_id']) ? (int) $_POST['channel_id'] : 0;
    $duration = sanitize($_POST['duration'] ?? '');

    if (!$channelId) {
        $error = 'Select a channel.';
    } elseif (!$title) {
        $error = 'Provide a video title.';
    } elseif (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload a video file.';
    } else {
        $uploadsDir = __DIR__ . '/uploads';
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0775, true);
        }
        $videoName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $_FILES['video']['name']);
        $targetPath = $uploadsDir . '/' . $videoName;
        $fileMoved = move_uploaded_file($_FILES['video']['tmp_name'], $targetPath);
        if ($fileMoved) {
            $relativePath = 'uploads/' . $videoName;
            $thumbnailPath = '';
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
                $thumbName = time() . '_thumb_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $_FILES['thumbnail']['name']);
                $thumbTarget = $uploadsDir . '/' . $thumbName;
                if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $thumbTarget)) {
                    $thumbnailPath = 'uploads/' . $thumbName;
                }
            }

            $created = create_video([
                'channel_id' => $channelId,
                'title' => $title,
                'description' => $description,
                'file_path' => $relativePath,
                'thumbnail_path' => $thumbnailPath,
                'duration' => $duration ?: '00:00'
            ]);

            if ($created) {
                redirect_with_message('home.php', 'Video uploaded successfully!');
            } else {
                $error = 'Could not save video record.';
            }
        } else {
            $error = 'Failed to move uploaded file.';
        }
    }
}

$pageTitle = 'Upload video - VidZone';
include __DIR__ . '/common/header.php';
?>
<section class="max-w-3xl mx-auto px-4 py-10 space-y-6">
    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 space-y-6 shadow-xl">
        <div class="space-y-2">
            <h1 class="text-2xl font-semibold">Upload new video</h1>
            <p class="text-slate-400 text-sm">Share your latest content with your community.</p>
        </div>
        <?php if ($error): ?>
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="space-y-4">
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Channel</label>
                <select name="channel_id" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Select a channel</option>
                    <?php foreach ($channels as $channel): ?>
                        <option value="<?php echo (int) $channel['id']; ?>"><?php echo sanitize($channel['title']); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$channels): ?>
                    <p class="text-xs text-slate-500">No channel yet? Create one in <a href="profile.php" class="text-indigo-400 hover:text-indigo-300">Profile</a>.</p>
                <?php endif; ?>
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Title</label>
                <input type="text" name="title" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Description</label>
                <textarea name="description" rows="4" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="text-sm text-slate-300">Video file</label>
                    <input type="file" name="video" accept="video/*" required class="w-full text-sm text-slate-300 bg-slate-900 border border-slate-800 rounded-xl px-4 py-3">
                </div>
                <div class="space-y-2">
                    <label class="text-sm text-slate-300">Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*" class="w-full text-sm text-slate-300 bg-slate-900 border border-slate-800 rounded-xl px-4 py-3">
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Duration (optional)</label>
                <input type="text" name="duration" placeholder="03:45" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 transition px-4 py-3 rounded-full text-white font-medium">Upload</button>
        </form>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
