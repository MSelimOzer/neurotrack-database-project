<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin – NeuroTrack</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap');
  :root { --bg:#0d0f14; --surface:#161922; --border:#252a36; --accent:#ff9f43; --accent2:#7b61ff; --text:#e8eaf0; --muted:#6b7280; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; min-height:100vh; }
  header { border-bottom:1px solid var(--border); padding:1.2rem 2.5rem; display:flex; align-items:center; justify-content:space-between; }
  .logo { font-family:'Space Mono',monospace; font-size:1.1rem; color:var(--accent); }
  .admin-badge { background:#2a1f00; border:1px solid var(--accent); color:var(--accent); padding:.25rem .7rem; border-radius:20px; font-size:.72rem; font-family:'Space Mono',monospace; }
  main { max-width:800px; margin:0 auto; padding:3rem 2rem; }
  h1 { font-family:'Space Mono',monospace; font-size:1.8rem; margin-bottom:.4rem; }
  .subtitle { color:var(--muted); font-size:.88rem; margin-bottom:2.5rem; }
  .ticket { background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:1.2rem 1.4rem; margin-bottom:.9rem; transition:border-color .2s; }
  .ticket:hover { border-color:var(--accent); }
  .ticket .status { font-size:.72rem; font-family:'Space Mono',monospace; color:var(--accent); margin-bottom:.4rem; }
  .ticket .body { font-size:.9rem; margin-bottom:.5rem; }
  .ticket .meta { color:var(--muted); font-size:.78rem; font-family:'Space Mono',monospace; }
  .ticket a { color:var(--accent2); font-size:.82rem; text-decoration:none; margin-top:.6rem; display:inline-block; }
  .ticket a:hover { text-decoration:underline; }
  .empty { color:var(--muted); padding:2rem 0; font-size:.9rem; }
  h2 { font-family:'Space Mono',monospace; font-size:.7rem; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:1rem; display:flex; align-items:center; gap:.6rem; }
  h2::after { content:''; flex:1; height:1px; background:var(--border); }
</style>
</head>
<body>
<?php require_once 'mongo.php'; ?>
<header>
  <span class="logo" style="font-family:'Space Mono',monospace">NeuroTrack</span>
  <span class="admin-badge">ADMIN</span>
</header>

<main>
  <h1>Admin Dashboard</h1>
  <p class="subtitle">All active support tickets across all users.</p>

  <h2>Active Tickets</h2>

  <?php
  $manager = get_mongo_collection();
  $filter  = ['status' => true];
  $options = ['sort' => ['created_at' => -1]];
  $query   = new MongoDB\Driver\Query($filter, $options);
  $cursor  = $manager->executeQuery(MONGO_DB . '.' . MONGO_COL, $query);

  $tickets = [];
  foreach ($cursor as $doc) $tickets[] = (array)$doc;

  if (empty($tickets)):
  ?>
    <p class="empty">No active tickets at the moment.</p>
  <?php else: ?>
    <?php foreach ($tickets as $t): ?>
      <div class="ticket">
        <div class="status">Status: Active</div>
        <div class="body"><?= htmlspecialchars(substr($t['body'] ?? $t['message'] ?? '', 0, 140)) ?></div>
        <div class="meta">
          Created At: <?= htmlspecialchars($t['created_at'] ?? '') ?> &nbsp;|&nbsp;
          Username: <strong><?= htmlspecialchars($t['username'] ?? '') ?></strong> &nbsp;|&nbsp;
          Comments: <?= count((array)($t['comments'] ?? [])) ?>
        </div>
        <a href="ticket_detail.php?id=<?= (string)$t['_id'] ?>">View Details</a>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</main>
</body>
</html>
