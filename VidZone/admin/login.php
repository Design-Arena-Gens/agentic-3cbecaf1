<?php
require_once __DIR__ . '/../common/functions.php';

if (current_user() && current_user()['role'] === 'admin') {
    header('Location: index.php');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = find_user_by_email($email);

    if ($user && $user['role'] === 'admin' && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        redirect_with_message('index.php', 'Welcome to the admin panel!');
    }
    $error = 'Invalid admin credentials.';
}

$pageTitle = 'Admin Login - VidZone';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo sanitize($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-V4O4bFmXi+e/kV6n2e9EYBLETymFcpnSUsctNk6heAQ7Ez+KQEiC5EvhczFMMz9Yx8RJWb1x1o1t4bm/F+8NwQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body { background-color: #05070f; color: #f8fafc; font-family: 'Inter', sans-serif; }
        .no-select { user-select: none; -webkit-user-select: none; -ms-user-select: none; }
    </style>
</head>
<body class="no-select min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-slate-950 border border-slate-900 rounded-3xl p-8 space-y-6 shadow-2xl">
        <div class="space-y-2 text-center">
            <div class="inline-flex w-14 h-14 items-center justify-center rounded-full bg-indigo-500/10 text-indigo-400 text-xl">
                <i class="fa-solid fa-shield"></i>
            </div>
            <h1 class="text-2xl font-semibold">Admin panel</h1>
            <p class="text-sm text-slate-400">Sign in with your administrator credentials.</p>
        </div>
        <?php if ($error): ?>
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm text-center"><?php echo sanitize($error); ?></div>
        <?php endif; ?>
        <form method="post" class="space-y-4">
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Email</label>
                <input type="email" name="email" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="admin@example.com">
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">Password</label>
                <input type="password" name="password" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 transition px-4 py-3 rounded-full text-white font-medium">Sign in</button>
        </form>
        <div class="text-xs text-slate-500 text-center">
            <a href="../index.php" class="text-indigo-400 hover:text-indigo-300">Back to site</a>
        </div>
    </div>
<script>
    document.addEventListener('contextmenu', (event) => event.preventDefault());
    document.addEventListener('selectstart', (event) => event.preventDefault());
    document.addEventListener('keydown', (event) => {
        if (event.ctrlKey && (event.key === '+' || event.key === '-' || event.key === '0')) {
            event.preventDefault();
        }
    });
    document.addEventListener('wheel', (event) => {
        if (event.ctrlKey) {
            event.preventDefault();
        }
    }, { passive: false });
</script>
</body>
</html>
