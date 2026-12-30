<?php
require_once __DIR__ . '/koneksaun.php';

$event = null;
$venueLocation = 'FECT Auditorium';
$loadError = false;
$eventId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($eventId !== false && $eventId !== null) {
    try {
        $eventStatement = $konek->prepare(
            "SELECT id_event, title, date, start, end, desk
             FROM book
             WHERE id_event = ? AND status = 'accept'
             LIMIT 1"
        );
        $eventStatement->bind_param('i', $eventId);
        $eventStatement->execute();
        $event = $eventStatement->get_result()->fetch_assoc() ?: null;
        $eventStatement->close();

        if ($event) {
            $venueResult = $konek->query('SELECT location FROM detail LIMIT 1');
            $venue = $venueResult->fetch_assoc();
            if ($venue && trim((string)$venue['location']) !== '') {
                $venueLocation = (string)$venue['location'];
            }
        }
    } catch (mysqli_sql_exception $exception) {
        error_log('Unable to load public event details: ' . $exception->getMessage());
        $loadError = true;
    }
}

if (!$event && !$loadError) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Event details at FECT Auditorium.">
    <link rel="icon" type="image/png" href="img/logofect.png?v=20261230-fect">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern.css?v=20261228-responsive">
    <title><?php echo $event ? htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') . ' | FECT Auditorium' : 'Event not found | FECT Auditorium'; ?></title>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include __DIR__ . '/header.php'; ?>
    <main class="flex-grow-1 public-detail-page">
        <div class="container py-5">
            <?php if ($loadError) { ?>
                <section class="detail-panel" role="status">
                    <h1>Event details are temporarily unavailable</h1>
                    <p>Please try again later.</p>
                </section>
            <?php } elseif (!$event) { ?>
                <section class="detail-panel" role="status">
                    <span class="section-index">404 / NOT FOUND</span>
                    <h1>Event not found</h1>
                    <p>This event is unavailable or is not publicly confirmed.</p>
                    <a class="btn btn-primary" href="index.php#upcoming-events">View upcoming events</a>
                </section>
            <?php } else { $eventTimestamp = strtotime($event['date']); ?>
                <article class="detail-panel event-detail-panel">
                    <a class="text-link detail-back-link" href="index.php#upcoming-events"><i class="bi bi-arrow-left"></i> Upcoming events</a>
                    <span class="section-index">FECT / CONFIRMED EVENT</span>
                    <h1><?php echo htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <div class="detail-meta-grid">
                        <div><span>Date</span><strong><?php echo date('l, d F Y', $eventTimestamp); ?></strong></div>
                        <div><span>Time</span><strong><?php echo htmlspecialchars(substr($event['start'], 0, 5), ENT_QUOTES, 'UTF-8'); ?> – <?php echo htmlspecialchars(substr($event['end'], 0, 5), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                        <div><span>Location</span><strong><?php echo htmlspecialchars($venueLocation, ENT_QUOTES, 'UTF-8'); ?></strong></div>
                    </div>
                    <div class="event-detail-description">
                        <h2>About this event</h2>
                        <p><?php echo nl2br(htmlspecialchars($event['desk'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')); ?></p>
                    </div>
                </article>
            <?php } ?>
        </div>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
