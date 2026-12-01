<?php
$koordinat = null;
$errorMsg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lat'], $_POST['lng'])) {
    $lat = filter_var($_POST['lat'], FILTER_VALIDATE_FLOAT);
    $lng = filter_var($_POST['lng'], FILTER_VALIDATE_FLOAT);
    $acc = filter_var($_POST['acc'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($lat !== false && $lng !== false) {
        $koordinat = [
            'lat' => $lat,
            'lng' => $lng,
            'acc' => $acc,
        ];
    } else {
        $errorMsg = 'Format koordinat tidak valid.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tampilkan Titik Koordinat</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      max-width: 480px;
      margin: 40px auto;
      padding: 20px;
      line-height: 1.5;
    }
    button {
      padding: 12px 18px;
      font-size: 16px;
      cursor: pointer;
    }
    .kotak {
      margin-top: 16px;
      padding: 12px;
      background: #f4f4f4;
      border-radius: 6px;
    }
  </style>
</head>
<body>
  <h2>Titik Koordinat Lokasi</h2>
  <p>Klik tombol di bawah dan izinkan akses lokasi agar koordinat dapat ditampilkan.</p>

  <button id="btnLokasi" type="button">Tampilkan Koordinat</button>
  <p id="status"></p>

  <form id="formKoordinat" method="POST" style="display:none;">
    <input type="hidden" name="lat" id="inputLat" />
    <input type="hidden" name="lng" id="inputLng" />
    <input type="hidden" name="acc" id="inputAcc" />
  </form>

  <?php if ($errorMsg !== null): ?>
    <div class="kotak"><?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?></div>
  <?php elseif ($koordinat !== null): ?>
    <div class="kotak">
      <strong>Latitude:</strong> <?= htmlspecialchars((string) $koordinat['lat'], ENT_QUOTES, 'UTF-8') ?><br />
      <strong>Longitude:</strong> <?= htmlspecialchars((string) $koordinat['lng'], ENT_QUOTES, 'UTF-8') ?><br />
      <?php if ($koordinat['acc'] !== null): ?>
        <strong>Akurasi:</strong> <?= htmlspecialchars((string) $koordinat['acc'], ENT_QUOTES, 'UTF-8') ?> meter
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <script>
    const btn = document.getElementById('btnLokasi');
    const statusEl = document.getElementById('status');

    btn.addEventListener('click', () => {
      if (!('geolocation' in navigator)) {
        statusEl.textContent = 'Browser tidak mendukung Geolocation.';
        return;
      }

      statusEl.textContent = 'Menunggu izin lokasi dari perangkat...';

      navigator.geolocation.getCurrentPosition(
        (pos) => {
          document.getElementById('inputLat').value = pos.coords.latitude;
          document.getElementById('inputLng').value = pos.coords.longitude;
          document.getElementById('inputAcc').value = pos.coords.accuracy;
          document.getElementById('formKoordinat').submit();
        },
        (err) => {
          statusEl.textContent = 'Gagal mengambil lokasi: ' + err.message;
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
      );
    });
  </script>
</body>
</html>
