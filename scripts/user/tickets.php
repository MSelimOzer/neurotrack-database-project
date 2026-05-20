<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Support Tickets – NeuroTrack</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap');
  :root { --bg:#0d0f14; --surface:#161922; --border:#252a36; --accent:#00e5a0; --accent2:#7b61ff; --text:#e8eaf0; --muted:#6b7280; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; min-height:100vh; }
  header { border-bottom:1px solid var(--border); padding:1.2rem 2.5rem; display:flex; align-items:center; justify-content:space-between; }
  .logo { font-family:'Space Mono',monospace; font-size:1.1rem; color:var(--accent); }
  main { max-width:760px; margin:0 auto; padding:3rem 2rem; }
  h1 { font-family:'Space Mono',monospace; font-size:1.8rem; margin-bottom:2rem; }
  .top-bar { display:flex; align-items:center; gap:1rem; margin-bottom:2rem; flex-wrap:wrap; }
  select { background:var(--surface); border:1px solid var(--border); color:var(--text); padding:.55rem 1rem; border-radius:7px; font-size:.9rem; font-family:'DM Sans',sans-serif; outline:none; }
  select:focus { border-color:var(--accent); }
  button { cursor:pointer; border:1px solid var(--accent); background:transparent; color:var(--accent); padding:.55rem 1.1rem; border-radius:7px; font-size:.88rem; font-family:'DM Sans',sans-serif; font-weight:500; transition:background .2s,color .2s; }
  button:hover { background:var(--accent); color:#000; }
  a.new-btn { text-decoration:none; border:1px solid var(--accent2); color:var(--accent2); padding:.5rem 1.1rem; border-radius:7px; font-size:.88rem; font-weight:500; transition:background .2s,color .2s; }
  a.new-btn:hover { background:var(--accent2); color:#fff; }
  .ticket { background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:1.2rem 1.4rem; margin-bottom:.9rem; transition:border-color .2s; }
  .ticket:hover { border-color:var(--accent); }
  .ticket .status { font-size:.72rem; font-family:'Space Mono',monospace; color:var(--accent); margin-bottom:.4rem; }
  .ticket .body { font-size:.9rem; margin-bottom:.5rem; }
  .ticket .meta { color:var(--muted); font-size:.78rem; font-family:'Space Mono',monospace; }
  .ticket a { color:var(--accent2); font-size:.82rem; text-decoration:none; margin-top:.6rem; display:inline-block; }
  .ticket a:hover { text-decoration:underline; }
  .empty { color:var(--muted); padding:2rem 0; }
  a.back { color:var(--muted); text-decoration:none; font-size:.85rem; display:inline-block; margin-top:2rem; }
  a.back:hover { color:var(--text); }
</style>
</head>
<body>
<?php
require_once 'mongo.php';

$manager = get_mongo_collection();

// Get all usernames that have active tickets (for dropdown)
$filter  = ['status' => true];
$options = ['projection' => ['username' => 1, '_id' => 0]];
$query   = new MongoDB\Driver\Query($filter, $options);
$cursor  = $manager->executeQuery(MONGO_DB . '.' . MONGO_COL, $query);

$usernames = [];
foreach ($cursor as $doc) {
    $u = (array)$doc;
    if (!in_array($u['username'], $usernames)) $usernames[] = $u['username'];
}

$selected = $_POST['username'] ?? '';
$tickets  = [];

if ($selected) {
    $filter  = ['status' => true, 'username' => $selected];
    $query   = new MongoDB\Driver\Query($filter, []);
    $cursor  = $manager->executeQuery(MONGO_DB . '.' . MONGO_COL, $query);
    foreach ($cursor as $doc) {
        $tickets[] = (array)$doc;
    }
}
?>
<header>
  <span class="logo" style="font-family:'Space Mono',monospace">NeuroTrack</span>
  <span style="color:var(--muted);font-size:.8rem;font-family:'Space Mono',monospace">Support Tickets</span>
</header>

<main>
  <h1>Support Tickets</h1>

  <div class="top-bar">
    <form method="POST" style="display:flex;gap:.8rem;align-items:center;flex-wrap:wrap">
      <select name="username">
        <option value="">– Select username –</option>
        <?php foreach ($usernames as $u): ?>
          <option value="<?= htmlspecialchars($u) ?>" <?= $selected===$u?'selected':'' ?>><?= htmlspecialchars($u) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Select</button>
    </form>
    <a class="new-btn" href="ticket_create.php">+ Create a Ticket</a>
  </div>

  <div>
    <strong style="font-size:.9rem;color:var(--muted)">Results:</strong>
    <?php if ($selected && empty($tickets)): ?>
      <p class="empty">No active tickets for <strong><?= htmlspecialchars($selected) ?></strong>.</p>
    <?php elseif (!$selected): ?>
      <p class="empty" style="margin-top:.6rem">Select a username above to view tickets.</p>
    <?php else: ?>
      <?php foreach ($tickets as $t): ?>
        <div class="ticket">
          <div class="status">Status: Active</div>
          <div class="body"><?= htmlspecialchars(substr($t['body'] ?? $t['message'] ?? '', 0, 120)) ?></div>
          <div class="meta">Created At: <?= htmlspecialchars($t['created_at'] ?? '') ?> &nbsp;|&nbsp; Username: <?= htmlspecialchars($t['username'] ?? '') ?></div>
          <a href="ticket_detail.php?id=<?= (string)$t['_id'] ?>">View Details</a>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <a class="back" href="index.php">← Back to homepage</a>
</main>
</body>
</html>
