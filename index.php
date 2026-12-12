<?php require 'db.php';
$saralash = ($_GET['s'] ?? '') === 'qimmat' ? 'DESC' : 'ASC';
$xonalar = q("SELECT * FROM xonalar ORDER BY narx $saralash")->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Grand Hotel</title>
<link rel="stylesheet" href="css/bootstrap.min.css"><link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
  <a class="navbar-brand" href="index.php">★ Grand Hotel</a>
  <div>
    <button id="tema" class="btn btn-sm btn-outline-light">Tungi rejim</button>
    <?php if (isset($_SESSION['id'])): ?>
      <span class="text-white mx-2"><?= e($_SESSION['ism']) ?></span>
      <?php if ($_SESSION['rol'] === 'admin'): ?><a class="btn btn-sm btn-warning" href="admin.php">Admin panel</a><?php endif ?>
      <a class="btn btn-sm btn-light" href="login.php?chiqish=1">Chiqish</a>
    <?php else: ?>
      <a class="btn btn-sm btn-warning" href="login.php">Kirish</a>
    <?php endif ?>
  </div>
</nav>
<header class="hero"><h1>Grand Hotel’ga xush kelibsiz</h1><p>Qulay xonalarni onlayn bron qiling</p></header>
<main class="container my-4">
  <h2>Xonalar</h2>
  <div class="d-flex gap-2 mb-3">
    <input id="qidiruv" class="form-control" placeholder="Xona qidirish...">
    <a class="btn btn-outline-secondary" href="?s=arzon">Arzon</a>
    <a class="btn btn-outline-secondary" href="?s=qimmat">Qimmat</a>
  </div>
  <div class="row g-3" id="xonalar">
  <?php foreach ($xonalar as $x): ?>
    <div class="col-md-4"><div class="card h-100">
      <img src="rasimlar/<?= e($x['rasm']) ?>" class="card-img-top" alt="">
      <div class="card-body"><h5><?= e($x['nomi']) ?></h5><p><?= e($x['tavsif']) ?></p>
      <b><?= number_format($x['narx'], 0, '.', ' ') ?> so‘m</b></div>
    </div></div>
  <?php endforeach ?>
  </div>

  <h2 class="mt-5">Xona bron qilish</h2>
  <form id="bron" class="row g-2">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <div class="col-md-3"><select name="xona" id="xona" class="form-select">
      <?php foreach ($xonalar as $x): ?><option value="<?= $x['id'] ?>" data-narx="<?= $x['narx'] ?>"><?= e($x['nomi']) ?></option><?php endforeach ?>
    </select></div>
    <div class="col-md-3"><input name="telefon" class="form-control" placeholder="+998901234567" required></div>
    <div class="col-md-2"><input type="date" name="kirish" id="kirish" class="form-control" required></div>
    <div class="col-md-2"><input type="date" name="chiqish" id="chiqish" class="form-control" required></div>
    <div class="col-md-2"><button class="btn btn-warning w-100">Bron qilish</button></div>
  </form>
  <p class="mt-2">Jami: <b id="jami">0</b> so‘m</p>
  <div id="xabar"></div>
  <ul id="bronlar" class="list-group"></ul>

  <h2 class="mt-5">Mehmonlar fikri</h2>
  <form id="sharh" class="mb-2">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <input name="ism" class="form-control mb-2" placeholder="Ismingiz" required>
    <textarea name="matn" id="matn" class="form-control" maxlength="300" placeholder="Fikringiz" required></textarea>
    <small><span id="sanoq">0</span>/300</small><br>
    <button class="btn btn-dark">Yuborish</button>
  </form>
  <div id="sharhlar"></div>
</main>
<script src="js/script.js"></script>
</body></html>
