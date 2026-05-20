<?php
// trigger2_action.php
require_once 'db.php';

$case = $_GET['case'] ?? '';

function cleanup($conn, $id) {
    $conn->query("DELETE FROM NeuroScore WHERE neuroscore_id = '$id'");
}

if ($case == 1) {
    // Case 1: Insert with negative weekly_change → trigger should clamp to 0
    $ns_id = 'NTEST_N1';
    cleanup($conn, $ns_id);

    $conn->query("INSERT INTO NeuroScore (neuroscore_id, user_id, recent_score, weekly_change, calculated_at)
                  VALUES ('$ns_id', 'U002', 72, -5, CURDATE())");

    $row = $conn->query("SELECT weekly_change FROM NeuroScore WHERE neuroscore_id='$ns_id'")->fetch_assoc();
    $stored = $row ? (int)$row['weekly_change'] : 'N/A';

    echo "<span class='ok'>✓ Case 1 executed (weekly_change input = -5)</span>\n\n";
    echo "Inserted NeuroScore for U002 with weekly_change = -5.\n";
    echo "Stored weekly_change in DB: <strong>$stored</strong> (expected: 0)\n\n";
    echo ($stored === 0)
        ? "<span class='ok'>✓ Trigger fired correctly – negative value clamped to 0.</span>"
        : "<span class='err'>✗ Value was not clamped. Found: $stored (check trigger definition)</span>";

    cleanup($conn, $ns_id);

} elseif ($case == 2) {
    // Case 2: Insert with positive weekly_change → trigger should leave it untouched
    $ns_id = 'NTEST_N2';
    cleanup($conn, $ns_id);

    $conn->query("INSERT INTO NeuroScore (neuroscore_id, user_id, recent_score, weekly_change, calculated_at)
                  VALUES ('$ns_id', 'U004', 90, 4, CURDATE())");

    $row = $conn->query("SELECT weekly_change FROM NeuroScore WHERE neuroscore_id='$ns_id'")->fetch_assoc();
    $stored = $row ? (int)$row['weekly_change'] : 'N/A';

    echo "<span class='ok'>✓ Case 2 executed (weekly_change input = +4)</span>\n\n";
    echo "Inserted NeuroScore for U004 with weekly_change = +4.\n";
    echo "Stored weekly_change in DB: <strong>$stored</strong> (expected: 4)\n\n";
    echo ($stored === 4)
        ? "<span class='ok'>✓ Trigger behaved correctly – positive value preserved as 4.</span>"
        : "<span class='err'>✗ Unexpected value: $stored (check trigger definition)</span>";

    cleanup($conn, $ns_id);

} else {
    echo "<span class='err'>Unknown case.</span>";
}
