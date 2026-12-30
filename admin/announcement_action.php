<?php
require_once __DIR__ . '/../security.php';
app_require_admin();
require_once __DIR__ . '/../koneksaun.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  header('Allow: POST');
  exit('Method not allowed.');
}
app_require_csrf();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
$successMessage = '';

if ($id === false || $id === null) {
  $_SESSION['announcement_flash'] = ['type' => 'danger', 'message' => 'The requested announcement could not be found.'];
} else {
  try {
    if ($action === 'delete') {
      $statement = $konek->prepare('DELETE FROM tbla_avizu WHERE id_avizu = ?');
      $statement->bind_param('i', $id);
      $statement->execute();
      $successMessage = $statement->affected_rows > 0
        ? 'Announcement deleted successfully.'
        : 'Announcement was already unavailable.';
      $statement->close();
    } elseif ($action === 'status') {
      $status = isset($_POST['status']) && is_string($_POST['status']) ? $_POST['status'] : '';
      if (!in_array($status, ['draft', 'published', 'archived'], true)) {
        $_SESSION['announcement_flash'] = ['type' => 'danger', 'message' => 'Choose a valid announcement status.'];
      } else {
        $statement = $konek->prepare('UPDATE tbla_avizu SET status = ? WHERE id_avizu = ?');
        $statement->bind_param('si', $status, $id);
        $statement->execute();
        $successMessage = 'Announcement status updated.';
        $statement->close();
      }
    } else {
      $_SESSION['announcement_flash'] = ['type' => 'danger', 'message' => 'The requested action is not available.'];
    }

    if ($successMessage !== '') {
      $_SESSION['announcement_flash'] = ['type' => 'success', 'message' => $successMessage];
    }
  } catch (mysqli_sql_exception $exception) {
    error_log('Unable to process announcement action: ' . $exception->getMessage());
    $_SESSION['announcement_flash'] = ['type' => 'danger', 'message' => 'The announcement action failed. Please try again.'];
  }
}

header('Location: announcement_fosai.php');
exit;
