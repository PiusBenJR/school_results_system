<?php
require "config.php";
if(logged_in()){ header("Location: index.php"); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u=trim($_POST['username']??''); $p=$_POST['password']??'';
    $st=$pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1"); $st->execute([$u]); $user=$st->fetch();
    if($user && password_verify($p,$user['password'])){
        $_SESSION['user_id']=$user['id']; $_SESSION['username']=$user['username'];
        header("Location: index.php"); exit;
    }
    $error="Invalid username or password.";
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>School Results Login</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login"><div class="login-card"><h1>School Results</h1><p>Examination Management System</p>
<?php if($error): ?><div class="alert danger"><?=e($error)?></div><?php endif;?>
<form method="post"><input name="username" placeholder="Username" required><input type="password" name="password" placeholder="Password" required><button>Login</button></form>
<small>Default: admin / admin123</small></div></body></html>
