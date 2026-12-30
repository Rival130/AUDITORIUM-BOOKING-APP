<?php
require_once __DIR__ . '/../security.php';
app_require_admin();
require_once __DIR__ . '/../koneksaun.php';

$decodedId = isset($_GET['id']) && is_string($_GET['id']) ? base64_decode($_GET['id'], true) : false;
$idSource = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : $decodedId;
$id = filter_var($idSource, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$user = null;
$message = '';

if ($id !== false && $id !== null) {
  try {
    $select = $konek->prepare('SELECT id_user, username, email, nivel FROM user WHERE id_user = ? LIMIT 1');
    $select->bind_param('i', $id);
    $select->execute();
    $user = $select->get_result()->fetch_assoc() ?: null;
    $select->close();
  } catch (mysqli_sql_exception $exception) {
    error_log('Unable to load account for editing: ' . $exception->getMessage());
    $message = 'The account could not be loaded. Please try again later.';
  }
}

if (!$user && $message === '') {
  http_response_code(404);
  $message = 'Account not found.';
}

$values = $user ? [
  'username' => $user['username'],
  'email' => $user['email'],
  'nivel' => $user['nivel'],
] : ['username' => '', 'email' => '', 'nivel' => 'normal'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
  app_require_csrf();
  $values['username'] = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
  $values['email'] = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
  $values['nivel'] = isset($_POST['nivel']) && is_string($_POST['nivel']) ? $_POST['nivel'] : '';
  $newPassword = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

  if ($values['username'] === '' || strlen($values['username']) > 5000) {
    $message = 'Enter a username of 1–5000 characters.';
  } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 500) {
    $message = 'Enter a valid email address.';
  } elseif (!in_array($values['nivel'], ['admin', 'normal'], true)) {
    $message = 'Choose a valid account level.';
  } elseif ((int)$id === (int)($_SESSION['id'] ?? 0) && $values['nivel'] !== 'admin') {
    $message = 'You cannot remove your own administrator access.';
  } elseif ($newPassword !== '' && (strlen($newPassword) < 12 || strlen($newPassword) > 500)) {
    $message = 'A new password must be at least 12 characters.';
  }

  if ($message === '') {
    try {
      $duplicate = $konek->prepare('SELECT id_user FROM user WHERE (username = ? OR email = ?) AND id_user <> ? LIMIT 1');
      $duplicate->bind_param('ssi', $values['username'], $values['email'], $id);
      $duplicate->execute();
      $duplicate->store_result();
      $hasDuplicate = $duplicate->num_rows > 0;
      $duplicate->close();

      if ($hasDuplicate) {
        $message = 'Another account already uses that username or email.';
      } elseif ($newPassword !== '') {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $update = $konek->prepare('UPDATE user SET username = ?, email = ?, nivel = ?, password = ? WHERE id_user = ?');
        $update->bind_param('ssssi', $values['username'], $values['email'], $values['nivel'], $passwordHash, $id);
        $update->execute();
        $update->close();
      } else {
        $update = $konek->prepare('UPDATE user SET username = ?, email = ?, nivel = ? WHERE id_user = ?');
        $update->bind_param('sssi', $values['username'], $values['email'], $values['nivel'], $id);
        $update->execute();
        $update->close();
      }

      if ($message === '') {
        $_SESSION['user_flash'] = ['type' => 'success', 'message' => 'Account updated successfully.'];
        header('Location: user_fosai.php');
        exit;
      }
    } catch (mysqli_sql_exception $exception) {
      error_log('Unable to update account: ' . $exception->getMessage());
      $message = 'The account could not be updated. Please try again.';
    }
  }
}

include __DIR__ . '/header.php';
?>
<div class="container-fluid px-0" style="max-width: 1200px;">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
          <h1 class="h4 fw-bold border-bottom pb-3 mb-4">Edit User</h1>
          <?php if ($message !== '') { ?>
            <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
          <?php } ?>
          <?php if ($user) { ?>
          <form method="post" data-confirm data-confirm-title="Save account changes?" data-confirm-message="Update this user's account details?" data-confirm-button="Save Changes">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
            <div class="mb-3">
              <label for="username" class="form-label fw-semibold">Username</label>
              <input id="username" type="text" class="form-control" name="username" maxlength="5000" required value="<?php echo htmlspecialchars($values['username'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="mb-3">
              <label for="email" class="form-label fw-semibold">Email</label>
              <input id="email" type="email" class="form-control" name="email" maxlength="500" required value="<?php echo htmlspecialchars($values['email'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="mb-3">
              <label for="password" class="form-label fw-semibold">Set New Password</label>
              <input id="password" type="password" class="form-control" name="password" minlength="12" maxlength="500" autocomplete="new-password">
              <div class="form-text">Leave blank to keep the current password. Passwords are never displayed here.</div>
            </div>
            <div class="mb-4">
              <label for="nivel" class="form-label fw-semibold">Account Level</label>
              <select id="nivel" class="form-select" name="nivel" required>
                <option value="admin" <?php echo $values['nivel'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="normal" <?php echo $values['nivel'] === 'normal' ? 'selected' : ''; ?>>Normal</option>
              </select>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-primary px-4">Save Changes</button>
              <a href="user_fosai.php" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
          </form>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
