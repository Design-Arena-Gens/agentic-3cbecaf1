<?php
require_once __DIR__ . '/common/functions.php';

if (current_user()) {
    header('Location: home.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($name) < 2) {
        $error = 'Name must be at least 2 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Provide a valid email.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (find_user_by_email($email)) {
        $error = 'Email already registered.';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        if (create_user(['name' => $name, 'email' => $email, 'password' => $hashed])) {
            redirect_with_message('login.php', 'Account created. Sign in now!');
        } else {
            $error = 'Could not create account. Try again later.';
        }
    }
}

$pageTitle = 'Create account - VidZone';
include __DIR__ . '/common/header.php';
?>
<section class="max-w-md mx-auto px-4 py-16 space-y-6">
    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 space-y-6 shadow-xl">
        <div class="space-y-2">
            <h1 class="text-2xl font-semibold">Create your VidZone account</h1>
            <p class="text-slate-400 text-sm">Start uploading videos, managing channels, and connecting with fans.</p>
        </div>
        <?php if ($error): ?>
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
        <?php endif; ?>
        <form method="post" class="space-y-4">
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Name</label>
                <input type="text" name="name" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Your name" value="<?php echo isset($_POST['name']) ? sanitize($_POST['name']) : ''; ?>">
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Email</label>
                <input type="email" name="email" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="you@example.com" value="<?php echo isset($_POST['email']) ? sanitize($_POST['email']) : ''; ?>">
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Password</label>
                <input type="password" name="password" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Confirm password</label>
                <input type="password" name="confirm_password" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 transition px-4 py-3 rounded-full text-white font-medium">Sign up</button>
        </form>
        <p class="text-xs text-slate-500 text-center">Already have an account? <a href="login.php" class="text-indigo-400 hover:text-indigo-300">Sign in</a>.</p>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
