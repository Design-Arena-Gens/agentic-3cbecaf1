<?php
require_once __DIR__ . '/common/config.php';

$db = vidzone_db();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];
    $current = current_user();
    if ($deleteId === $current['id']) {
        $error = 'You cannot delete your own account.';
    } else {
        $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $deleteId);
        if ($stmt->execute()) {
            $success = 'User removed.';
        } else {
            $error = 'Could not delete user.';
        }
        $stmt->close();
    }
}

$users = $db->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Manage users';
include __DIR__ . '/common/header.php';
?>
<section class="space-y-4">
    <?php if ($error): ?>
        <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
    <?php elseif ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($success); ?></div>
    <?php endif; ?>
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-900/80 text-slate-400 uppercase text-xs tracking-wide">
            <tr>
                <th class="px-4 py-3 text-left">Name</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">Role</th>
                <th class="px-4 py-3 text-left">Joined</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/60 text-slate-200">
            <?php foreach ($users as $member): ?>
                <tr class="hover:bg-slate-900/60 transition">
                    <td class="px-4 py-3"><?php echo sanitize($member['name']); ?></td>
                    <td class="px-4 py-3"><?php echo sanitize($member['email']); ?></td>
                    <td class="px-4 py-3 capitalize"><?php echo sanitize($member['role']); ?></td>
                    <td class="px-4 py-3 text-xs text-slate-400"><?php echo date('M j, Y', strtotime($member['created_at'])); ?></td>
                    <td class="px-4 py-3 text-right">
                        <?php if ($member['id'] !== current_user()['id']): ?>
                            <form method="post" class="inline-block">
                                <input type="hidden" name="delete_id" value="<?php echo (int) $member['id']; ?>">
                                <button type="submit" class="text-rose-300 hover:text-rose-200 text-xs uppercase tracking-wide">Delete</button>
                            </form>
                        <?php else: ?>
                            <span class="text-xs text-slate-500 uppercase tracking-wide">Current user</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?>
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-slate-500 text-sm">No users found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
