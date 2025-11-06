<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'VidZone';
$user = current_user();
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
        body { background-color: #06090f; color: #f1f5f9; font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-thumb { background: #1f2937; border-radius: 9999px; }
        .no-select { user-select: none; -webkit-user-select: none; -ms-user-select: none; }
    </style>
</head>
<body class="no-select min-h-screen">
<div class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">
    <header class="border-b border-slate-800">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center gap-4">
            <a href="index.php" class="flex items-center gap-2 text-xl font-semibold tracking-tight">
                <i class="fa-solid fa-play text-indigo-500"></i>
                <span>VidZone</span>
            </a>
            <form action="explore.php" method="get" class="flex-1">
                <input type="search" name="q" placeholder="Search videos, channels..."
                       class="w-full bg-slate-900/70 text-slate-100 rounded-full px-4 py-2 text-sm border border-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       value="<?php echo isset($_GET['q']) ? sanitize($_GET['q']) : ''; ?>">
            </form>
            <nav class="flex items-center gap-4 text-sm">
                <a href="home.php" class="hover:text-indigo-400 transition">Home</a>
                <a href="explore.php" class="hover:text-indigo-400 transition">Explore</a>
                <?php if ($user): ?>
                    <a href="upload.php" class="hover:text-indigo-400 transition">Upload</a>
                    <a href="subscriptions.php" class="hover:text-indigo-400 transition">Subscriptions</a>
                    <div class="relative group">
                        <button type="button" class="flex items-center gap-2 bg-slate-900/80 px-3 py-1.5 rounded-full">
                            <i class="fa-solid fa-circle-user text-indigo-400"></i>
                            <span><?php echo sanitize($user['name']); ?></span>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 hidden group-hover:flex flex-col bg-slate-900 border border-slate-800 rounded-xl min-w-[180px] p-2 z-30 shadow-lg">
                            <a href="profile.php" class="px-3 py-2 rounded-xl hover:bg-slate-800">Profile</a>
                            <a href="settings.php" class="px-3 py-2 rounded-xl hover:bg-slate-800">Settings</a>
                            <?php if ($user['role'] === 'admin'): ?>
                                <a href="admin/index.php" class="px-3 py-2 rounded-xl hover:bg-slate-800">Admin</a>
                            <?php endif; ?>
                            <form action="logout.php" method="post">
                                <button type="submit" class="w-full text-left px-3 py-2 rounded-xl hover:bg-slate-800">Sign out</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="hover:text-indigo-400 transition">Log in</a>
                    <a href="signup.php" class="bg-indigo-600 px-4 py-2 rounded-full text-slate-100 hover:bg-indigo-500 transition">Sign up</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="flex-1">
