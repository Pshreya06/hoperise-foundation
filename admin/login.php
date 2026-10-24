<?php
declare(strict_types=1); session_start(); require dirname(__DIR__).'/db.php';
if (!empty($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $u=trim((string)($_POST['username']??'')); $p=(string)($_POST['password']??'');
 $st=$pdo->prepare('SELECT id,username,password_hash FROM admins WHERE username=:u LIMIT 1'); $st->execute(['u'=>$u]); $a=$st->fetch();
 if ($a && password_verify($p,$a['password_hash'])) { session_regenerate_id(true); $_SESSION['admin_id']=$a['id']; $_SESSION['admin_username']=$a['username']; header('Location: dashboard.php'); exit; }
 $error='Invalid username or password.';
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | HopeRise</title><link rel="stylesheet" href="../style.css"></head><body><main style="max-width:480px;margin:8vh auto;padding:2rem"><h1>Admin Login</h1><?php if($error): ?><p role="alert"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></p><?php endif; ?><form method="post" autocomplete="on"><p><label for="username">Username</label><input id="username" name="username" required maxlength="80" autocomplete="username"></p><p><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></p><button class="primary-button" type="submit">Log in</button></form><p><a href="../index.html">Back to website</a></p></main></body></html>
