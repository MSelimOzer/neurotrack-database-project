<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Ticket Details – NeuroTrack</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap');
  :root { --bg:#0d0f14; --surface:#161922; --border:#252a36; --accent:#ff9f43; --accent2:#7b61ff; --text:#e8eaf0; --muted:#6b7280; --danger:#ff4d6d; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; min-height:100vh; }
  header { border-bottom:1px solid var(--border); padding:1.2rem 2.5rem; display:flex; align-items:center; justify-content:space-between; }
  .logo { font-family:'Space Mono',monospace; font-size:1.1rem; color:var(--accent); }
  .admin-badge { background:#2a1f00; border:1px solid var(--accent); color:var(--accent); padding:.25rem .7rem; border-radius:20px; font-size:.72rem; font-family:'Space Mono',monospace; }
  main { max-width:680px; margin:0 auto; padding:3rem 2rem; }
  .actions-bar { display:flex; gap:.8rem; margin-bottom:2rem; flex-wrap:wrap; }
  button.resolve { cursor:pointer; border:1px solid var(--danger); background:transparent; color:var(--danger); padding:.5rem 1.2rem; border-radius:7px; font-size:.88rem; font-family:'DM Sans',sans-serif; font-weight:500; transition:background .2s,color .2s; }
  button.resolve:hover { background:var(--danger); color:#fff; }
  h1 { font-family:'Space Mono',monospace; font-size:1.5rem; margin-bottom:1.5rem; }
  .detail-card { background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:1.4rem; margin-bottom:1.5rem; }
  .detail-card .row { display:flex; gap:1rem; padding:.5rem 0; border-bottom:1px solid var(--border); font-size:.9rem; }
  .detail-card .row:last-child { border-bottom:none; }
  .detail-card .lbl { color:var(--muted); min-width:120px; font-family:'Space Mono',monospace; font-size:.8rem; }
  .comments-box { background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:1.2rem 1.4rem; margin-bottom:1.5rem; }
  .comments-box h2 { font-family:'Space Mono',monospace; font-size:.8rem; letter-spacing:.1em; text-transform:uppercase; color:var(--muted); margin-bottom:1rem; }
  .comment { background:#1e2230; border-radius:7px; padding:.8rem 1rem; margin-bottom:.7rem; font-size:.86rem; line-height:1.5; }
  .comment.admin-comment { border-left:3px solid var(--accent); }
  .comment .cmeta { color:var(--muted); font-size:.75rem; font-family:'Space Mono',monospace; margin-bottom:.3rem; }
  textarea { width:100%; background:var(--bg); border:1px solid var(--border); color:var(--text); padding:.7rem 1rem; border-radius:7px; font-size:.9rem; font-family:'DM Sans',sans-serif; outline:none; resize:vertical; min-height:80px; transition:border-color .2s; margin-bottom:.7rem; display:block; }
  textarea:focus { border-color:var(--accent); }
  button.add-comment { cursor:pointer; background:var(--accent2); border:none; color:#fff; padding:.55rem 1.4rem; border-radius:7px; font-size:.88rem; font-weight:700; }
  button.add-comment:hover { opacity:.85; }
  .no-comments { color:var(--muted); font-size:.85rem; }
  .msg { color:#00e5a0; font-family:'Space Mono',monospace; font-size:.85rem; margin-bottom:.8rem; }
  .msg-err { color:var(--danger); }
  a.back { color:var(--muted); text-decoration:none; font-size:.85rem; display:inline-block; margin-top:1rem; }
  a.back:hover { color:var(--text); }
  .resolved-notice { background:#2a1520; border:1px solid var(--danger); border-radius:8px; padding:1rem 1.2rem; margin-bottom:1.5rem; color:var(--danger); font-size:.88rem; }
</style>
</head>
<body>
<?php
require_once 'mongo.php';

$id  = $_GET['id'] ?? '';
$msg = '';
$msgClass = 'msg';

if (!$id) { echo '<p style="color:red;padding:2rem">No ticket ID provided.</p>'; exit; }

$manager = get_mongo_collection();
$oid     = new MongoDB\BSON\ObjectId($id);

// Handle resolve
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resolve'])) {
    $bulk = new MongoDB\Driver\BulkWrite();
    $bulk->update(['_id' => $oid], ['$set' => ['status' => false]]);
    $manager->executeBulkWrite(MONGO_DB . '.' . MONGO_COL, $bulk);
    header('Location: index.php');
    exit;
}

// Handle admin comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $comment = trim($_POST['comment']);
    if ($comment) {
        $bulk = new MongoDB\Driver\BulkWrite();
        $bulk->update(
            ['_id' => $oid],
            ['$push' => ['comments' => ['comment' => $comment, 'username' => 'admin', 'created_at' => date('Y-m-d H:i:s')]]]
        );
        $manager->executeBulkWrite(MONGO_DB . '.' . MONGO_COL, $bulk);
        $msg = '✓ Comment added as admin.';
    }
}

// Fetch ticket
$query  = new MongoDB\Driver\Query(['_id' => $oid], []);
$cursor = $manager->executeQuery(MONGO_DB . '.' . MONGO_COL, $query);
$ticket = null;
foreach ($cursor as $doc) { $ticket = (array)$doc; break; }

if (!$ticket) { echo '<p style="color:red;padding:2rem">Ticket not found.</p>'; exit; }

$comments = (array)($ticket['comments'] ?? []);
$status   = $ticket['status'] ? 'Active' : 'Resolved';
?>
<header>
  <span class="logo" style="font-family:'Space Mono',monospace">NeuroTrack</span>
  <span class="admin-badge">ADMIN</span>
</header>

<main>
  <?php if ($ticket['status']): ?>
  <div class="actions-bar">
    <form method="POST">
      <input type="hidden" name="resolve" value="1">
      <button class="resolve" type="submit">Deactivate Ticket</button>
    </form>
  </div>
  <?php else: ?>
    <div class="resolved-notice">This ticket has been resolved and is no longer active.</div>
  <?php endif; ?>

  <h1>Ticket Details</h1>

  <div class="detail-card">
    <div class="row"><span class="lbl">Username</span><span><?= htmlspecialchars($ticket['username'] ?? '') ?></span></div>
    <div class="row"><span class="lbl">Body</span><span><?= htmlspecialchars($ticket['body'] ?? $ticket['message'] ?? '') ?></span></div>
    <div class="row"><span class="lbl">Status</span><span><?= $status ?></span></div>
    <div class="row"><span class="lbl">Created At</span><span><?= htmlspecialchars($ticket['created_at'] ?? '') ?></span></div>
  </div>

  <div class="comments-box">
    <h2>Comments</h2>
    <?php if ($msg): ?><p class="<?= $msgClass ?>"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

    <?php if (empty($comments)): ?>
      <p class="no-comments">No comments yet.</p>
    <?php else: ?>
      <?php foreach ($comments as $c):
        $c = (array)$c;
        $isAdmin = ($c['username'] ?? '') === 'admin';
      ?>
        <div class="comment <?= $isAdmin ? 'admin-comment' : '' ?>">
          <div class="cmeta">
            <?= htmlspecialchars($c['created_at'] ?? '') ?> &nbsp;·&nbsp;
            <strong><?= htmlspecialchars($c['username'] ?? 'unknown') ?></strong>
          </div>
          <?= htmlspecialchars($c['comment'] ?? '') ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($ticket['status']): ?>
    <form method="POST" style="margin-top:1rem">
      <textarea name="comment" placeholder="Add a comment as admin…"></textarea>
      <button class="add-comment" type="submit">Add Comment</button>
    </form>
    <?php endif; ?>
  </div>

  <a class="back" href="index.php">← Back to Tickets</a>
</main>
</body>
</html>
