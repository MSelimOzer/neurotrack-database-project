<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Procedure 1 – NeuroTrack</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap');
  :root { --bg:#0d0f14; --surface:#161922; --border:#252a36; --accent:#00e5a0; --accent2:#7b61ff; --text:#e8eaf0; --muted:#6b7280; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; min-height:100vh; }
  header { border-bottom:1px solid var(--border); padding:1.2rem 2.5rem; display:flex; align-items:center; justify-content:space-between; }
  .logo { font-family:'Space Mono',monospace; font-size:1.1rem; color:var(--accent); }
  main { max-width:760px; margin:0 auto; padding:3rem 2rem; }
  h1 { font-family:'Space Mono',monospace; font-size:1.5rem; margin-bottom:.4rem; }
  .meta { color:var(--muted); font-size:.85rem; margin-bottom:2rem; font-family:'Space Mono',monospace; }
  .desc { background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:1.4rem; margin-bottom:2rem; line-height:1.7; font-size:.92rem; }
  .desc code { background:#1e2230; padding:.15rem .4rem; border-radius:4px; font-family:'Space Mono',monospace; font-size:.82rem; color:var(--accent); }
  pre { background:#111420; border:1px solid var(--border); border-radius:8px; padding:1.2rem; overflow-x:auto; font-family:'Space Mono',monospace; font-size:.78rem; color:#a8b4d0; margin-bottom:2rem; line-height:1.6; }
  h2 { font-family:'Space Mono',monospace; font-size:.7rem; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:1rem; display:flex; align-items:center; gap:.6rem; }
  h2::after { content:''; flex:1; height:1px; background:var(--border); }
  .form-row { display:flex; gap:.8rem; align-items:center; margin-bottom:2rem; flex-wrap:wrap; }
  select, input { background:var(--surface); border:1px solid var(--border); color:var(--text); padding:.55rem 1rem; border-radius:7px; font-size:.9rem; font-family:'DM Sans',sans-serif; outline:none; }
  select:focus, input:focus { border-color:var(--accent); }
  button { cursor:pointer; border:1px solid var(--accent); background:transparent; color:var(--accent); padding:.55rem 1.4rem; border-radius:7px; font-size:.88rem; font-family:'DM Sans',sans-serif; font-weight:500; transition:background .2s,color .2s; }
  button:hover { background:var(--accent); color:#000; }
  #result { display:none; }
  #result.show { display:block; }
  .result-card { background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:1.4rem; }
  .result-card .row { display:flex; justify-content:space-between; padding:.6rem 0; border-bottom:1px solid var(--border); font-size:.9rem; }
  .result-card .row:last-child { border-bottom:none; }
  .result-card .label { color:var(--muted); }
  .result-card .val { font-weight:500; font-family:'Space Mono',monospace; }
  .err { color:#ff4d6d; }
  a.back { color:var(--muted); text-decoration:none; font-size:.85rem; display:inline-block; margin-top:2rem; }
  a.back:hover { color:var(--text); }
</style>
</head>
<body>
<?php require_once 'db.php'; ?>
<header>
  <span class="logo" style="font-family:'Space Mono',monospace">NeuroTrack</span>
  <span style="color:var(--muted);font-size:.8rem;font-family:'Space Mono',monospace">Stored Procedure 1</span>
</header>

<main>
  <h1>Procedure 1 – User Performance Summary</h1>
  <p class="meta">by Zehra Nehir Durak (34070)</p>

  <div class="desc">
    <strong>sp_get_user_performance_summary(p_user_id)</strong><br><br>
    Given a user ID, this procedure returns a full cognitive summary:<br>
    user name, total score, latest NeuroScore, average memory accuracy, and average attention accuracy.
  </div>

  <pre>CALL sp_get_user_performance_summary('U001');
-- Returns: user_name, total_score, latest_neuro_score,
--          avg_memory_accuracy, avg_attention_accuracy</pre>

  <h2>Run Procedure</h2>
  <div class="form-row">
    <select id="userId">
      <?php
      $users = $conn->query("SELECT user_id, name FROM User ORDER BY user_id");
      while($u = $users->fetch_assoc()) {
        echo "<option value='{$u['user_id']}'>{$u['user_id']} – {$u['name']}</option>";
      }
      ?>
    </select>
    <button onclick="runProc()">Call Procedure</button>
  </div>

  <div id="result">
    <div class="result-card" id="resultCard"></div>
  </div>

  <a class="back" href="index.php">← Back to homepage</a>
</main>

<script>
async function runProc() {
  const uid = document.getElementById('userId').value;
  const res  = document.getElementById('result');
  const card = document.getElementById('resultCard');
  res.className = 'show';
  card.innerHTML = 'Loading…';
  const r = await fetch('procedure1_action.php?user_id=' + encodeURIComponent(uid));
  card.innerHTML = await r.text();
}
</script>
</body>
</html>
