<?php
declare(strict_types=1);

session_start();
header('Cache-Control: no-store');
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET' && $method !== 'POST') {
    header('Allow: GET, POST');
    http_response_code(405);
    exit;
}
if ($method === 'POST' && !hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
    http_response_code(403);
    exit('Refresh the shipment page and try again.');
}

// Keep state outside the web root. All requests use the same lock across atomic replacements.
$directory = getenv('SHIPMENT_DATA_DIR') ?: dirname(__DIR__) . '/data';
try {
    if (!is_dir($directory)) {
        throw new RuntimeException();
    }
    $lock = fopen($directory . '/shipment.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX)) {
        throw new RuntimeException();
    }
    $orders = [];
    foreach (glob($directory . '/*.json') ?: [] as $path) {
        $number = basename($path, '.json');
        if (ctype_digit($number)) {
            $orders[] = (int) $number;
        }
    }
    rsort($orders, SORT_NUMERIC);
    $order = filter_var($_GET['order'] ?? 1042, FILTER_VALIDATE_INT);
    $action = $method === 'POST' ? ($_POST['action'] ?? 'dispatch') : 'view';
    $create = $action === 'create';
    if ($create) {
        $item = trim((string) ($_POST['item'] ?? ''));
        if ($item === '' || strlen($item) > 160 || !preg_match('//u', $item)) {
            http_response_code(400);
            exit('Enter an item description of up to 160 bytes.');
        }
        $order = max(1042, $orders[0] ?? 1042) + 1;
    } elseif (!$order || ($order !== 1042 && !in_array($order, $orders, true))) {
        http_response_code(404);
        exit('Shipment not found.');
    }
    $file = $directory . '/' . $order . '.json';
    $new = !file_exists($file);
    $record = $new ? ['Packed' => time()] : json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
    $events = $record['events'] ?? $record;
    $item = $create ? $item : ($record['item'] ?? 'Replacement scanner');
    if (!is_array($events) || !is_int($events['Packed'] ?? null)) {
        throw new RuntimeException();
    }
    $dispatch = $action === 'dispatch' && !isset($events['Dispatched']);
    if ($dispatch) {
        $events['Dispatched'] = time();
    }
    if ($new || $dispatch) {
        $payload = json_encode($order === 1042 ? $events : ['item' => $item, 'events' => $events], JSON_THROW_ON_ERROR);
        $temp = tempnam($directory, '.shipment-');
        if (!$temp || file_put_contents($temp, $payload) !== strlen($payload) || !rename($temp, $file)) {
            throw new RuntimeException();
        }
    }
    if ($new) { array_unshift($orders, $order); }
    fclose($lock);
} catch (Throwable $error) {
    http_response_code(503);
    exit('Shipment records are unavailable. Check the data directory and its permissions.');
}
if ($method === 'POST') {
    header('Location: ./?order=' . $order, true, 303);
    exit;
}
$sent = isset($events['Dispatched']);
$status = $sent ? 'Dispatched' : 'Packed';
$updated = end($events);
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Order <?= $order ?> | Shipment Tracker</title><link rel="stylesheet" href="style.css"></head>
<body><header><div class="bar"><span class="brand"><i aria-hidden="true"></i>Shipment Tracker</span><span class="division">Warehouse operations</span></div></header>
<main><div class="crumb">Shipments <span>/</span> Order <?= $order ?></div>
<div class="heading"><h1>Shipment overview</h1><span class="reference">ORDER / <?= $order ?></span></div>
<div class="orders">
<form method="get"><label for="order">Open shipment</label><select name="order" id="order">
<?php foreach ($orders as $number): ?><option value="<?= $number ?>" <?= $number === $order ? 'selected' : '' ?>>Order <?= $number ?></option><?php endforeach; ?>
</select><button>Open</button></form>
<form method="post"><input type="hidden" name="token" value="<?= $_SESSION['token'] ?>"><input type="hidden" name="action" value="create"><label for="item">Item</label><input id="item" name="item" required maxlength="80" placeholder="e.g. Handheld scanner"><button>New shipment</button></form>
</div>
<section class="card summary" aria-label="Shipment details">
<div class="detail"><div class="pill <?= $sent ? 'sent' : '' ?>"><?= $status ?></div>
<h2><?= htmlspecialchars($item, ENT_QUOTES) ?></h2><p class="subtitle">Warehouse equipment transfer</p>
<div class="route"><div><small>Origin</small><strong>Raleigh hub</strong></div><span aria-hidden="true" class="arrow">&#8594;</span><div><small>Destination</small><strong>Durham depot</strong></div></div></div>
<div class="art" aria-hidden="true"><div class="label"><div class="labeltop">SHIPMENT TRACKER <b>ST</b></div><div class="way">RDU <span>&#8599;</span> DUR</div><div class="labelrow">GROUND <span>1 OF 1</span></div><div class="barcode"></div><div class="serial">ST &nbsp; 0000 &nbsp; <?= $order ?></div></div></div></section>
<div class="grid"><section class="card history"><h2>Shipment history</h2><ol>
<?php foreach (array_reverse($events, true) as $name => $at): ?>
<li><div><strong><?= htmlspecialchars($name) ?></strong><p><?= $name === 'Packed' ? 'Item packed and labeled at Raleigh hub.' : 'Shipment released for delivery to Durham depot.' ?></p></div><time datetime="<?= gmdate('c', $at) ?>"><?= gmdate('M j, H:i:s', $at) ?> UTC</time></li>
<?php endforeach; ?></ol></section>
<section class="card action"><small>Dispatch desk</small><h2><?= $sent ? 'On its way' : 'Ready for dispatch' ?></h2>
<p><?= $sent ? 'The dispatch has been recorded in shipment history.' : 'Confirm when this shipment leaves the warehouse.' ?></p>
<?php if (!$sent): ?><form method="post"><input type="hidden" name="token" value="<?= $_SESSION['token'] ?>"><button>Mark as dispatched <span aria-hidden="true">&#8599;</span></button></form><?php endif; ?></section></div>
<footer>Shipment Tracker <span>Last updated <?= gmdate('M j, Y · H:i:s', $updated) ?> UTC</span></footer></main></body></html>
