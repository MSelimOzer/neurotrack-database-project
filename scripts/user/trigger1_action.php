<?php
// trigger1_action.php – handles AJAX calls from trigger1.php
require_once 'db.php';

$case = $_GET['case'] ?? '';

if ($case == 1) {
    // Case 1: Insert a neuroscore with recent_score >= 80 → trigger awards +10
    $ns_id = 'NTEST_H';
    $conn->query("DELETE FROM neuroscore WHERE neuroscore_id = '$ns_id'");

    $before = $conn->query("SELECT total_score FROM user WHERE user_id='U001'")->fetch_assoc()['total_score'];

    $conn->query("INSERT INTO neuroscore (neuroscore_id, user_id, recent_score, weekly_change, calculated_at)
                  VALUES ('$ns_id', 'U001', 85, 2, CURDATE())");

    $after = $conn->query("SELECT total_score FROM user WHERE user_id='U001'")->fetch_assoc()['total_score'];
    $diff  = $after - $before;

    echo "<span class='ok'>✓ Case 1 executed (recent_score = 85 ≥ 80)</span>\n\n";
    echo "User U001 (Ali Yilmaz) total_score:\n";
    echo "  Before insert: <strong>$before</strong>\n";
    echo "  After  insert: <strong>$after</strong>\n";
    echo "  Change       : <strong>+$diff points</strong> (expected +10)\n\n";
    echo ($diff === 10)
        ? "<span class='ok'>✓ Trigger fired correctly – awarded 10 points.</span>"
        : "<span class='err'>✗ Unexpected change: $diff (check trigger definition)</span>";

} elseif ($case == 2) {
    // Case 2: Insert a neuroscore with recent_score < 80 → trigger awards +5
    $ns_id = 'NTEST_L';
    $conn->query("DELETE FROM neuroscore WHERE neuroscore_id = '$ns_id'");

    $before = $conn->query("SELECT total_score FROM user WHERE user_id='U003'")->fetch_assoc()['total_score'];

    $conn->query("INSERT INTO neuroscore (neuroscore_id, user_id, recent_score, weekly_change, calculated_at)
                  VALUES ('$ns_id', 'U003', 65, 1, CURDATE())");

    $after = $conn->query("SELECT total_score FROM user WHERE user_id='U003'")->fetch_assoc()['total_score'];
    $diff  = $after - $before;

    echo "<span class='ok'>✓ Case 2 executed (recent_score = 65 &lt; 80)</span>\n\n";
    echo "User U003 (Mehmet Kaya) total_score:\n";
    echo "  Before insert: <strong>$before</strong>\n";
    echo "  After  insert: <strong>$after</strong>\n";
    echo "  Change       : <strong>+$diff points</strong> (expected +5)\n\n";
    echo ($diff === 5)
        ? "<span class='ok'>✓ Trigger fired correctly – awarded 5 points.</span>"
        : "<span class='err'>✗ Unexpected change: $diff (check trigger definition)</span>";

} else {
    echo "<span class='err'>Unknown case.</span>";
}