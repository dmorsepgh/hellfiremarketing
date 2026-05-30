<?php
$votes_file = __DIR__ . '/votes.json';

// Load current votes
$votes = ['v3' => 0, 'v9' => 0, 'apache' => 0];
if (file_exists($votes_file)) {
    $saved = json_decode(file_get_contents($votes_file), true);
    if ($saved) $votes = $saved;
}

$voted = false;
$voted_for = '';
$error = '';

// Handle vote submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logo'])) {
    $choice = $_POST['logo'];
    if (array_key_exists($choice, $votes)) {
        $votes[$choice]++;
        file_put_contents($votes_file, json_encode($votes));
        $voted = true;
        $voted_for = $choice;
    } else {
        $error = 'Invalid selection.';
    }
}

$total = array_sum($votes);

function pct($v, $total) {
    return $total > 0 ? round(($v / $total) * 100) : 0;
}

$logos = [
    'v3'     => ['file' => 'hellfire_logo_v3.png',  'label' => 'Version 3',      'desc' => 'Bright red text, high contrast'],
    'v9'     => ['file' => 'hellfire_logo_v9.png',  'label' => 'Version 9',      'desc' => 'Orange glow, dark and dramatic'],
    'apache' => ['file' => 'hellfire_apache.png',   'label' => 'Apache',         'desc' => 'Helicopter edition'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hellfire Marketing — Pick Our Logo</title>
  <style>
    :root {
      --bg: #07070f; --red: #cc2200; --red2: #ff3c1a;
      --text: #e0e0f0; --muted: #6a6a8a; --card: #10101f;
      --border: rgba(255,255,255,0.07);
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: var(--bg); color: var(--text); font-family: 'Segoe UI', system-ui, sans-serif; min-height: 100vh; }

    nav { background: rgba(7,7,15,0.95); border-bottom: 1px solid rgba(204,34,0,0.2); padding: 16px 40px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
    .nav-logo img { height: 44px; vertical-align: middle; }
    .nav-back { color: #666; text-decoration: none; font-size: 13px; letter-spacing: 1px; text-transform: uppercase; transition: color 0.2s; }
    .nav-back:hover { color: var(--red); }

    .hero { text-align: center; padding: 60px 20px 40px; }
    .eyebrow { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 4px; color: var(--red); margin-bottom: 14px; }
    .hero h1 { font-size: clamp(2rem, 5vw, 3rem); font-weight: 900; margin-bottom: 14px; }
    .hero h1 em { color: var(--red); font-style: normal; }
    .hero p { color: var(--muted); font-size: 1rem; max-width: 500px; margin: 0 auto; }

    <?php if ($voted): ?>
    .results { max-width: 900px; margin: 0 auto; padding: 0 20px 60px; }
    .result-header { text-align: center; margin-bottom: 40px; }
    .result-header h2 { font-size: 1.6rem; font-weight: 800; margin-bottom: 8px; }
    .result-header p { color: var(--muted); }
    .result-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; }
    .result-card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; padding: 24px; }
    .result-card.winner { border-color: rgba(204,34,0,0.4); box-shadow: 0 0 20px rgba(204,34,0,0.1); }
    .result-card img { width: 100%; border-radius: 8px; margin-bottom: 16px; }
    .result-label { font-size: 0.9rem; font-weight: 700; margin-bottom: 4px; }
    .result-desc { font-size: 0.78rem; color: var(--muted); margin-bottom: 14px; }
    .bar-wrap { background: rgba(255,255,255,0.05); border-radius: 100px; height: 8px; overflow: hidden; margin-bottom: 8px; }
    .bar-fill { height: 100%; background: var(--red); border-radius: 100px; transition: width 0.6s ease; }
    .bar-label { display: flex; justify-content: space-between; font-size: 0.78rem; color: var(--muted); }
    .vote-count { color: var(--text); font-weight: 700; }
    .voted-tag { display: inline-block; margin-top: 10px; font-size: 0.7rem; background: rgba(204,34,0,0.15); color: var(--red2); padding: 4px 10px; border-radius: 100px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
    <?php else: ?>
    .vote-grid { max-width: 1000px; margin: 0 auto; padding: 0 20px 60px; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 28px; }
    .logo-card { background: var(--card); border: 2px solid var(--border); border-radius: 14px; overflow: hidden; cursor: pointer; transition: border-color 0.2s, transform 0.15s; }
    .logo-card:hover { border-color: rgba(204,34,0,0.5); transform: translateY(-3px); }
    .logo-card img { width: 100%; display: block; }
    .logo-card-body { padding: 20px 24px; }
    .logo-card-name { font-size: 1rem; font-weight: 700; margin-bottom: 4px; }
    .logo-card-desc { font-size: 0.82rem; color: var(--muted); margin-bottom: 16px; }
    .vote-btn { width: 100%; background: var(--red); color: #fff; border: none; padding: 12px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; border-radius: 8px; cursor: pointer; transition: background 0.2s; }
    .vote-btn:hover { background: #aa1800; }
    <?php endif; ?>

    .back-link { text-align: center; padding: 20px; }
    .back-link a { color: var(--muted); font-size: 0.82rem; text-decoration: none; }
    .back-link a:hover { color: var(--red); }
  </style>
</head>
<body>

<nav>
  <div class="nav-logo"><img src="hellfire_logo_v3.png" alt="Hellfire Marketing"></div>
  <a href="/" class="nav-back">← Back to Main</a>
</nav>

<div class="hero">
  <div class="eyebrow">You Decide</div>
  <?php if ($voted): ?>
    <h1>Vote <em>Recorded.</em></h1>
    <p>Here's where things stand. <?= $total ?> vote<?= $total !== 1 ? 's' : '' ?> total.</p>
  <?php else: ?>
    <h1>Help Us Pick Our <em>Logo</em></h1>
    <p>Three are in the running. One will represent Hellfire Marketing. You pick.</p>
  <?php endif; ?>
</div>

<?php if ($voted): ?>

<div class="results">
  <div class="result-grid">
    <?php foreach ($logos as $key => $logo):
      $v = $votes[$key];
      $p = pct($v, $total);
      $is_winner = ($v === max(array_values($votes)));
    ?>
    <div class="result-card <?= $is_winner ? 'winner' : '' ?>">
      <img src="<?= $logo['file'] ?>" alt="<?= $logo['label'] ?>">
      <div class="result-label"><?= $logo['label'] ?> <?= $is_winner ? '🔥' : '' ?></div>
      <div class="result-desc"><?= $logo['desc'] ?></div>
      <div class="bar-wrap"><div class="bar-fill" style="width:<?= $p ?>%"></div></div>
      <div class="bar-label">
        <span><?= $p ?>%</span>
        <span class="vote-count"><?= $v ?> vote<?= $v !== 1 ? 's' : '' ?></span>
      </div>
      <?php if ($voted_for === $key): ?><div class="voted-tag">Your pick</div><?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php else: ?>

<div class="vote-grid">
  <?php foreach ($logos as $key => $logo): ?>
  <div class="logo-card">
    <img src="<?= $logo['file'] ?>" alt="<?= $logo['label'] ?>">
    <div class="logo-card-body">
      <div class="logo-card-name"><?= $logo['label'] ?></div>
      <div class="logo-card-desc"><?= $logo['desc'] ?></div>
      <form method="POST">
        <input type="hidden" name="logo" value="<?= $key ?>">
        <button type="submit" class="vote-btn">Vote for This One</button>
      </form>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php endif; ?>

<div class="back-link"><a href="/">← hellfiremarketing.com</a></div>

</body>
</html>
