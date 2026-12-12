<?php require 'db.php';
function javob($d) { header('Content-Type: application/json'); echo json_encode($d); exit; }
$a = $_GET['a'] ?? '';
$uid = $_SESSION['id'] ?? 0;

if ($a === 'login_tekshir')
    javob(['band' => q("SELECT id FROM users WHERE login=?", [$_GET['login'] ?? ''])->get_result()->num_rows > 0]);
if ($a === 'qidir')
    javob(q("SELECT id FROM xonalar WHERE nomi LIKE ?", ['%' . ($_GET['s'] ?? '') . '%'])->get_result()->fetch_all(MYSQLI_ASSOC));
if ($a === 'sharhlar')
    javob(q("SELECT ism, matn FROM sharhlar ORDER BY id DESC LIMIT 10")->get_result()->fetch_all(MYSQLI_ASSOC));
if ($a === 'bronlar')
    javob(q("SELECT b.id, x.nomi, b.kirish, b.chiqish FROM bronlar b JOIN xonalar x ON x.id=b.xona_id
             WHERE b.user_id=? ORDER BY b.id DESC", [$uid])->get_result()->fetch_all(MYSQLI_ASSOC));

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) javob(['xato' => 'Ruxsat yo‘q']);

if ($a === 'sharh_qosh') {
    $ism = trim($_POST['ism'] ?? ''); $matn = trim($_POST['matn'] ?? '');
    if (mb_strlen($ism) < 2 || mb_strlen($matn) < 5 || mb_strlen($matn) > 300) javob(['xato' => 'Ma’lumot noto‘g‘ri']);
    q("INSERT INTO sharhlar (ism, matn) VALUES (?, ?)", [$ism, $matn]);
    javob(['ok' => 'Fikr qo‘shildi']);
}
if (!$uid) javob(['xato' => 'Bron qilish uchun tizimga kiring']);

if ($a === 'bron_qosh') {
    $xona = (int)($_POST['xona'] ?? 0); $tel = $_POST['telefon'] ?? '';
    $k = $_POST['kirish'] ?? ''; $c = $_POST['chiqish'] ?? '';
    if (!preg_match('/^\+998\d{9}$/', $tel)) javob(['xato' => 'Telefon: +998XXXXXXXXX']);
    if (!strtotime($k) || !strtotime($c) || $k < date('Y-m-d') || $c <= $k) javob(['xato' => 'Sanalar noto‘g‘ri']);
    if (q("SELECT id FROM bronlar WHERE xona_id=? AND kirish<? AND chiqish>?", [$xona, $c, $k])->get_result()->num_rows)
        javob(['xato' => 'Bu sanalarda xona band']);
    q("INSERT INTO bronlar (user_id,xona_id,telefon,kirish,chiqish) VALUES (?,?,?,?,?)", [$uid, $xona, $tel, $k, $c]);
    javob(['ok' => 'Xona bron qilindi']);
}
if ($a === 'bron_ochir') {
    q("DELETE FROM bronlar WHERE id=? AND user_id=?", [(int)$_POST['id'], $uid]);
    javob(['ok' => 'Bron bekor qilindi']);
}
