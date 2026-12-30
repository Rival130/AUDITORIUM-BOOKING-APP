<?php
require_once __DIR__ . '/../security.php';
app_start_session();
require_once '../koneksaun.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if (($_SESSION['nivel'] ?? '') !== 'admin' || (int)($_SESSION['id'] ?? 0) < 1) {
    respond(403, ['error' => 'Administrator access is required.']);
}

if (!($konek instanceof mysqli)) {
    respond(500, ['error' => 'Database connection is unavailable.']);
}

$tableConfigs = [
    'book' => [
        'table' => 'book',
        'id' => 'id_event',
        'columns' => ['id_event', 'title', 'responsavel', 'phone_nu', 'date', 'start', 'end', 'desk', 'status'],
        'search' => ['id_event', 'title', 'responsavel', 'phone_nu', 'date', 'start', 'end', 'desk', 'status'],
        'sort' => ['id_event', 'title', 'responsavel', 'phone_nu', 'date', 'start', 'end', 'desk', 'status'],
        'editable' => ['title', 'responsavel', 'phone_nu', 'date', 'start', 'end', 'desk', 'status'],
        'bulk_field' => 'status',
        'bulk_values' => ['accept', 'not_accept'],
    ],
    'user' => [
        'table' => 'user',
        'id' => 'id_user',
        'columns' => ['id_user', 'username', 'email', 'nivel'],
        'search' => ['id_user', 'username', 'email', 'nivel'],
        'sort' => ['id_user', 'username', 'email', 'nivel'],
        'editable' => ['username', 'email', 'nivel'],
        'bulk_field' => 'nivel',
        'bulk_values' => ['admin', 'normal'],
    ],
];

$entity = (string)($_GET['entity'] ?? $_POST['entity'] ?? '');
if (!isset($tableConfigs[$entity])) {
    respond(400, ['error' => 'Invalid table.']);
}
$config = $tableConfigs[$entity];
$table = $config['table'];
$idColumn = $config['id'];

function bindValues(mysqli_stmt $stmt, string $types, array $values): void
{
    if ($types === '') {
        return;
    }
    $args = [$types];
    foreach ($values as $key => $value) {
        $args[] = &$values[$key];
    }
    call_user_func_array([$stmt, 'bind_param'], $args);
}

function validDateFilter(string $value): bool
{
    if ($value === '') {
        return true;
    }
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}

function textLength(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = trim((string)($_GET['q'] ?? ''));
    $status = trim((string)($_GET['status'] ?? ''));
    $dateFrom = trim((string)($_GET['date_from'] ?? ''));
    $dateTo = trim((string)($_GET['date_to'] ?? ''));
    $role = trim((string)($_GET['role'] ?? ''));
    if (textLength($query) > 200) {
        respond(422, ['error' => 'Search text must be 200 characters or fewer.']);
    }
    $sort = (string)($_GET['sort'] ?? $idColumn);
    $direction = strtolower((string)($_GET['direction'] ?? 'desc')) === 'asc' ? 'ASC' : 'DESC';
    $limit = filter_var($_GET['limit'] ?? 30, FILTER_VALIDATE_INT);
    $offset = filter_var($_GET['offset'] ?? 0, FILTER_VALIDATE_INT);
    $limit = max(1, min(50, $limit === false ? 30 : $limit));
    $offset = max(0, $offset === false ? 0 : $offset);
    if (!in_array($sort, $config['sort'], true)) {
        $sort = $idColumn;
    }
    if (!validDateFilter($dateFrom) || !validDateFilter($dateTo) || ($dateFrom !== '' && $dateTo !== '' && $dateFrom > $dateTo)) {
        respond(400, ['error' => 'Choose a valid date range.']);
    }

    $conditions = [];
    $values = [];
    $types = '';
    if ($query !== '') {
        $escaped = '%' . addcslashes($query, '\\%_') . '%';
        $searchConditions = [];
        foreach ($config['search'] as $column) {
            $searchConditions[] = "`$column` LIKE ?";
            $values[] = $escaped;
            $types .= 's';
        }
        $conditions[] = '(' . implode(' OR ', $searchConditions) . ')';
    }
    if ($entity === 'book' && in_array($status, ['accept', 'not_accept'], true)) {
        $conditions[] = '`status` = ?';
        $values[] = $status;
        $types .= 's';
    } elseif ($entity === 'user' && in_array($role, ['admin', 'normal'], true)) {
        $conditions[] = '`nivel` = ?';
        $values[] = $role;
        $types .= 's';
    }
    if ($entity === 'book' && $dateFrom !== '') {
        $conditions[] = '`date` >= ?';
        $values[] = $dateFrom;
        $types .= 's';
    }
    if ($entity === 'book' && $dateTo !== '') {
        $conditions[] = '`date` <= ?';
        $values[] = $dateTo;
        $types .= 's';
    }
    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';

    $countStmt = $konek->prepare("SELECT COUNT(*) AS total FROM `$table`$where");
    if (!$countStmt) {
        respond(500, ['error' => 'Unable to prepare table query.']);
    }
    bindValues($countStmt, $types, $values);
    if (!$countStmt->execute()) {
        respond(500, ['error' => 'Unable to load table records.']);
    }
    $total = (int)$countStmt->get_result()->fetch_assoc()['total'];
    $countStmt->close();

    $selectColumns = implode(', ', array_map(static fn($column) => "`$column`", $config['columns']));
    $stmt = $konek->prepare("SELECT $selectColumns FROM `$table`$where ORDER BY `$sort` $direction, `$idColumn` DESC LIMIT ? OFFSET ?");
    if (!$stmt) {
        respond(500, ['error' => 'Unable to prepare table records.']);
    }
    $rowValues = $values;
    $rowValues[] = $limit;
    $rowValues[] = $offset;
    bindValues($stmt, $types . 'ii', $rowValues);
    if (!$stmt->execute()) {
        respond(500, ['error' => 'Unable to load table records.']);
    }
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $stmt->close();
    respond(200, [
        'rows' => $rows,
        'total' => $total,
        'offset' => $offset,
        'limit' => $limit,
        'has_more' => $offset + count($rows) < $total,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: GET, POST');
    respond(405, ['error' => 'Method not allowed.']);
}

$csrf = (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
$sessionToken = (string)($_SESSION['admin_table_csrf'] ?? '');
if ($csrf === '' || $sessionToken === '' || !hash_equals($sessionToken, $csrf)) {
    respond(403, ['error' => 'Your session token expired. Refresh the page and try again.']);
}

$payload = json_decode(file_get_contents('php://input'), true);
if (!is_array($payload)) {
    respond(400, ['error' => 'Invalid request body.']);
}

$action = (string)($payload['action'] ?? '');
if ($action === 'update') {
    $id = filter_var($payload['id'] ?? null, FILTER_VALIDATE_INT);
    $field = (string)($payload['field'] ?? '');
    $value = $payload['value'] ?? null;
    if (!$id || $id < 1 || !in_array($field, $config['editable'], true) || !is_string($value)) {
        respond(400, ['error' => 'Invalid field update.']);
    }
    if ($entity === 'book') {
        $limits = ['title' => 500, 'responsavel' => 500, 'phone_nu' => 20, 'desk' => 1000];
        if (isset($limits[$field]) && (trim($value) === '' || textLength($value) > $limits[$field])) {
            respond(422, ['error' => 'Enter a value within the allowed length.']);
        }
        if ($field === 'date' && !validDateFilter($value)) {
            respond(422, ['error' => 'Enter a valid event date.']);
        }
        if (in_array($field, ['start', 'end'], true)) {
            $time = DateTime::createFromFormat('!H:i:s', strlen($value) === 5 ? $value . ':00' : $value);
            if ($time === false || $time->format('H:i:s') !== (strlen($value) === 5 ? $value . ':00' : $value)) {
                respond(422, ['error' => 'Enter a valid event time.']);
            }
        }
        if ($field === 'status' && !in_array($value, $config['bulk_values'], true)) {
            respond(422, ['error' => 'Choose a valid booking status.']);
        }
        if (in_array($field, ['date', 'start', 'end'], true)) {
            $currentStatement = $konek->prepare('SELECT date, start, end FROM book WHERE id_event = ? LIMIT 1');
            $currentStatement->bind_param('i', $id);
            $currentStatement->execute();
            $current = $currentStatement->get_result()->fetch_assoc();
            $currentStatement->close();
            if (!$current) {
                respond(404, ['error' => 'The event no longer exists.']);
            }

            $nextDate = $field === 'date' ? $value : $current['date'];
            $nextStart = $field === 'start'
                ? (strlen($value) === 5 ? $value . ':00' : $value)
                : $current['start'];
            $nextEnd = $field === 'end'
                ? (strlen($value) === 5 ? $value . ':00' : $value)
                : $current['end'];
            if ($nextEnd <= $nextStart) {
                respond(422, ['error' => 'The event end time must be after its start time.']);
            }
            if ($field === 'date') {
                $dateCheck = $konek->prepare('SELECT id_event FROM book WHERE date = ? AND id_event <> ? LIMIT 1');
                $dateCheck->bind_param('si', $nextDate, $id);
                $dateCheck->execute();
                $dateCheck->store_result();
                $dateIsBooked = $dateCheck->num_rows > 0;
                $dateCheck->close();
                if ($dateIsBooked) {
                    respond(422, ['error' => 'Another event or booking already exists for that date.']);
                }
            }
        }
    } else {
        if (trim($value) === '' || textLength($value) > ($field === 'username' ? 5000 : 500)) {
            respond(422, ['error' => 'Enter a value within the allowed length.']);
        }
        if ($field === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            respond(422, ['error' => 'Enter a valid email address.']);
        }
        if ($field === 'nivel' && !in_array($value, $config['bulk_values'], true)) {
            respond(422, ['error' => 'Choose a valid account level.']);
        }
        if ($field === 'nivel' && $id === (int)($_SESSION['id'] ?? 0)) {
            respond(403, ['error' => 'You cannot change your own account level here.']);
        }
    }
    $stmt = $konek->prepare("UPDATE `$table` SET `$field` = ? WHERE `$idColumn` = ?");
    if (!$stmt) {
        respond(500, ['error' => 'Unable to prepare update.']);
    }
    $stmt->bind_param('si', $value, $id);
    if (!$stmt->execute()) {
        $stmt->close();
        respond(500, ['error' => 'The update could not be saved.']);
    }
    $stmt->close();
    respond(200, ['success' => true, 'value' => $value]);
}

if ($action !== 'bulk') {
    respond(400, ['error' => 'Unknown action.']);
}

$ids = $payload['ids'] ?? null;
$bulkAction = (string)($payload['bulk_action'] ?? '');
if (!is_array($ids) || count($ids) < 1 || count($ids) > 100) {
    respond(400, ['error' => 'Select between 1 and 100 records.']);
}
$validatedIds = [];
foreach ($ids as $candidateId) {
    $valid = filter_var($candidateId, FILTER_VALIDATE_INT);
    if ($valid === false || $valid < 1) {
        respond(400, ['error' => 'The selected records are invalid.']);
    }
    $validatedIds[] = $valid;
}
$ids = array_values(array_unique($validatedIds));
if (!$ids) {
    respond(400, ['error' => 'The selected records are invalid.']);
}
if ($entity === 'user' && in_array((int)($_SESSION['id'] ?? 0), $ids, true) && in_array($bulkAction, ['delete', 'role'], true)) {
    respond(403, ['error' => 'Your own account cannot be deleted or changed with a bulk action.']);
}

if ($bulkAction === 'delete') {
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $konek->prepare("DELETE FROM `$table` WHERE `$idColumn` IN ($placeholders)");
    if (!$stmt) {
        respond(500, ['error' => 'Unable to prepare deletion.']);
    }
    bindValues($stmt, str_repeat('i', count($ids)), $ids);
    $konek->begin_transaction();
    if (!$stmt->execute()) {
        $konek->rollback();
        $stmt->close();
        respond(500, ['error' => 'The selected records could not be deleted.']);
    }
    $deleted = $stmt->affected_rows;
    $stmt->close();
    $konek->commit();
    respond(200, ['success' => true, 'affected' => $deleted]);
}

$expectedBulkAction = $entity === 'book' ? 'status' : 'role';
if ($bulkAction !== $expectedBulkAction || !in_array(($payload['value'] ?? null), $config['bulk_values'], true)) {
    respond(400, ['error' => 'This bulk action is not available for the selected table.']);
}
$value = (string)$payload['value'];
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$bulkColumn = $config['bulk_field'];
$stmt = $konek->prepare("UPDATE `$table` SET `$bulkColumn` = ? WHERE `$idColumn` IN ($placeholders)");
if (!$stmt) {
    respond(500, ['error' => 'Unable to prepare bulk update.']);
}
$bulkValues = array_merge([$value], $ids);
bindValues($stmt, 's' . str_repeat('i', count($ids)), $bulkValues);
$konek->begin_transaction();
if (!$stmt->execute()) {
    $konek->rollback();
    $stmt->close();
    respond(500, ['error' => 'The selected records could not be updated.']);
}
$affected = $stmt->affected_rows;
$stmt->close();
$konek->commit();
respond(200, ['success' => true, 'affected' => $affected]);
