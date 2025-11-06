<?php
require_once __DIR__ . '/common/functions.php';

if (current_user()) {
    header('Location: home.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = find_user_by_email($email);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        redirect_with_message('home.php', 'Welcome back, ' . $user['name'] . '!');
    }

    $error = 'Invalid credentials.';
}

$pageTitle = 'Sign in - VidZone';
include __DIR__ . '/common/header.php';
?>
<section class="max-w-md mx-auto px-4 py-16 space-y-6">
    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 space-y-6 shadow-xl">
        <div class="space-y-2">
            <h1 class="text-2xl font-semibold">Welcome back</h1>
            <p class="text-slate-400 text-sm">Sign in to continue streaming and managing your channel.</p>
        </div>
        <?php if ($error): ?>
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
        <?php endif; ?>
        <form method="post" class="space-y-4">
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Email</label>
                <input type="email" name="email" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="you@example.com">
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Password</label>
                <input type="password" name="password" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 transition px-4 py-3 rounded-full text-white font-medium">Sign in</button>
        </form>
        <p class="text-xs text-slate-500 text-center">New to VidZone? <a href="signup.php" class="text-indigo-400 hover:text-indigo-300">Create an account</a>.</p>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
