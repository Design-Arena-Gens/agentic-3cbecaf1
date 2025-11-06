<?php
require_once __DIR__ . '/common/functions.php';
require_auth();

$user = current_user();
$db = vidzone_db();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!password_verify($currentPassword, $user['password'])) {
        $error = 'Current password incorrect.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (strlen($newPassword) < 6) {
        $error = 'Password must be at least 6 characters.';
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

$pageTitle = 'Settings - VidZone';
include __DIR__ . '/common/header.php';
?>
<section class="max-w-md mx-auto px-4 py-12 space-y-6">
    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 space-y-6 shadow-xl">
        <div class="space-y-2">
            <h1 class="text-2xl font-semibold">Security settings</h1>
            <p class="text-sm text-slate-400">Keep your account secure by updating your password regularly.</p>
        </div>
        <?php if ($error): ?>
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
        <?php elseif ($success): ?>
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($success); ?></div>
        <?php endif; ?>
        <form method="post" class="space-y-4">
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Current password</label>
                <input type="password" name="current_password" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">New password</label>
                <input type="password" name="new_password" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Confirm password</label>
                <input type="password" name="confirm_password" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 transition px-4 py-3 rounded-full text-white font-medium">Update password</button>
        </form>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
