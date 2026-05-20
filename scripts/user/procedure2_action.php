<?php
require_once 'db.php';
header('Content-Type: application/json');

$user_id = $conn->real_escape_string($_GET['user_id'] ?? '');
$limit   = (int)($_GET['limit'] ?? 3);
if ($limit < 1) $limit = 1;
if ($limit > 20) $limit = 20;

// Direct query instead of CALL for MariaDB compatibility
$sql = "SELECT
    dt.app_name,
    SUM(dt.time_spent) AS total_time_spent
FROM DistractionTime dt
JOIN DailyRecord dr ON dt.record_id = dr.record_id
WHERE dr.user_id = '$user_id'
GROUP BY dt.app_name
ORDER BY total_time_spent DESC
LIMIT $limit";

$result = $conn->query($sql);

$rows = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = [
            'app_name'        => $row['app_name'],
            'total_time_spent' => (int)$row['total_time_spent']
        ];
    }
}

echo json_encode($rows);