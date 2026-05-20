<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NeuroTrack – User Home</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap');

  :root {
    --bg: #0d0f14;
    --surface: #161922;
    --border: #252a36;
    --accent: #00e5a0;
    --accent2: #7b61ff;
    --text: #e8eaf0;
    --muted: #6b7280;
    --danger: #ff4d6d;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { background: var(--bg); color: var(--text); font-family: 'DM Sans', sans-serif; min-height: 100vh; }

  header {
    border-bottom: 1px solid var(--border);
    padding: 1.4rem 2.5rem;
    display: flex; align-items: center; justify-content: space-between;
  }
  .logo { font-family: 'Space Mono', monospace; font-size: 1.1rem; color: var(--accent); letter-spacing: -0.02em; }
  .logo span { color: var(--muted); }
  .badge { background: var(--surface); border: 1px solid var(--border); padding: .3rem .8rem; border-radius: 20px; font-size: .75rem; color: var(--muted); font-family: 'Space Mono', monospace; }

  main { max-width: 860px; margin: 0 auto; padding: 3rem 2rem; }
  h1 { font-family: 'Space Mono', monospace; font-size: 2rem; font-weight: 700; margin-bottom: .4rem; line-height: 1.2; }
  h1 em { color: var(--accent); font-style: normal; }
  .subtitle { color: var(--muted); font-size: .95rem; margin-bottom: 3rem; }

  section { margin-bottom: 2.5rem; }
  section h2 {
    font-family: 'Space Mono', monospace; font-size: .7rem; letter-spacing: .12em;
    text-transform: uppercase; color: var(--muted); margin-bottom: 1rem;
    display: flex; align-items: center; gap: .6rem;
  }
  section h2::after { content:''; flex: 1; height: 1px; background: var(--border); }

  .card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: 10px; padding: 1.2rem 1.5rem;
    margin-bottom: .8rem; display: flex; align-items: flex-start; justify-content: space-between;
    gap: 1rem; transition: border-color .2s;
  }
  .card:hover { border-color: var(--accent); }
  .card-info { flex: 1; }
  .card-info strong { display: block; font-size: 1rem; margin-bottom: .25rem; }
  .card-info p { color: var(--muted); font-size: .85rem; line-height: 1.5; }
  .owner { font-family: 'Space Mono', monospace; font-size: .72rem; color: var(--accent2); margin-top: .4rem; }

  a.btn {
    display: inline-block; text-decoration: none;
    background: transparent; border: 1px solid var(--accent);
    color: var(--accent); padding: .45rem 1.1rem; border-radius: 6px;
    font-size: .82rem; font-weight: 500; white-space: nowrap;
    transition: background .2s, color .2s;
  }
  a.btn:hover { background: var(--accent); color: #000; }

  .support-link {
    margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--border);
    text-align: center;
  }
  .support-link a {
    color: var(--accent2); font-size: .95rem; text-decoration: none; font-weight: 500;
  }
  .support-link a:hover { text-decoration: underline; }
</style>
</head>
<body>
<header>
  <span class="logo">Neuro<span>Track</span></span>
  <span class="badge">CS306 – Phase 4 / Group 41</span>
</header>

<main>
  <h1>User <em>Dashboard</em></h1>
  <p class="subtitle">Explore database triggers and stored procedures for the Cognitive Performance Tracking system.</p>

  <section>
    <h2>Triggers</h2>

    <div class="card">
      <div class="card-info">
        <strong>Trigger 1 – Auto Update Total Score</strong>
        <p>Automatically updates a user's total_score when a new NeuroScore record is inserted. Awards 10 points for scores ≥ 80, otherwise 5 points.</p>
        <span class="owner">by Zehra Nehir Durak (34070)</span>
      </div>
      <a class="btn" href="trigger1.php">Go to page</a>
    </div>

    <div class="card">
      <div class="card-info">
        <strong>Trigger 2 – Prevent Negative Weekly Change</strong>
        <p>Intercepts NeuroScore inserts and clamps any negative weekly_change value to 0, protecting users from score penalties on bad weeks.</p>
        <span class="owner">by Mustafa Selim Özer (33793)</span>
      </div>
      <a class="btn" href="trigger2.php">Go to page</a>
    </div>
  </section>

  <section>
    <h2>Stored Procedures</h2>

    <div class="card">
      <div class="card-info">
        <strong>Procedure 1 – User Performance Summary</strong>
        <p>Given a user ID, returns name, total score, latest NeuroScore, average memory accuracy, and average attention accuracy in one query.</p>
        <span class="owner">by Zehra Nehir Durak (34070)</span>
      </div>
      <a class="btn" href="procedure1.php">Go to page</a>
    </div>

    <div class="card">
      <div class="card-info">
        <strong>Procedure 2 – Top Distraction Apps</strong>
        <p>Given a user ID and a limit N, returns the top N apps by total time spent, helping identify the user's biggest digital distractions.</p>
        <span class="owner">by Mustafa Selim Özer (33793)</span>
      </div>
      <a class="btn" href="procedure2.php">Go to page</a>
    </div>
  </section>

  <div class="support-link">
    <a href="tickets.php">→ Go to Support Ticket System</a>
  </div>
</main>
</body>
</html>
