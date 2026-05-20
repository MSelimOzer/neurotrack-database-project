<?php
require_once 'db.php';

$user_id = $conn->real_escape_string($_GET['user_id'] ?? '');
if (!$user_id) { echo "<span class='err'>No user ID provided.</span>"; exit; }

// Use a direct query instead of CALL for MariaDB compatibility
$sql = "SELECT
    u.name AS user_name,
    u.total_score AS total_score,
    (SELECT recent_score FROM NeuroScore
     WHERE user_id = '$user_id'
     ORDER BY calculated_at DESC LIMIT 1) AS latest_neuro_score,
    ROUND((SELECT AVG(m.accuracy)
           FROM Memory m
           JOIN NeuroScore ns ON m.neuroscore_id = ns.neuroscore_id
           WHERE ns.user_id = '$user_id'), 2) AS avg_memory_accuracy,
    ROUND((SELECT AVG(a.accuracy)
           FROM Attention a
           JOIN NeuroScore ns ON a.neuroscore_id = ns.neuroscore_id
           WHERE ns.user_id = '$user_id'), 2) AS avg_attention_accuracy
FROM User u
WHERE u.user_id = '$user_id'";

$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    $fields = [
        'user_name'              => 'User Name',
        'total_score'            => 'Total Score',
        'latest_neuro_score'     => 'Latest NeuroScore',
        'avg_memory_accuracy'    => 'Avg Memory Accuracy (%)',
        'avg_attention_accuracy' => 'Avg Attention Accuracy (%)',
    ];
    foreach ($fields as $key => $label) {
        $val = htmlspecialchars($row[$key] ?? 'N/A');
        echo "<div class='row'><span class='label'>$label</span><span class='val'>$val</span></div>";
    }
} else {
    echo "<span class='err'>No data found for user ID: " . htmlspecialchars($user_id) . "</span>";
}