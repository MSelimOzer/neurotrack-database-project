<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Trigger 1 – NeuroTrack</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap');
  :root { --bg:#0d0f14; --surface:#161922; --border:#252a36; --accent:#00e5a0; --accent2:#7b61ff; --text:#e8eaf0; --muted:#6b7280; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; min-height:100vh; }
  header { border-bottom:1px solid var(--border); padding:1.2rem 2.5rem; display:flex; align-items:center; justify-content:space-between; }
  .logo { font-family:'Space Mono',monospace; font-size:1.1rem; color:var(--accent); }
  main { max-width:760px; margin:0 auto; padding:3rem 2rem; }
  h1 { font-family:'Space Mono',monospace; font-size:1.6rem; margin-bottom:.4rem; }
  .meta { color:var(--muted); font-size:.85rem; margin-bottom:2rem; font-family:'Space Mono',monospace; }
  .desc { background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:1.4rem; margin-bottom:2rem; line-height:1.7; font-size:.92rem; }
  .desc code { background:#1e2230; padding:.15rem .4rem; border-radius:4px; font-family:'Space Mono',monospace; font-size:.82rem; color:var(--accent); }
  pre { background:#111420; border:1px solid var(--border); border-radius:8px; padding:1.2rem; overflow-x:auto; font-family:'Space Mono',monospace; font-size:.78rem; color:#a8b4d0; margin-bottom:2rem; line-height:1.6; }
  h2 { font-family:'Space Mono',monospace; font-size:.7rem; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:1rem; display:flex; align-items:center; gap:.6rem; }
  h2::after { content:''; flex:1; height:1px; background:var(--border); }
  .btn-row { display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:2rem; }
  button { cursor:pointer; border:1px solid var(--accent); background:transparent; color:var(--accent); padding:.6rem 1.4rem; border-radius:7px; font-size:.88rem; font-family:'DM Sans',sans-serif; font-weight:500; transition:background .2s,color .2s; }
  button:hover { background:var(--accent); color:#000; }
  button.case2 { border-color:var(--accent2); color:var(--accent2); }
  button.case2:hover { background:var(--accent2); color:#fff; }
  #result { background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:1.4rem; min-height:80px; font-size:.88rem; line-height:1.7; white-space:pre-wrap; display:none; }
  #result.show { display:block; }
  #result .ok { color:var(--accent); font-family:'Space Mono',monospace; }
  #result .err { color:#ff4d6d; }
  table { width:100%; border-collapse:collapse; font-size:.85rem; }
  th { text-align:left; color:var(--muted); font-size:.75rem; font-family:'Space Mono',monospace; letter-spacing:.05em; padding:.6rem .8rem; border-bottom:1px solid var(--border); }
  td { padding:.6rem .8rem; border-bottom:1px solid var(--border); }
  a.back { color:var(--muted); text-decoration:none; font-size:.85rem; display:inline-block; margin-top:2rem; }
  a.back:hover { color:var(--text); }
</style>
</head>
<body>
<?php require_once 'db.php'; ?>
<header>
  <span class="logo" style="font-family:'Space Mono',monospace">NeuroTrack</span>
  <span style="color:var(--muted);font-size:.8rem;font-family:'Space Mono',monospace">Trigger 1</span>
</header>

<main>
  <h1>Trigger 1 – Auto Update Total Score</h1>
  <p class="meta">by Zehra Nehir Durak (34070)</p>

  <div class="desc">
    This trigger fires <code>AFTER INSERT</code> on the <code>NeuroScore</code> table.
    It checks the newly inserted <code>recent_score</code>:<br><br>
    • If <code>recent_score &gt;= 80</code> → adds <strong>10 points</strong> to the user's <code>total_score</code>.<br>
    • If <code>recent_score &lt; 80</code> → adds <strong>5 points</strong> to the user's <code>total_score</code>.
  </div>

  <pre>AFTER INSERT ON NeuroScore
FOR EACH ROW
BEGIN
    IF NEW.recent_score >= 80 THEN
        UPDATE User SET total_score = total_score + 10
        WHERE user_id = NEW.user_id;
    ELSE
        UPDATE User SET total_score = total_score + 5
        WHERE user_id = NEW.user_id;
    END IF;
END</pre>

  <h2>Test Cases</h2>
  <div class="btn-row">
    <button onclick="runCase(1)">Case 1 – High Score (≥ 80, +10 pts)</button>
    <button class="case2" onclick="runCase(2)">Case 2 – Low Score (&lt; 80, +5 pts)</button>
  </div>

  <div id="result"></div>

  <?php
  // Show current User total_scores for reference
  $res = $conn->query("SELECT user_id, name, total_score FROM User ORDER BY user_id");
  ?>
  <br>
  <h2>Current User Total Scores</h2>
  <table>
    <thead><tr><th>User ID</th><th>Name</th><th>Total Score</th></tr></thead>
    <tbody id="scoreTable">
    <?php while($row = $res->fetch_assoc()): ?>
      <tr><td><?= htmlspecialchars($row['user_id']) ?></td><td><?= htmlspecialchars($row['name']) ?></td><td><?= $row['total_score'] ?></td></tr>
    <?php endwhile; ?>
    </tbody>
  </table>

  <a class="back" href="index.php">← Back to homepage</a>
</main>

<script>
async function runCase(n) {
  const res = document.getElementById('result');
  res.className = 'show';
  res.innerHTML = 'Running…';
  const r = await fetch('trigger1_action.php?case=' + n);
  const text = await r.text();
  res.innerHTML = text;

  // Refresh just the score table without reloading the page
  const tableRes = await fetch('trigger1_scores.php');
  const tableHtml = await tableRes.text();
  document.getElementById('scoreTable').innerHTML = tableHtml;
}
</script>
</body>
</html>
