<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ticket Details – NeuroTrack</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap');
  :root { --bg:#0d0f14; --surface:#161922; --border:#252a36; --accent:#00e5a0; --accent2:#7b61ff; --text:#e8eaf0; --muted:#6b7280; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; min-height:100vh; }
  header { border-bottom:1px solid var(--border); padding:1.2rem 2.5rem; }
  .logo { font-family:'Space Mono',monospace; font-size:1.1rem; color:var(--accent); }
  main { max-width:680px; margin:0 auto; padding:3rem 2rem; }
  h1 { font-family:'Space Mono',monospace; font-size:1.5rem; margin-bottom:1.5rem; }
  .detail-card { background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:1.4rem; margin-bottom:1.5rem; }
  .detail-card .row { display:flex; gap:1rem; padding:.5rem 0; border-bottom:1px solid var(--border); font-size:.9rem; }
  .detail-card .row:last-child { border-bottom:none; }
  .detail-card .lbl { color:var(--muted); min-width:120px; font-family:'Space Mono',monospace; font-size:.8rem; }
  .comments-box { background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:1.2rem 1.4rem; margin-bottom:1.5rem; }
  .comments-box h2 { font-family:'Space Mono',monospace; font-size:.8rem; letter-spacing:.1em; text-transform:uppercase; color:var(--muted); margin-bottom:1rem; }
  .comment { background:#1e2230; border-radius:7px; padding:.8rem 1rem; margin-bottom:.7rem; font-size:.86rem; line-height:1.5; }
  .comment .cmeta { color:var(--muted); font-size:.75rem; font-family:'Space Mono',monospace; margin-bottom:.3rem; }
  textarea { width:100%; background:var(--bg); border:1px solid var(--border); color:var(--text); padding:.7rem 1rem; border-radius:7px; font-size:.9rem; font-family:'DM Sans',sans-serif; outline:none; resize:vertical; min-height:80px; transition:border-color .2s; margin-bottom:.7rem; display:block; }
  textarea:focus { border-color:var(--accent); }
  input[type=text] { width:100%; background:var(--bg); border:1px solid var(--border); color:var(--text); padding:.6rem 1rem; border-radius:7px; font-size:.9rem; font-family:'DM Sans',sans-serif; outline:none; margin-bottom:.7rem; display:block; }
  input:focus { border-color:var(--accent); }
  button { cursor:pointer; background:var(--accent); border:none; color:#000; padding:.55rem 1.4rem; border-radius:7px; font-size:.88rem; font-weight:700; }
  button:hover { opacity:.85; }
  .no-comments { color:var(--muted); font-size:.85rem; }
  .msg { color:var(--accent); font-family:'Space Mono',monospace; font-size:.85rem; margin-bottom:.8rem; }
  a.back { color:var(--muted); text-decoration:none; font-size:.85rem; display:inline-block; margin-top:1rem; }
  a.back:hover { color:var(--text); }
</style>
</head>
<body>
<?php
require_once 'mongo.php';

$id  = $_GET['id'] ?? '';
$msg = '';

if (!$id) { echo '<p style="color:red;padding:2rem">No ticket ID provided.</p>'; exit; }

$manager = get_mongo_collection();

// Handle comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $comment  = trim($_POST['comment']);
    $commenter = trim($_POST['commenter'] ?? 'anonymous');
    if ($comment) {
        $bulk = new MongoDB\Driver\BulkWrite();
        $bulk->update(
            ['_id' => new MongoDB\BSON\ObjectId($id)],
            ['$push' => ['comments' => ['comment' => $comment, 'username' => $commenter, 'created_at' => date('Y-m-d H:i:s')]]]
        );
        $manager->executeBulkWrite(MONGO_DB . '.' . MONGO_COL, $bulk);
        $msg = '✓ Comment added.';
    }
}

// Fetch ticket
$filter = ['_id' => new MongoDB\BSON\ObjectId($id)];
$query  = new MongoDB\Driver\Query($filter, []);
$cursor = $manager->executeQuery(MONGO_DB . '.' . MONGO_COL, $query);
$ticket = null;
foreach ($cursor as $doc) { $ticket = (array)$doc; break; }

if (!$ticket) { echo '<p style="color:red;padding:2rem">Ticket not found.</p>'; exit; }

$comments = (array)($ticket['comments'] ?? []);
$status   = $ticket['status'] ? 'Active' : 'Resolved';
?>
<header>
  <span class="logo" style="font-family:'Space Mono',monospace">NeuroTrack</span>
</header>

<main>
  <h1>Ticket Details</h1>

  <div class="detail-card">
    <div class="row"><span class="lbl">Username</span><span><?= htmlspecialchars($ticket['username'] ?? '') ?></span></div>
    <div class="row"><span class="lbl">Body</span><span><?= htmlspecialchars($ticket['body'] ?? $ticket['message'] ?? '') ?></span></div>
    <div class="row"><span class="lbl">Status</span><span><?= $status ?></span></div>
    <div class="row"><span class="lbl">Created At</span><span><?= htmlspecialchars($ticket['created_at'] ?? '') ?></span></div>
  </div>

  <div class="comments-box">
    <h2>Comments</h2>
    <?php if ($msg): ?><p class="msg"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <?php if (empty($comments)): ?>
      <p class="no-comments">No comments yet.</p>
    <?php else: ?>
      <?php foreach ($comments as $c):
        $c = (array)$c; ?>
        <div class="comment">
          <div class="cmeta">
            <?= htmlspecialchars($c['created_at'] ?? '') ?> &nbsp;·&nbsp;
            <strong><?= htmlspecialchars($c['username'] ?? 'unknown') ?></strong>
          </div>
          <?= htmlspecialchars($c['comment'] ?? '') ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($ticket['status']): // Only allow comments on active tickets ?>
    <form method="POST" style="margin-top:1rem">
      <textarea name="comment" placeholder="Add a comment…"></textarea>
      <input type="text" name="commenter" placeholder="Your username">
      <button type="submit">Add Comment</button>
    </form>
    <?php endif; ?>
  </div>

  <a class="back" href="tickets.php">← Back to Tickets</a>
</main>
</body>
</html>
