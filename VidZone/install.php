<?php
require_once __DIR__ . '/common/config.php';

$db = vidzone_db();
$databaseReady = false;
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ddl = [
        "CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci",
        "USE `" . DB_NAME . "`",
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(160) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('user','admin') NOT NULL DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB",
        "CREATE TABLE IF NOT EXISTS channels (
            id INT AUTO_INCREMENT PRIMARY KEY,
            owner_id INT NOT NULL,
            title VARCHAR(150) NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB",
        "CREATE TABLE IF NOT EXISTS videos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            channel_id INT NOT NULL,
            title VARCHAR(180) NOT NULL,
            description TEXT,
            file_path VARCHAR(255) NOT NULL,
            thumbnail_path VARCHAR(255) DEFAULT '',
            duration VARCHAR(32) DEFAULT '00:00',
            views INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (channel_id) REFERENCES channels(id) ON DELETE CASCADE
        ) ENGINE=InnoDB",
        "CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            video_id INT NOT NULL,
            user_id INT NOT NULL,
            content TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB",
        "CREATE TABLE IF NOT EXISTS subscriptions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            channel_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_subscription (user_id, channel_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (channel_id) REFERENCES channels(id) ON DELETE CASCADE
        ) ENGINE=InnoDB",
        "CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            message VARCHAR(255) NOT NULL,
            is_read TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB",
        "CREATE TABLE IF NOT EXISTS ads (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150) NOT NULL,
            image_url VARCHAR(255) NOT NULL,
            link_url VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB"
    ];

    try {
        foreach ($ddl as $sql) {
            if (!$db->query($sql)) {
                throw new RuntimeException('Failed executing: ' . $sql . ' Error: ' . $db->error);
            }
        }

        $adminEmail = 'admin@vidzone.test';
        if (!find_user_by_email($adminEmail)) {
            $password = password_hash('admin123', PASSWORD_DEFAULT);
            create_user([
                'name' => 'Admin',
                'email' => $adminEmail,
                'password' => $password,
                'role' => 'admin'
            ]);
        }

        $success = 'Database installed successfully. Default admin: admin@vidzone.test / admin123';
        $databaseReady = true;
    } catch (Throwable $th) {
        $error = $th->getMessage();
    }
}

$pageTitle = 'Install VidZone';
include __DIR__ . '/common/header.php';
$flash = fetch_flash();
?>
<section class="max-w-xl mx-auto px-4 py-16 space-y-6">
    <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 space-y-4 shadow-lg">
        <h1 class="text-2xl font-semibold text-white">Install VidZone</h1>
        <p class="text-slate-400 text-sm">Set up the initial database structure and seed the default administrator account.</p>
        <?php if ($error): ?>
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($error); ?></div>
        <?php elseif ($success): ?>
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 px-4 py-3 rounded-xl text-sm"><?php echo sanitize($success); ?></div>
        <?php endif; ?>
        <form method="post">
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 transition px-4 py-2 rounded-full text-white font-medium">Run installer</button>
        </form>
        <?php if ($databaseReady): ?>
            <a href="login.php" class="inline-block text-center w-full bg-slate-800 hover:bg-slate-700 transition px-4 py-2 rounded-full text-slate-200 font-medium">Go to login</a>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/common/footer.php'; ?>
