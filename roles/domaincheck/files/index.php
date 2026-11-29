
<?php
$domain = '';
$error = '';
$created = 'Ei löytynyt automaattisesti (katso raakadata alta)';
$country = 'Ei ilmoitettu julkisesti';
$status_badge = '';
$nslookup_out = '';
$whois_raw = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['domain'])) {
    $input = trim($_POST['domain']);
    $input = preg_replace('#^https?://#i', '', $input);
    $input = explode('/', $input)[0];
    $input = preg_replace('/^www\./i', '', $input);

    if (preg_match('/^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $input)) {
        $domain = strtolower($input);
        $safe_domain = escapeshellarg($domain);

        $nslookup_out = shell_exec("nslookup " . $safe_domain . " 2>&1");
        $whois_raw = shell_exec("whois " . $safe_domain . " 2>&1");

        if (preg_match('/(?:Creation Date|created\.+|Registered on|Registration Time):\s*([^\r\n]+)/i', $whois_raw, $m)) {
            $created = trim($m[1]);
            $ts = strtotime(str_replace('.', '-', $created));
            if ($ts !== false) {
                $days = floor((time() - $ts) / 86400);
                if ($days < 30) {
                    $status_badge =
                        '<span class="badge danger">⚠ ERITTÄIN UUSI DOMAIN (' .
                        $days .
                        ' pv) - suuri riski, tarkista erityisen huolellisesti!</span>';
                
                } elseif ($days < 90) {
                    $status_badge =
                        '<span class="badge warn">⚠ Alle 3 kk vanha domain (' .
                        $days .
                        ' pv) - ole varovainen.</span>';
                
                } elseif ($days < 365) {
                    $status_badge =
                        '<span class="badge info">ℹ Alle vuoden vanha domain (' .
                        $days .
                        ' pv).</span>';
                
                } elseif ($days < 1825) { // 5 vuotta
                    $years = floor($days / 365);
                
                    $status_badge =
                        '<span class="badge ok">✅ Vakiintunut domain (' .
                        $years .
                        ' vuotta).</span>';
                
                } else {
                    $years = floor($days / 365);
                
                    $status_badge =
                        '<span class="badge excellent">✅✅ Pitkään käytössä ollut domain (' .
                        $years .
                        ' vuotta).</span>';
                }
            }
        }

        if (preg_match('/(?:Registrant Country|Country|country):\s*([^\r\n]+)/i', $whois_raw, $m)) {
            $country = trim($m[1]);
        }
    } else {
        $error = 'Syötä kelvollinen verkkotunnus (esim. verkkokauppa.fi).';
    }
}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
  <meta charset="UTF-8">
  <title>Verkkokaupan luotettavuustarkistin</title>
  <style>
    body { font-family: sans-serif; max-width: 780px; margin: 40px auto; background: #181a1b; color: #e8e6e3; padding: 0 16px; }
    .box { background: #242729; padding: 24px; border-radius: 8px; border-left: 5px solid #2e8b57; }
    input[type="text"] { width: 70%; padding: 10px; font-size: 16px; border-radius: 4px; border: 1px solid #555; background: #121415; color: #fff; }
    button { padding: 10px 18px; font-size: 16px; background: #2e8b57; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    .result { margin-top: 20px; background: #1e2022; padding: 16px; border-radius: 6px; }
    pre { background: #121415; padding: 12px; overflow-x: auto; border-radius: 4px; font-size: 13px; max-height: 260px; }
    .err { color: #ff6b6b; font-weight: bold; }
    .badge { display: inline-block; padding: 6px 10px; border-radius: 4px; font-weight: bold; margin-bottom: 10px; }
    .ok { background: #1e4620; color: #81c784; border: 1px solid #4caf50; }
    .warn { background: #4a1c1c; color: #ff8a80; border: 1px solid #f44336; }
  </style>
</head>
<body>
  <div class="box">
    <h1>Verkkokaupan taustatarkistin</h1>
    <p>Tarkista domainin käyttöönottoajankohta ja sijaintitiedot (<code>whois</code> &amp; <code>nslookup</code>) ennen maksukorttitietojen syöttämistä.</p>
    <form method="post">
      <input type="text" name="domain" placeholder="esim. verkkokauppa.fi" value="<?= htmlspecialchars($domain) ?>" required>
      <button type="submit">Tarkista</button>
    </form>

    <?php if ($error): ?>
      <p class="err"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($domain): ?>
      <div class="result">
        <h2>Tulokset: <?= htmlspecialchars($domain) ?></h2>
        <?= $status_badge ?>
        <p><strong>Domain luotu:</strong> <?= htmlspecialchars($created) ?></p>
        <p><strong>Rekisteröijän maa / sijainti:</strong> <?= htmlspecialchars($country) ?></p>
        <h3>Nimipalvelinkysely (nslookup)</h3>
        <pre><?= htmlspecialchars($nslookup_out) ?></pre>
        <h3>WHOIS-tiedot</h3>
        <pre><?= htmlspecialchars($whois_raw) ?></pre>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>


