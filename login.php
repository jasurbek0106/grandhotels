<?php require 'db.php';
if (isset($_GET['chiqish'])) { session_destroy(); header('Location: index.php'); exit; }
$xato = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $login = trim($_POST['login'] ?? ''); $parol = $_POST['parol'] ?? '';
    if (isset($_POST['royxat'])) {
        $ism = trim($_POST['ism'] ?? '');
        if (mb_strlen($ism) < 2 || !preg_match('/^\w{4,30}$/', $login) || strlen($parol) < 6)
            $xato = 'Ism, login (4+) yoki parol (6+) noto‘g‘ri';
        elseif (q("SELECT id FROM users WHERE login=?", [$login])->get_result()->num_rows)
            $xato = 'Bu login band';
        else
            q("INSERT INTO users (ism,login,parol) VALUES (?,?,?)", [$ism, $login, password_hash($parol, PASSWORD_DEFAULT)]);
    }
    if (!$xato) {
        $u = q("SELECT * FROM users WHERE login=?", [$login])->get_result()->fetch_assoc();
        if ($u && password_verify($parol, $u['parol'])) {
            session_regenerate_id(true);
            $_SESSION['id'] = $u['id']; $_SESSION['ism'] = $u['ism']; $_SESSION['rol'] = $u['rol'];
            header('Location: ' . ($u['rol'] === 'admin' ? 'admin.php' : 'index.php')); exit;
        }
        $xato = 'Login yoki parol xato';
    }
}
?>
<!DOCTYPE html><html lang="uz"><head><meta charset="UTF-8"><title>Kirish</title>
<link rel="stylesheet" href="css/bootstrap.min.css"></head>
<body class="bg-light"><div class="container my-5"><a href="index.php">← Bosh sahifa</a>
<?php if ($xato): ?><div class="alert alert-danger mt-2"><?= e($xato) ?></div><?php endif ?>
<div class="row g-4 mt-1">
<form method="post" class="col-6"><h3>Kirish</h3><input type="hidden" name="csrf" value="<?= csrf() ?>">
  <input name="login" class="form-control mb-2" placeholder="Login" required>
  <input type="password" name="parol" class="form-control mb-2" placeholder="Parol" required>
  <button class="btn btn-dark">Kirish</button></form>
<form method="post" class="col-6"><h3>Ro‘yxatdan o‘tish</h3><input type="hidden" name="csrf" value="<?= csrf() ?>">
  <input name="ism" class="form-control mb-2" placeholder="Ism" required>
  <input name="login" id="yangilogin" class="form-control" placeholder="Login" required><small id="holat"></small>
  <input type="password" name="parol" id="parol" class="form-control my-2" placeholder="Parol" required>
  <label><input type="checkbox" id="korsat"> Parolni ko‘rsatish</label><br>
  <button name="royxat" class="btn btn-warning mt-2">Ro‘yxatdan o‘tish</button></form>
</div></div><script src="js/script.js"></script></body></html>
