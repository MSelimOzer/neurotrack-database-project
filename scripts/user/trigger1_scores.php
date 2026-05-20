<?php
require_once 'db.php';
$res = $conn->query("SELECT user_id, name, total_score FROM user ORDER BY user_id");
while($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>" . htmlspecialchars($row['user_id']) . "</td>
        <td>" . htmlspecialchars($row['name']) . "</td>
        <td>" . $row['total_score'] . "</td>
    </tr>";
}