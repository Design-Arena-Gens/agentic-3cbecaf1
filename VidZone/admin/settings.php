<?php
require_once __DIR__ . '/common/config.php';

$user = current_user();
$db = vidzone_db();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!password_verify($currentPassword, $user['password'])) {
        $error = 'Current password is incorrect.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (strlen($newPassword) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $db->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->bind_param('si', $hashed, $user['id']);
        if ($stmt->execute()) {
            $_SESSION['user']['password'] = $hashed;
            $success = 'Password updated successfully.';
        } else {
            $error = 'Could not update password.';
        }
        $stmt->close();
    }
}

$pageTitle = 'Admin settings';
include __DIR__ . '/common/header.php';
?>
<section class="max-w-xl space-y-6">
    <?php if ($error): ?>
        <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
    <?php elseif ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($success); ?></div>
    <?php endif; ?>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4 shadow-lg">
        <div class="space-y-2">
            <h2 class="text-lg font-semibold text-white">Change admin password</h2>
            <p class="text-sm text-slate-400">Update the credentials used to access the admin dashboard.</p>
        </div>
        <form method="post" class="space-y-4 text-sm">
            <div class="space-y-2">
                <label class="text-slate-400">Current password</label>
                <input type="password" name="current_password" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="space-y-2">
                <label class="text-slate-400">New password</label>
                <input type="password" name="new_password" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="space-y-2">
                <label class="text-slate-400">Confirm password</label>
                <input type="password" name="confirm_password" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 transition px-4 py-2 rounded-full text-white font-medium">
                <i class="fa-solid fa-lock"></i> Update password
            </button>
        </form>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
