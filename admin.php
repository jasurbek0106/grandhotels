<?php require 'db.php';
if (($_SESSION['rol'] ?? '') !== 'admin') { header('Location: login.php'); exit; }
$xato = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $id = (int)($_POST['id'] ?? 0);
    if (isset($_POST['ochir'])) {
        q("DELETE FROM xonalar WHERE id=?", [$id]);
    } else {
        $nomi = trim($_POST['nomi']); $tavsif = trim($_POST['tavsif']); $narx = (int)$_POST['narx'];
        $rasm = $_POST['eski'] ?: 'standart.jpg';
        if (!empty($_FILES['rasm']['tmp_name'])) {
            $t = getimagesize($_FILES['rasm']['tmp_name'])['mime'] ?? '';
            $kengaytma = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$t] ?? '';
            if ($kengaytma) {
                $rasm = uniqid() . '.' . $kengaytma;
                move_uploaded_file($_FILES['rasm']['tmp_name'], "rasimlar/$rasm");
            } else $xato = 'Faqat JPG yoki PNG';
        }
        if (mb_strlen($nomi) < 3 || $narx <= 0) $xato = 'Nomi yoki narxi noto‘g‘ri';
        if (!$xato) $id
            ? q("UPDATE xonalar SET nomi=?, tavsif=?, narx=?, rasm=? WHERE id=?", [$nomi, $tavsif, $narx, $rasm, $id])
            : q("INSERT INTO xonalar (nomi,tavsif,narx,rasm) VALUES (?,?,?,?)", [$nomi, $tavsif, $narx, $rasm]);
    }
    if (!$xato) { header('Location: admin.php'); exit; }
}
$t = q("SELECT * FROM xonalar WHERE id=?", [(int)($_GET['tahrir'] ?? 0)])->get_result()->fetch_assoc();
$stat = q("SELECT COUNT(*) soni, ROUND(AVG(narx)) ortacha FROM xonalar")->get_result()->fetch_assoc();
$bron = q("SELECT u.ism, x.nomi, b.telefon, b.kirish, b.chiqish FROM bronlar b
           JOIN users u ON u.id=b.user_id JOIN xonalar x ON x.id=b.xona_id ORDER BY b.kirish")->get_result();
?>
<!DOCTYPE html><html lang="uz"><head><meta charset="UTF-8"><title>Admin</title>
<link rel="stylesheet" href="css/bootstrap.min.css"></head>
<body><div class="container my-4">
<a href="index.php">← Sayt</a><h2>Admin panel</h2>
<p>Xonalar: <?= $stat['soni'] ?> ta, o‘rtacha narx: <?= number_format($stat['ortacha'], 0, '.', ' ') ?> so‘m</p>
<?php if ($xato): ?><div class="alert alert-danger"><?= e($xato) ?></div><?php endif ?>
<form method="post" enctype="multipart/form-data" class="row g-2">
  <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= e($t['id'] ?? '') ?>">
  <input type="hidden" name="eski" value="<?= e($t['rasm'] ?? '') ?>">
  <div class="col-3"><input name="nomi" class="form-control" placeholder="Nomi" value="<?= e($t['nomi'] ?? '') ?>" required></div>
  <div class="col-4"><input name="tavsif" class="form-control" placeholder="Tavsif" value="<?= e($t['tavsif'] ?? '') ?>"></div>
  <div class="col-2"><input type="number" name="narx" class="form-control" placeholder="Narx" value="<?= e($t['narx'] ?? '') ?>" required></div>
  <div class="col-3"><input type="file" name="rasm" id="rasm" class="form-control" accept="image/*"></div>
  <div><img id="korinish" width="120" alt=""></div>
  <div><button class="btn btn-success"><?= $t ? 'Saqlash' : 'Qo‘shish' ?></button></div>
</form>
<table class="table mt-3"><tr><th>Rasm</th><th>Nomi</th><th>Narx</th><th>Amallar</th></tr>
<?php foreach (q("SELECT * FROM xonalar")->get_result() as $x): ?>
<tr><td><img src="rasimlar/<?= e($x['rasm']) ?>" width="80" alt=""></td><td><?= e($x['nomi']) ?></td><td><?= $x['narx'] ?></td>
<td><a class="btn btn-sm btn-primary" href="?tahrir=<?= $x['id'] ?>">Tahrirlash</a>
<form method="post" class="d-inline" onsubmit="return confirm('O‘chirilsinmi?')"><input type="hidden" name="csrf" value="<?= csrf() ?>">
<input type="hidden" name="id" value="<?= $x['id'] ?>"><button name="ochir" class="btn btn-sm btn-danger">O‘chirish</button></form></td></tr>
<?php endforeach ?></table>
<h4>Bronlar</h4><table class="table"><tr><th>Mehmon</th><th>Xona</th><th>Telefon</th><th>Kirish</th><th>Chiqish</th></tr>
<?php foreach ($bron as $b): ?><tr><?php foreach ($b as $v): ?><td><?= e($v) ?></td><?php endforeach ?></tr><?php endforeach ?>
</table></div><script src="js/script.js"></script></body></html>
