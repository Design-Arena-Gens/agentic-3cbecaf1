<?php
require_once __DIR__ . '/config.php';

function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_auth(): void
{
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function redirect_with_message(string $location, string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    header('Location: ' . $location);
    exit;
}

function fetch_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function find_user_by_email(string $email): ?array
{
    $stmt = vidzone_db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc() ?: null;
    $stmt->close();
    return $user;
}

function find_user_by_id(int $userId): ?array
{
    $stmt = vidzone_db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc() ?: null;
    $stmt->close();
    return $user;
}

function create_user(array $data): bool
{
    $stmt = vidzone_db()->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
    $role = $data['role'] ?? 'user';
    $stmt->bind_param('ssss', $data['name'], $data['email'], $data['password'], $role);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function fetch_featured_videos(int $limit = 8): array
{
    $stmt = vidzone_db()->prepare('SELECT v.*, c.title AS channel_title FROM videos v LEFT JOIN channels c ON v.channel_id = c.id ORDER BY v.created_at DESC LIMIT ?');
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $videos = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $videos;
}

function fetch_channels(int $limit = 12): array
{
    $stmt = vidzone_db()->prepare('SELECT * FROM channels ORDER BY created_at DESC LIMIT ?');
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $channels = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $channels;
}

function fetch_channel(int $channelId): ?array
{
    $stmt = vidzone_db()->prepare('SELECT c.*, u.name AS owner_name FROM channels c LEFT JOIN users u ON c.owner_id = u.id WHERE c.id = ? LIMIT 1');
    $stmt->bind_param('i', $channelId);
    $stmt->execute();
    $channel = $stmt->get_result()->fetch_assoc() ?: null;
    $stmt->close();
    return $channel;
}

function fetch_channel_videos(int $channelId): array
{
    $stmt = vidzone_db()->prepare('SELECT * FROM videos WHERE channel_id = ? ORDER BY created_at DESC');
    $stmt->bind_param('i', $channelId);
    $stmt->execute();
    $videos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $videos;
}

function fetch_video(int $videoId): ?array
{
    $stmt = vidzone_db()->prepare('SELECT v.*, c.title AS channel_title, c.id AS channel_id FROM videos v LEFT JOIN channels c ON v.channel_id = c.id WHERE v.id = ? LIMIT 1');
    $stmt->bind_param('i', $videoId);
    $stmt->execute();
    $video = $stmt->get_result()->fetch_assoc() ?: null;
    $stmt->close();
    return $video;
}

function fetch_video_comments(int $videoId): array
{
    $stmt = vidzone_db()->prepare('SELECT cm.*, u.name AS user_name FROM comments cm LEFT JOIN users u ON cm.user_id = u.id WHERE cm.video_id = ? ORDER BY cm.created_at DESC');
    $stmt->bind_param('i', $videoId);
    $stmt->execute();
    $comments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $comments;
}

function create_comment(int $videoId, int $userId, string $content): bool
{
    $stmt = vidzone_db()->prepare('INSERT INTO comments (video_id, user_id, content) VALUES (?, ?, ?)');
    $stmt->bind_param('iis', $videoId, $userId, $content);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function fetch_notifications(int $userId): array
{
    $stmt = vidzone_db()->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $notifications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $notifications;
}

function mark_notifications_read(int $userId): void
{
    $stmt = vidzone_db()->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ?');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $stmt->close();
}

function fetch_user_channels(int $userId): array
{
    $stmt = vidzone_db()->prepare('SELECT * FROM channels WHERE owner_id = ?');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $channels = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $channels;
}

function create_channel(int $ownerId, string $title, string $description): bool
{
    $stmt = vidzone_db()->prepare('INSERT INTO channels (owner_id, title, description) VALUES (?, ?, ?)');
    $stmt->bind_param('iss', $ownerId, $title, $description);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function create_video(array $data): bool
{
    $stmt = vidzone_db()->prepare('INSERT INTO videos (channel_id, title, description, file_path, thumbnail_path, duration) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('isssss', $data['channel_id'], $data['title'], $data['description'], $data['file_path'], $data['thumbnail_path'], $data['duration']);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function is_subscribed(int $userId, int $channelId): bool
{
    $stmt = vidzone_db()->prepare('SELECT id FROM subscriptions WHERE user_id = ? AND channel_id = ? LIMIT 1');
    $stmt->bind_param('ii', $userId, $channelId);
    $stmt->execute();
    $exists = (bool) $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $exists;
}

function toggle_subscription(int $userId, int $channelId): void
{
    if (is_subscribed($userId, $channelId)) {
        $stmt = vidzone_db()->prepare('DELETE FROM subscriptions WHERE user_id = ? AND channel_id = ?');
        $stmt->bind_param('ii', $userId, $channelId);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt = vidzone_db()->prepare('INSERT INTO subscriptions (user_id, channel_id) VALUES (?, ?)');
        $stmt->bind_param('ii', $userId, $channelId);
        $stmt->execute();
        $stmt->close();
    }
}

function fetch_user_subscriptions(int $userId): array
{
    $stmt = vidzone_db()->prepare('SELECT c.* FROM subscriptions s INNER JOIN channels c ON s.channel_id = c.id WHERE s.user_id = ? ORDER BY c.title');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $channels = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $channels;
}

function fetch_ads(): array
{
    $result = vidzone_db()->query('SELECT * FROM ads ORDER BY created_at DESC LIMIT 3');
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function require_admin(): void
{
    $user = current_user();
    if (!$user || $user['role'] !== 'admin') {
        header('Location: ../login.php');
        exit;
    }
}
