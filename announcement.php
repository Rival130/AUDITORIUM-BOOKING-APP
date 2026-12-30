<?php
require_once __DIR__ . '/koneksaun.php';
require_once __DIR__ . '/content.php';

$announcement = null;
$loadError = false;
$announcementId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($announcementId !== false && $announcementId !== null) {
    try {
        $announcementStatement = $konek->prepare(
            "SELECT id_avizu, titulu_avizu, deskrisaun_avizu, data_publika, user, priority
             FROM tbla_avizu
             WHERE id_avizu = ? AND status = 'published'
             LIMIT 1"
        );
        $announcementStatement->bind_param('i', $announcementId);
        $announcementStatement->execute();
        $announcement = $announcementStatement->get_result()->fetch_assoc() ?: null;
        $announcementStatement->close();
    } catch (mysqli_sql_exception $exception) {
        error_log('Unable to load public announcement details: ' . $exception->getMessage());
        $loadError = true;
    }
}

if (!$announcement && !$loadError) {
    http_response_code(404);
}
$priority = $announcement && in_array($announcement['priority'], ['normal', 'important', 'urgent'], true)
    ? $announcement['priority']
    : 'normal';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="FECT Auditorium announcement.">
    <link rel="icon" type="image/png" href="img/logofect.png?v=20261230-fect">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern.css?v=20261228-responsive">
    <title><?php echo $announcement ? htmlspecialchars($announcement['titulu_avizu'], ENT_QUOTES, 'UTF-8') . ' | FECT Announcement' : 'Announcement not found | FECT Auditorium'; ?></title>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include __DIR__ . '/header.php'; ?>
    <main class="flex-grow-1 public-detail-page">
        <div class="container py-5">
            <?php if ($loadError) { ?>
                <section class="detail-panel" role="status">
                    <h1>Announcement is temporarily unavailable</h1>
                    <p>Please try again later.</p>
                </section>
            <?php } elseif (!$announcement) { ?>
                <section class="detail-panel" role="status">
                    <span class="section-index">404 / NOT FOUND</span>
                    <h1>Announcement not found</h1>
                    <p>This announcement is unavailable or is not published.</p>
                    <a class="btn btn-primary" href="index.php#announcements">View announcements</a>
                </section>
            <?php } else { ?>
                <article class="detail-panel announcement-detail-panel priority-<?php echo htmlspecialchars($priority, ENT_QUOTES, 'UTF-8'); ?>">
                    <a class="text-link detail-back-link" href="index.php#announcements"><i class="bi bi-arrow-left"></i> Announcements</a>
                    <span class="priority-badge"><?php echo htmlspecialchars(ucfirst($priority), ENT_QUOTES, 'UTF-8'); ?></span>
                    <h1><?php echo htmlspecialchars($announcement['titulu_avizu'], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <div class="detail-published">
                        <time datetime="<?php echo htmlspecialchars($announcement['data_publika'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($announcement['data_publika'], ENT_QUOTES, 'UTF-8'); ?></time>
                        <span>By <?php echo htmlspecialchars($announcement['user'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <div class="announcement-rich-content"><?php echo app_sanitize_rich_text($announcement['deskrisaun_avizu']); ?></div>
                </article>
            <?php } ?>
        </div>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
