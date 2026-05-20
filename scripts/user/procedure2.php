<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Procedure 2 – NeuroTrack</title>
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
  pre { background:#111420; border:1px solid var(--border); border-radius:8px; padding:1.2rem; overflow-x:auto; font-family:'Space Mono',monospace; font-size:.78rem; color:#a8b4d0; margin-bottom:2rem; line-height:1.6; }
  h2 { font-family:'Space Mono',monospace; font-size:.7rem; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:1rem; display:flex; align-items:center; gap:.6rem; }
  h2::after { content:''; flex:1; height:1px; background:var(--border); }
  .form-row { display:flex; gap:.8rem; align-items:center; margin-bottom:2rem; flex-wrap:wrap; }
  select, input[type=number] { background:var(--surface); border:1px solid var(--border); color:var(--text); padding:.55rem 1rem; border-radius:7px; font-size:.9rem; font-family:'DM Sans',sans-serif; outline:none; }
  select:focus, input:focus { border-color:var(--accent); }
  input[type=number] { width:80px; }
  button { cursor:pointer; border:1px solid var(--accent); background:transparent; color:var(--accent); padding:.55rem 1.4rem; border-radius:7px; font-size:.88rem; font-family:'DM Sans',sans-serif; font-weight:500; transition:background .2s,color .2s; }
  button:hover { background:var(--accent); color:#000; }
  table { width:100%; border-collapse:collapse; font-size:.88rem; display:none; }
  table.show { display:table; }
  th { text-align:left; color:var(--muted); font-size:.75rem; font-family:'Space Mono',monospace; letter-spacing:.05em; padding:.6rem .8rem; border-bottom:1px solid var(--border); }
  td { padding:.65rem .8rem; border-bottom:1px solid var(--border); }
  .rank { color:var(--accent); font-family:'Space Mono',monospace; font-weight:700; }
  .no-data { color:var(--muted); font-size:.88rem; padding:1rem 0; }
  a.back { color:var(--muted); text-decoration:none; font-size:.85rem; display:inline-block; margin-top:2rem; }
  a.back:hover { color:var(--text); }
</style>
</head>
<body>
<?php require_once 'db.php'; ?>
<header>
  <span class="logo" style="font-family:'Space Mono',monospace">NeuroTrack</span>
  <span style="color:var(--muted);font-size:.8rem;font-family:'Space Mono',monospace">Stored Procedure 2</span>
</header>

<main>
  <h1>Procedure 2 – Top Distraction Apps</h1>
  <p class="meta">by Mustafa Selim Özer (33793)</p>

  <div class="desc">
    <strong>sp_get_top_distraction_apps(p_user_id, p_limit)</strong><br><br>
    Given a user ID and a limit N, returns the top N most-used distraction apps for that user by total time spent (in minutes), ordered descending.
  </div>

  <pre>CALL sp_get_top_distraction_apps('U001', 3);
-- Returns: app_name, total_time_spent (minutes)</pre>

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
    <input type="number" id="limitN" value="3" min="1" max="10" placeholder="Limit N">
    <button onclick="runProc()">Call Procedure</button>
  </div>

  <table id="resultTable">
    <thead><tr><th>#</th><th>App Name</th><th>Total Time Spent (min)</th></tr></thead>
    <tbody id="resultBody"></tbody>
  </table>
  <p class="no-data" id="noData" style="display:none">No distraction data found for this user.</p>

  <a class="back" href="index.php">← Back to homepage</a>
</main>

<script>
async function runProc() {
  const uid   = document.getElementById('userId').value;
  const limit = document.getElementById('limitN').value || 3;
  const tbody = document.getElementById('resultBody');
  const table = document.getElementById('resultTable');
  const noData = document.getElementById('noData');
  tbody.innerHTML = '';
  const r = await fetch('procedure2_action.php?user_id=' + encodeURIComponent(uid) + '&limit=' + limit);
  const rows = await r.json();
  if (!rows.length) {
    table.className = ''; noData.style.display = 'block';
  } else {
    noData.style.display = 'none';
    table.className = 'show';
    rows.forEach((row, i) => {
      tbody.innerHTML += `<tr><td class="rank">${i+1}</td><td>${row.app_name}</td><td>${row.total_time_spent} min</td></tr>`;
    });
  }
}
</script>
</body>
</html>
