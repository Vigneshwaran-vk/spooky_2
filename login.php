<?php
$EXPECTED_USER = 'admin';
$EXPECTED_PASS = 'SpookyFlag';

$ENCRYPTED_FLAG_RAW = 'SpookyCTF{R00tSh3ll_ph4nt0m_d34dP1ng_131}';
$cookieName = 'secret_recipe';
$cookieExpires = time() + 24*60*60;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$user = isset($_POST['username']) ? trim($_POST['username']) : '';
$pass = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($user === $EXPECTED_USER && $pass === $EXPECTED_PASS) {
    $cookieValue = base64_encode($ENCRYPTED_FLAG_RAW);
    
    setcookie($cookieName, $cookieValue, $cookieExpires, '/login.php');

    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Access Granted</title>';
    echo '<style>body{font-family:Inter,system-ui; background:linear-gradient(180deg,#08050a,#12061a);color:#fff;text-align:center;padding:60px} .box{display:inline-block;background:linear-gradient(180deg,#111,#0b0b0b);padding:28px;border-radius:12px;box-shadow:0 18px 60px rgba(0,0,0,.8);border:1px solid rgba(255,255,255,0.03)}</style></head><body>';
    echo '<div class="box"><h1 style="color:#ffb86b">Access Granted</h1>';
    echo '<p>Welcome, Keeper of Cookies. The secret recipe has been placed in your cookies as <strong>' . htmlspecialchars($cookieName, ENT_QUOTES, "UTF-8") . '</strong>.</p>';
    echo '<p>Check the cookie only under <code>/login.php</code>.</p>';
    echo '<p><a href="index.html" style="color:#ffd9a6">Back</a></p></div></body></html>';
    exit;
} else {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Access Denied</title>';
    echo '<style>body{font-family:Inter,system-ui; background:#fff;color:#111;text-align:center;padding:80px}</style></head><body>';
    echo '<h1>Access Denied</h1>';
    echo '<p>SpookyCTF says: "Try to find Correct Password to get the Flag.!"</p>';
    echo '<p><a href="index.html">Go back</a></p>';
    echo '</body></html>';
    exit;
}
?>
