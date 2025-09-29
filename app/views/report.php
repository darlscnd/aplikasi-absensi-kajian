<?php // app/views/report.php
$theme = 'light'; // theme from data-theme; print uses white background
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $theme ?>">
<head>
  <meta charset="UTF-8">
  <title>Report - <?= htmlspecialchars($class) ?> - <?= htmlspecialchars($date) ?></title>
  <link rel="stylesheet" href="/assets/retro.css">
  <style>
    @page { size: A4; margin: 12mm; }
    @media print {
      .no-print { display: none !important; }
      body { background: #fff !important; color: #000 !important; }
      .panel { box-shadow: none !important; border: 1px solid #000; }
    }
    .table { width: 100%; border-collapse: collapse; }
    .table th, .table td { border: 1px solid var(--ink); padding: 6px; }
    .badge { padding: 2px 6px; border: 1px dashed var(--ink); }
    .ok { background: var(--greenPixel); color: #051; }
    .none { background: var(--bg); color: var(--ink); }
  </style>
</head>
<body class="crt">
  <header class="bar no-print">
    <div class="brand">REPORT//<?= htmlspecialchars($class) ?></div>
    <div class="meta">
      <span>Date: <?= htmlspecialchars($date) ?></span>
      <button onclick="window.print()" class="btn">Print A4</button>
      <a href="/" class="btn">Back</a>
    </div>
  </header>

  <main class="panel">
    <h2 class="title">Class: <?= htmlspecialchars($class) ?> — <?= htmlspecialchars($date) ?></h2>
    <table class="table mono">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>UID</th>
          <th>Menstruation today</th>
          <th>Days this month</th>
          <th>Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $i = 1;
          $month = (int)date('m', strtotime($date));
          $year = (int)date('Y', strtotime($date));
          foreach ($rows as $r):
            $daysMonth = DailyStatus::daysInMonthByStudent($r['id'], $month, $year);
            $tag = $r['has_menstruation'] ? 'YES' : 'NO';
            $cls = $r['has_menstruation'] ? 'ok' : 'none';
        ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($r['last_name'] . ', ' . $r['first_name']) ?></td>
            <td><?= htmlspecialchars($r['id']) ?></td>
            <td><span class="badge <?= $cls ?>"><?= $tag ?></span></td>
            <td><?= (int)$daysMonth ?></td>
            <td></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p class="mono small">Generated: <?= date('Y-m-d H:i:s') ?> WIB</p>
  </main>
</body>
</html>
