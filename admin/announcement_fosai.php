<?php
session_start();
if (($_SESSION['nivel'] ?? '') !== 'admin') {
  header('Location: index.php');
  exit;
}

include 'header.php';

$announcements = [];
$loadError = '';
try {
  $result = mysqli_query($konek, 'SELECT id_avizu, loron, titulu_avizu, deskrisaun_avizu, data_publika, user, status FROM tbla_avizu ORDER BY data_publika DESC, id_avizu DESC');
  while ($row = mysqli_fetch_assoc($result)) {
    $announcements[] = $row;
  }
} catch (mysqli_sql_exception $exception) {
  error_log('Unable to load announcements: ' . $exception->getMessage());
  $loadError = 'Announcements could not be loaded. Please try again or contact an administrator.';
}
?>

<section class="container-fluid px-0" style="max-width: 1200px;">
  <div class="card">
    <div class="card-body p-3 p-md-4">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
          <span class="section-index">CONTENT MANAGEMENT</span>
          <h1 class="h4 fw-bold mb-0">Announcements</h1>
        </div>
        <a class="btn btn-primary" href="announcement_aum.php">Create Announcement</a>
      </div>

      <?php if ($loadError !== '') { ?>
        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php } elseif ($announcements === []) { ?>
        <p class="text-body-secondary mb-0">No announcements yet.</p>
      <?php } else { ?>
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle mb-0">
            <thead>
              <tr>
                <th scope="col">Title</th>
                <th scope="col">Day</th>
                <th scope="col">Publication Date</th>
                <th scope="col">Author</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($announcements as $announcement) { ?>
                <tr>
                  <td>
                    <strong><?php echo htmlspecialchars($announcement['titulu_avizu'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    <div class="small text-body-secondary"><?php echo nl2br(htmlspecialchars($announcement['deskrisaun_avizu'], ENT_QUOTES, 'UTF-8')); ?></div>
                  </td>
                  <td><?php echo htmlspecialchars($announcement['loron'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($announcement['data_publika'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($announcement['user'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars(ucfirst($announcement['status']), ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      <?php } ?>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
