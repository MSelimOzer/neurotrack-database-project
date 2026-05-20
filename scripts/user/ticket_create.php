<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Ticket – NeuroTrack</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap');
  :root { --bg:#0d0f14; --surface:#161922; --border:#252a36; --accent:#00e5a0; --accent2:#7b61ff; --text:#e8eaf0; --muted:#6b7280; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; min-height:100vh; }
  header { border-bottom:1px solid var(--border); padding:1.2rem 2.5rem; }
  .logo { font-family:'Space Mono',monospace; font-size:1.1rem; color:var(--accent); }
  main { max-width:540px; margin:0 auto; padding:3rem 2rem; }
  .nav-links { display:flex; gap:1.4rem; margin-bottom:2.5rem; }
  .nav-links a { color:var(--accent2); text-decoration:none; font-size:.88rem; }
  .nav-links a:hover { text-decoration:underline; }
  h1 { font-family:'Space Mono',monospace; font-size:2rem; margin-bottom:2rem; }
  label { display:block; color:var(--muted); font-size:.8rem; font-family:'Space Mono',monospace; letter-spacing:.05em; text-transform:uppercase; margin-bottom:.4rem; }
  input[type=text], textarea {
    width:100%; background:var(--surface); border:1px solid var(--border); color:var(--text);
    padding:.7rem 1rem; border-radius:7px; font-size:.92rem; font-family:'DM Sans',sans-serif;
    outline:none; transition:border-color .2s; display:block; margin-bottom:1.2rem;
  }
  input:focus, textarea:focus { border-color:var(--accent); }
  textarea { resize:vertical; min-height:110px; }
  button { cursor:pointer; border:none; background:var(--accent); color:#000; padding:.65rem 1.8rem; border-radius:7px; font-size:.92rem; font-family:'DM Sans',sans-serif; font-weight:700; transition:opacity .2s; }
  button:hover { opacity:.85; }
  .msg-ok  { color:var(--accent); font-family:'Space Mono',monospace; padding:1rem 0; }
  .msg-err { color:#ff4d6d; padding:1rem 0; }
</style>
</head>
<body>
<?php
require_once 'mongo.php';

$message = '';
$msgClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $body     = trim($_POST['body']     ?? '');

    if (!$username || !$body) {
        $message  = 'Please fill in both fields.';
        $msgClass = 'msg-err';
    } else {
        try {
            $manager = get_mongo_collection();
            $bulk    = new MongoDB\Driver\BulkWrite();
            $bulk->insert([
                'username'   => $username,
                'body'       => $body,
                'created_at' => date('Y-m-d H:i:s'),
                'status'     => true,
                'comments'   => [],
            ]);
            $manager->executeBulkWrite(MONGO_DB . '.' . MONGO_COL, $bulk);
            $message  = '✓ Ticket created successfully!';
            $msgClass = 'msg-ok';
        } catch (Exception $e) {
            $message  = 'Error: ' . $e->getMessage();
            $msgClass = 'msg-err';
        }
    }
}
?>
<header>
  <span class="logo" style="font-family:'Space Mono',monospace">NeuroTrack</span>
</header>

<main>
  <div class="nav-links">
    <a href="tickets.php">View Tickets</a>
    <a href="index.php">Home</a>
  </div>

  <h1>Create a Ticket</h1>

  <?php if ($message): ?>
    <p class="<?= $msgClass ?>"><?= htmlspecialchars($message) ?></p>
    <?php if ($msgClass === 'msg-ok'): ?>
      <p style="margin-top:1rem;font-size:.88rem">
        <a href="ticket_create.php" style="color:var(--accent2)">Create another ticket</a> &nbsp;|&nbsp;
        <a href="tickets.php" style="color:var(--accent2)">Back to ticket list</a>
      </p>
    <?php endif; ?>
  <?php else: ?>
    <form method="POST">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Your username" required>

      <label for="body">Message</label>
      <textarea id="body" name="body" placeholder="Describe your issue…" required></textarea>

      <button type="submit">Create Ticket</button>
    </form>
  <?php endif; ?>
</main>
</body>
</html>
