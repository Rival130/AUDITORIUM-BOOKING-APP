<?php
require_once '../koneksaun.php';

$announcements = [];
$result = mysqli_query(
    $konek,
    "SELECT data_publika, titulu_avizu, user
     FROM tbla_avizu
     WHERE status <> 'draft'
     ORDER BY data_publika DESC, id_avizu DESC"
);
while ($row = mysqli_fetch_assoc($result)) {
    $announcements[] = $row;
}
?>

<section id="announcements" class="container py-5">
    <div class="mb-4">
        <div class="section-kicker mb-2">From FECT</div>
        <h2 class="h3 fw-bold mb-1">Announcements</h2>
        <p class="text-body-secondary mb-0">Updates and notices from the auditorium.</p>
    </div>

    <?php if ($announcements === []) { ?>
        <p class="text-body-secondary mb-0">There are no announcements at this time.</p>
    <?php } else { ?>
        <div class="row g-4 row-cols-1 row-cols-md-2">
            <?php foreach ($announcements as $announcement) { ?>
                <div class="col">
                    <article class="card h-100 rounded-4">
                        <div class="card-body p-4">
                            <div class="small text-body-secondary mb-2">
                                <?php echo htmlspecialchars($announcement['data_publika'], ENT_QUOTES, 'UTF-8'); ?>
                                &middot;
                                <?php echo htmlspecialchars($announcement['user'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <h3 class="h5 fw-bold"><?php echo htmlspecialchars($announcement['titulu_avizu'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        </div>
                    </article>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</section>
