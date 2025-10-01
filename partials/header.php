<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>To-Do Kampus</title>
  <style>
    :root {
      --brand: #0d47a1;
      --brand-2: #1565c0;
      --bg: #f7f7fb;
      --text: #46c1ffff;
      --muted: #6b7280;
      --line: #e5e7eb;
      --accent: #1976d2;
      --danger: #c62828;
    }
      /* Layout: sticky footer */
      html, body { height: 100%; }
      body { min-height: 100vh; display: flex; flex-direction: column; }
      main.container { flex: 1 0 auto; }
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin:0; padding:0; background:var(--bg); color:var(--text); }
    header, footer { background:var(--brand); color:#fff; padding:.75rem 0; }
    nav a { color:#fff; margin-right:1rem; text-decoration:none; }
    .container { max-width: 960px; margin: 0 auto; padding: 0 1rem; }

    /* Buttons */
    .button, button { display:inline-block; padding:.5rem .9rem; border:1px solid var(--line); background:#fff; color:var(--text); border-radius:6px; cursor:pointer; text-decoration:none; }
    .button.primary, button.primary { background:var(--accent); color:#fff; border-color:var(--accent); }
    .button.danger { background:var(--danger); color:#fff; border-color:var(--danger); }

    /* Forms */
    input[type=text], input[type=date], input[type=password], textarea { width:100%; max-width:100%; padding:.5rem .6rem; border:1px solid var(--line); border-radius:6px; background:#fff; color:var(--text); }
    label { font-size:.925rem; color:var(--muted); }

    /* Table */
    table { width:100%; border-collapse: collapse; background:#fff; }
    th, td { border:1px solid var(--line); padding:.6rem .7rem; vertical-align: top; }
    thead th { background:#f3f6fb; color:#374151; }

    /* Flash */
    .flash { padding:.6rem .9rem; border-radius:6px; border:1px solid var(--line); margin:.5rem 0; }
    .flash.info { background:#e7f5ff; border-color:#90caf9; color:#0b3a64; }
    .flash.error { background:#fdecea; border-color:#f5c2c0; color:#7a1c1a; }

    /* Simple card (keep modest for login) */
    .card { background:#fff; border:1px solid var(--line); border-radius:8px; padding:1rem; }
  </style>
</head>
<body>
<header>
  <div class="container">
    <h1 style="margin:0;font-size:1.25rem;">To-Do Kampus</h1>
  </div>
</header>
