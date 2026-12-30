<?php
require_once __DIR__ . '/../content.php';

$announcements = [];
$loadError = false;
try {
    $statement = $konek->prepare(
        "SELECT id_avizu, data_publika, titulu_avizu, deskrisaun_avizu, user, priority
         FROM tbla_avizu
         WHERE status = 'published'
         ORDER BY data_publika DESC, id_avizu DESC
         LIMIT 3"
    );
    $statement->execute();
    $result = $statement->get_result();
    while ($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }
    $statement->close();
} catch (mysqli_sql_exception $exception) {
    error_log('Unable to load user dashboard announcements: ' . $exception->getMessage());
    $loadError = true;
}
?>

<section id="announcements" class="container py-5">
    <div class="mb-4">
        <div class="section-kicker mb-2">From FECT</div>
        <h2 class="h3 fw-bold mb-1">Announcements</h2>
        <p class="text-body-secondary mb-0">Updates and notices from the auditorium.</p>
    </div>

    <?php if ($loadError) { ?>
        <div class="alert alert-warning" role="status">Announcements are temporarily unavailable.</div>
    <?php } elseif ($announcements === []) { ?>
        <p class="text-body-secondary mb-0">There are no announcements at this time.</p>
    <?php } else { ?>
        <div class="row g-4 row-cols-1 row-cols-md-2">
            <?php foreach ($announcements as $announcement) { ?>
                <div class="col">
                    <article class="card h-100 rounded-4">
                        <div class="card-body p-4">
                            <?php $priority = in_array($announcement['priority'], ['normal', 'important', 'urgent'], true) ? $announcement['priority'] : 'normal'; ?>
                            <div class="small text-body-secondary mb-2">
                                <time datetime="<?php echo htmlspecialchars($announcement['data_publika'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($announcement['data_publika'], ENT_QUOTES, 'UTF-8'); ?></time>
                                &middot; <?php echo htmlspecialchars($announcement['user'], ENT_QUOTES, 'UTF-8'); ?>
                                &middot; <?php echo htmlspecialchars(ucfirst($priority), ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <h3 class="h5 fw-bold"><a href="../announcement.php?id=<?php echo (int)$announcement['id_avizu']; ?>"><?php echo htmlspecialchars($announcement['titulu_avizu'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
                            <p><?php echo htmlspecialchars(app_rich_text_excerpt($announcement['deskrisaun_avizu']), ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php if (app_rich_text_has_more($announcement['deskrisaun_avizu'])) { ?>
                                <a href="../announcement.php?id=<?php echo (int)$announcement['id_avizu']; ?>" class="fw-bold">Read More <i class="bi bi-arrow-up-right"></i></a>
                            <?php } ?>
                        </div>
                    </article>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</section>
