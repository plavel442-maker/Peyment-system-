<?php
// ===== SAHID Domain - website + Gram UPI Gateway checkout in one file =====
// Upload this single file to any PHP hosting as index.php.

$API_KEY = 'FAM_bd97de50368059e1228f6ce7ec97a2fcdb7efbf51800659c';   // Demo key - replace with a new key after testing

// Prices are set here on the server, so nobody can change the amount from the browser.
$plans = [
    '1m' => ['name' => '1 Month',  'amount' => 80],
    '2m' => ['name' => '2 Months', 'amount' => 150],
    '4m' => ['name' => '4 Months', 'amount' => 300],
    '1y' => ['name' => '1 Year',   'amount' => 700],
];

$error = '';

// When the customer presses "Buy this domain", create a Gram order and send them to pay.
if (isset($_GET['plan'])) {
    $plan = $_GET['plan'];
    if (!isset($plans[$plan])) {
        $error = 'Please choose a valid plan.';
    } else {
        $url = 'https://gateway.anujbots.in/autoqr.php?' . http_build_query([
            'api_key' => $API_KEY,
            'amount'  => $plans[$plan]['amount'],
            'note'    => 'SAHID Domain - ' . $plans[$plan]['name'],
        ]);

        $response = false;
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15]);
            $response = curl_exec($ch);
            curl_close($ch);
        } else {
            $response = @file_get_contents($url);
        }

        $data = json_decode($response ?: '', true);
        if (!empty($data['payment_url'])) {
            header('Location: ' . $data['payment_url']);
            exit;
        }
        $error = 'Payment page could not be opened right now. Please try again in a minute.';
    }
}
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>SAHID Domain</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Syne:wght@600;800&family=Inter:wght@400;500&display=swap">
<style>
  :root {
    --bg: #eef1f7; --fg: #121a2e; --muted: #56607a;
    --accent: #2f5bff; --accent-2: #ff8a3d; --line: #d4dae8;
    --card: #e6eaf3;
    --font-display: "Syne", "Trebuchet MS", system-ui, sans-serif;
    --font-body: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
  }
  @media (prefers-color-scheme: dark) {
    :root { --bg: #0d1222; --fg: #eef1fb; --muted: #9aa5c4;
      --accent: #7c9bff; --accent-2: #ffa366; --line: #232c46; --card: #141b30; color-scheme: dark; }
  }
  * { box-sizing: border-box; }
  body {
    margin: 0; min-height: 100vh;
    background: var(--bg); color: var(--fg); font-family: var(--font-body);
    display: flex; flex-direction: column;
    padding-left: max(16px, env(safe-area-inset-left, 0px));
    padding-right: max(16px, env(safe-area-inset-right, 0px));
    background-image:
      radial-gradient(circle at 15% 20%, color-mix(in srgb, var(--accent) 14%, transparent) 0, transparent 40%),
      radial-gradient(circle at 85% 80%, color-mix(in srgb, var(--accent-2) 14%, transparent) 0, transparent 40%);
  }
  header, footer {
    max-width: 1100px; width: 100%; margin: 0 auto;
    display: flex; justify-content: space-between; align-items: center;
    padding-block: 1.25rem; font-size: 0.8rem; color: var(--muted);
  }
  header { letter-spacing: 0.12em; text-transform: uppercase; }
  header .mark { font-family: var(--font-display); font-weight: 800; color: var(--fg); letter-spacing: 0.08em; }
  .dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: var(--accent-2); margin-right: 8px; vertical-align: middle; }
  main { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 1.25rem; padding-block: 3rem 2rem; }
  .eyebrow { font-size: clamp(1rem, 2.5vw, 1.4rem); font-weight: 500; color: var(--muted); letter-spacing: 0.3em; text-transform: uppercase; }
  h1 { margin: 0; font-family: var(--font-display); font-weight: 800; font-size: clamp(4rem, 18vw, 13rem); line-height: 0.9; letter-spacing: -0.02em; display: flex; justify-content: center; flex-wrap: wrap; }
  h1 span { display: inline-block; background: linear-gradient(160deg, var(--accent), var(--accent-2)); -webkit-background-clip: text; background-clip: text; color: transparent; animation: rise .8s cubic-bezier(.2,.8,.2,1) both; }
  h1 span:nth-child(2) { animation-delay: .08s } h1 span:nth-child(3) { animation-delay: .16s }
  h1 span:nth-child(4) { animation-delay: .24s } h1 span:nth-child(5) { animation-delay: .32s }
  @keyframes rise { from { transform: translateY(18px); opacity: .35 } to { transform: none; opacity: 1 } }
  .domain { font-family: var(--font-display); font-weight: 600; font-size: clamp(1.4rem, 4vw, 2.4rem); letter-spacing: 0.4em; text-transform: uppercase; padding-left: 0.4em; }
  .rule { width: 72px; height: 3px; border-radius: 3px; background: var(--accent-2); }
  .tag { max-width: 34rem; color: var(--muted); font-size: 1.05rem; line-height: 1.6; margin: 0; }

  .plans { width: 100%; max-width: 1100px; margin: 0 auto; padding-block: 1rem 3rem; }
  .plans h2 { font-family: var(--font-display); font-weight: 800; font-size: clamp(1.6rem, 4vw, 2.2rem); text-align: center; margin: 0 0 0.4rem; }
  .plans .sub { text-align: center; color: var(--muted); margin: 0 0 2rem; }
  .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
  .plan { position: relative; background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: 1.5rem 1.25rem; display: flex; flex-direction: column; gap: 0.5rem; text-align: center; cursor: pointer; transition: transform .15s, box-shadow .15s; }
  .plan:hover { transform: translateY(-2px); }
  .plan input { position: absolute; opacity: 0; pointer-events: none; }
  .len { font-size: 0.8rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--muted); font-weight: 500; }
  .price { font-family: var(--font-display); font-weight: 800; font-size: 2.6rem; line-height: 1; font-variant-numeric: tabular-nums; }
  .per { color: var(--muted); font-size: 0.9rem; }
  .best .price { color: var(--accent); }
  .badge { position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--accent-2); color: #1a1206; font-size: 0.7rem; font-weight: 500; letter-spacing: 0.1em; text-transform: uppercase; padding: 4px 10px; border-radius: 999px; white-space: nowrap; }
  .pick { margin-top: 0.5rem; display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 0.55rem 1rem; border-radius: 999px; border: 1px solid var(--line); font-weight: 500; font-size: 0.9rem; }
  .pick::before { content: ""; width: 14px; height: 14px; border-radius: 50%; border: 2px solid var(--muted); box-sizing: border-box; }
  .plan:has(input:checked) { border: 2px solid var(--accent); box-shadow: 0 8px 24px color-mix(in srgb, var(--accent) 20%, transparent); }
  .plan:has(input:checked) .pick { background: var(--accent); border-color: var(--accent); color: var(--bg); }
  .plan:has(input:checked) .pick::before { border-color: var(--bg); background: var(--bg); box-shadow: inset 0 0 0 3px var(--accent); }
  .plan:has(input:focus-visible) { outline: 3px solid var(--accent-2); outline-offset: 3px; }
  .checkout { margin-top: 1.5rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.25rem; border: 1px solid var(--line); border-radius: 14px; background: var(--card); }
  .sel strong { font-family: var(--font-display); font-size: 1.2rem; }
  .buy { font: inherit; font-weight: 500; font-size: 1rem; padding: 0.75rem 1.6rem; border-radius: 999px; border: 0; background: var(--accent-2); color: #1a1206; cursor: pointer; }
  .buy:hover { filter: brightness(1.05); }
  .buy:focus-visible { outline: 3px solid var(--accent); outline-offset: 3px; }
  .error { width: 100%; margin: 0; color: #d33; font-weight: 500; }
  .secure { margin: 1rem 0 0; text-align: center; color: var(--muted); font-size: 0.85rem; }
  footer { border-top: 1px solid var(--line); margin-top: auto; }
  @media (prefers-reduced-motion: reduce) { h1 span { animation: none } }
  @media (max-width: 480px) { header .tagline { display: none } }
</style>
</head>
<body>

<header>
  <span class="mark">SAHID</span>
  <span class="tagline"><span class="dot"></span>Online</span>
</header>

<main>
  <div class="eyebrow">Welcome to</div>
  <h1 aria-label="SAHID"><span>S</span><span>A</span><span>H</span><span>I</span><span>D</span></h1>
  <div class="domain">Domain</div>
  <div class="rule"></div>
  <p class="tag">You are welcome here. This is SAHID's own corner of the internet.</p>
</main>

<section class="plans" id="plans">
  <h2>Plans &amp; Pricing</h2>
  <p class="sub">Pick the plan that suits you. Longer plans cost less per month.</p>

  <form method="get" action="" id="plan-form">
    <div class="grid" role="radiogroup" aria-label="Choose a domain plan">
      <?php
      $per = ['1m' => '₹80 per month', '2m' => '₹75 per month', '4m' => '₹75 per month', '1y' => 'About ₹58 per month'];
      $selected = (isset($_GET['plan']) && isset($plans[$_GET['plan']])) ? $_GET['plan'] : '1y';
      foreach ($plans as $key => $p): ?>
        <label class="plan<?= $key === '1y' ? ' best' : '' ?>">
          <input type="radio" name="plan" id="plan-<?= $key ?>" value="<?= $key ?>" data-name="<?= $p['name'] ?>" data-amount="<?= $p['amount'] ?>"<?= $key === $selected ? ' checked' : '' ?>>
          <?php if ($key === '1y'): ?><span class="badge">Best value</span><?php endif; ?>
          <span class="len"><?= $p['name'] ?></span>
          <span class="price">₹<?= $p['amount'] ?></span>
          <span class="per"><?= $per[$key] ?></span>
          <span class="pick">Select</span>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="checkout">
      <div class="sel">Selected plan: <strong id="sel-name"><?= $plans[$selected]['name'] ?></strong> · <strong id="sel-price">₹<?= $plans[$selected]['amount'] ?></strong></div>
      <button type="submit" class="buy">Buy this domain</button>
      <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    </div>
    <p class="secure">Payments are handled securely by Gram UPI Gateway. Pay with any UPI app.</p>
  </form>
</section>

<footer>
  <span>© <?= date('Y') ?> SAHID Domain</span>
  <span>Made with care</span>
</footer>

<script>
  const form = document.getElementById('plan-form');
  form.addEventListener('change', () => {
    const r = form.querySelector('input[name=plan]:checked');
    document.getElementById('sel-name').textContent = r.dataset.name;
    document.getElementById('sel-price').textContent = '₹' + r.dataset.amount;
  });
</script>
</body>
</html>
