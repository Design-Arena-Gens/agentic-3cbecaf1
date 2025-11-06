<?php
require_once __DIR__ . '/common/functions.php';
require_auth();

$user = current_user();
$db = vidzone_db();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['profile_update'])) {
        $name = sanitize($_POST['name'] ?? '');
        if (strlen($name) < 2) {
            $error = 'Name must be at least 2 characters.';
        } else {
            $stmt = $db->prepare('UPDATE users SET name = ? WHERE id = ?');
            $stmt->bind_param('si', $name, $user['id']);
            if ($stmt->execute()) {
                $_SESSION['user']['name'] = $name;
                $success = 'Profile updated.';
            } else {
                $error = 'Failed updating profile.';
            }
            $stmt->close();
        }
    } elseif (isset($_POST['channel_create'])) {
        $title = sanitize($_POST['channel_title'] ?? '');
        $description = sanitize($_POST['channel_description'] ?? '');
        if (strlen($title) < 3) {
            $error = 'Channel title must be at least 3 characters.';
        } else {
            if (create_channel($user['id'], $title, $description)) {
                $success = 'Channel created successfully.';
            } else {
                $error = 'Could not create channel.';
            }
        }
    }
}

$channels = fetch_user_channels($user['id']);
$pageTitle = 'Profile - VidZone';
include __DIR__ . '/common/header.php';
?>
<section class="max-w-4xl mx-auto px-4 py-10 space-y-8">
    <?php if ($error): ?>
        <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
    <?php elseif ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($success); ?></div>
    <?php endif; ?>

    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 space-y-6 shadow-lg">
        <div class="flex items-center gap-4">
            <span class="w-14 h-14 rounded-full bg-indigo-500/10 flex items-center justify-center text-indigo-400 text-xl">
                <i class="fa-solid fa-circle-user"></i>
            </span>
            <div>
                <h1 class="text-2xl font-semibold">Profile settings</h1>
                <p class="text-sm text-slate-400">Manage your personal details and creator identity.</p>
            </div>
        </div>
        <form method="post" class="space-y-4">
            <input type="hidden" name="profile_update" value="1">
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Name</label>
                <input type="text" name="name" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" value="<?php echo sanitize($user['name']); ?>">
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Email</label>
                <input type="email" value="<?php echo sanitize($user['email']); ?>" disabled class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-slate-500">
            </div>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 transition px-4 py-3 rounded-full text-white font-medium">Save changes</button>
        </form>
    </div>

    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 space-y-6 shadow-lg">
        <div class="flex items-center gap-4">
            <span class="w-14 h-14 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-xl">
                <i class="fa-solid fa-right-left"></i>
            </span>
            <div>
                <h2 class="text-xl font-semibold">Your channels</h2>
                <p class="text-sm text-slate-400">Create and manage your broadcast hubs.</p>
            </div>
        </div>
        <form method="post" class="space-y-4">
            <input type="hidden" name="channel_create" value="1">
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Channel title</label>
                <input type="text" name="channel_title" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Channel name">
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Description</label>
                <textarea name="channel_description" rows="3" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Tell viewers about this channel"></textarea>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 transition px-4 py-3 rounded-full text-white font-medium">Create channel</button>
        </form>
        <div class="grid sm:grid-cols-2 gap-4">
            <?php foreach ($channels as $channel): ?>
                <a href="channel.php?id=<?php echo (int) $channel['id']; ?>" class="bg-slate-900 border border-slate-800 rounded-2xl p-4 hover:border-indigo-500/40 transition space-y-2">
                    <p class="text-sm font-semibold text-white"><?php echo sanitize($channel['title']); ?></p>
                    <p class="text-xs text-slate-500"><?php echo date('M j, Y', strtotime($channel['created_at'])); ?></p>
                </a>
            <?php endforeach; ?>
            <?php if (!$channels): ?>
                <div class="col-span-full text-sm text-slate-500 border border-dashed border-slate-700 rounded-2xl px-4 py-8 text-center">No channels yet. Create your first channel above.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
