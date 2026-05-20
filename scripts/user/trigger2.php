<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Trigger 2 – NeuroTrack</title>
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
  a.back { color:var(--muted); text-decoration:none; font-size:.85rem; display:inline-block; margin-top:2rem; }
  a.back:hover { color:var(--text); }
</style>
</head>
<body>
<?php require_once 'db.php'; ?>
<header>
  <span class="logo" style="font-family:'Space Mono',monospace">NeuroTrack</span>
  <span style="color:var(--muted);font-size:.8rem;font-family:'Space Mono',monospace">Trigger 2</span>
</header>

<main>
  <h1>Trigger 2 – Prevent Negative Weekly Change</h1>
  <p class="meta">by Mustafa Selim Özer (33793)</p>

  <div class="desc">
    This trigger fires <code>BEFORE INSERT</code> on the <code>NeuroScore</code> table.
    If the incoming <code>weekly_change</code> value is negative (meaning the user's score dropped),
    the trigger automatically clamps it to <code>0</code>.<br><br>
    • <strong>Case 1</strong>: Insert with <code>weekly_change = -5</code> → stored as <code>0</code>.<br>
    • <strong>Case 2</strong>: Insert with <code>weekly_change = +4</code> → stored unchanged as <code>4</code>.
  </div>

  <pre>BEFORE INSERT ON NeuroScore
FOR EACH ROW
BEGIN
    IF NEW.weekly_change &lt; 0 THEN
        SET NEW.weekly_change = 0;
    END IF;
END</pre>

  <h2>Test Cases</h2>
  <div class="btn-row">
    <button onclick="runCase(1)">Case 1 – Negative Change (-5 → 0)</button>
    <button class="case2" onclick="runCase(2)">Case 2 – Positive Change (+4 → 4)</button>
  </div>

  <div id="result"></div>

  <a class="back" href="index.php">← Back to homepage</a>
</main>

<script>
async function runCase(n) {
  const res = document.getElementById('result');
  res.className = 'show';
  res.innerHTML = 'Running…';
  const r = await fetch('trigger2_action.php?case=' + n);
  res.innerHTML = await r.text();
}
</script>
</body>
</html>
