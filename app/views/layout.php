<?php // app/views/layout.php
$today = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <title>Menstruation Absence Tracker</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/assets/retro.css">
  <script defer src="/assets/theme.js"></script>
</head>
<body class="crt">
  <header class="bar">
    <div class="brand">ABSENCE//MENSTRUATION</div>
    <div class="meta">
      <span>Today: <?= htmlspecialchars($today->format('Y-m-d')) ?></span>
      <button id="themeToggle" class="btn">Toggle mode</button>
    </div>
  </header>

  <main class="grid">
    <section class="panel">
      <h2 class="title">Overview</h2>
      <div class="stat">
        <span class="label">Menstruation today</span>
        <span class="value"><?= (int)$totalToday ?></span>
      </div>
    </section>

    <section class="panel">
      <h2 class="title">Classes</h2>
      <ul class="list">
        <?php foreach ($classes as $c): ?>
          <li class="list-item">
            <span class="mono"><?= htmlspecialchars($c) ?></span>
            <a class="btn" href="/report?class=<?= urlencode($c) ?>">Print A4</a>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  </main>

  <footer class="bar">
    <div class="brand small">RETRO-GREEN // v1.0</div>
    <div class="meta small">Jakarta (WIB)</div>
  </footer>
</body>
</html>
