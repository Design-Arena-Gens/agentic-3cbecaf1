<?php
$pageTitle = $pageTitle ?? 'Admin - VidZone';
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
        body { background-color: #05070f; color: #f8fafc; font-family: 'Inter', sans-serif; }
        .no-select { user-select: none; -webkit-user-select: none; -ms-user-select: none; }
    </style>
</head>
<body class="no-select min-h-screen flex">
<aside class="w-64 bg-slate-950 border-r border-slate-900 hidden md:flex flex-col">
    <div class="px-6 py-6 border-b border-slate-900">
        <a href="index.php" class="text-lg font-semibold flex items-center gap-2">
            <i class="fa-solid fa-shield text-indigo-500"></i>
            <span>VidZone Admin</span>
        </a>
    </div>
    <nav class="flex-1 px-4 py-6 space-y-1 text-sm">
        <a href="index.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-300 hover:bg-slate-900 hover:text-white transition"><i class="fa-solid fa-gauge"></i> Overview</a>
        <a href="users.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-300 hover:bg-slate-900 hover:text-white transition"><i class="fa-solid fa-users"></i> Users</a>
        <a href="channels.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-300 hover:bg-slate-900 hover:text-white transition"><i class="fa-solid fa-tower-broadcast"></i> Channels</a>
        <a href="videos.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-300 hover:bg-slate-900 hover:text-white transition"><i class="fa-solid fa-film"></i> Videos</a>
        <a href="comments.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-300 hover:bg-slate-900 hover:text-white transition"><i class="fa-solid fa-comments"></i> Comments</a>
        <a href="ads.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-300 hover:bg-slate-900 hover:text-white transition"><i class="fa-solid fa-rectangle-ad"></i> Ads</a>
        <a href="notifications.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-300 hover:bg-slate-900 hover:text-white transition"><i class="fa-solid fa-bell"></i> Notifications</a>
        <a href="settings.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-300 hover:bg-slate-900 hover:text-white transition"><i class="fa-solid fa-gear"></i> Settings</a>
    </nav>
    <div class="px-4 py-6 border-t border-slate-900 text-xs text-slate-500">
        Logged in as <?php echo sanitize($user['email']); ?>
    </div>
</aside>
<div class="flex-1 flex flex-col min-h-screen bg-slate-950">
    <header class="border-b border-slate-900 px-4 md:px-8 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <button type="button" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-900">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="text-lg font-semibold"><?php echo sanitize($pageTitle); ?></h1>
        </div>
        <div class="flex items-center gap-4 text-sm text-slate-400">
            <a href="../home.php" class="hover:text-indigo-300 transition flex items-center gap-2"><i class="fa-solid fa-house"></i> Back to app</a>
            <form action="../logout.php" method="post">
                <button type="submit" class="hover:text-rose-300 transition flex items-center gap-2"><i class="fa-solid fa-arrow-right-from-bracket"></i> Sign out</button>
            </form>
        </div>
    </header>
    <main class="flex-1 px-4 md:px-8 py-8 space-y-6">
