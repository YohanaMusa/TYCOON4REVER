<?php
require_once __DIR__."/../includes/db.php";
require_once __DIR__."/../includes/helpers.php"; // function e() nk

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$email  = trim($_POST['email'] ?? '');
$code   = trim($_POST['code'] ?? '');
$password = $_POST['password'] ?? '';
$password2= $_POST['password2'] ?? '';

if($action==='send_code'){
    if(!$email){ echo json_encode(['ok'=>false,'msg'=>'Email required']); exit; }
    $stmt=$pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->execute([$email]);
    $user=$stmt->fetch();
    if(!$user){ echo json_encode(['ok'=>false,'msg'=>'No account found']); exit; }

    $reset_code=rand(100000,999999);
    $expires = date("Y-m-d H:i:s",time()+600); // dakika 10 validity

    // Hifadhi code
    $pdo->prepare("UPDATE users SET reset_code=?, reset_expires=? WHERE id=?")
        ->execute([$reset_code,$expires,$user['id']]);

    // TODO: tumia mail() au PHPMailer
    // mail($email,"Password Reset Code","Your reset code: $reset_code");

    echo json_encode(['ok'=>true,'msg'=>'Code sent to your email','debug'=>$reset_code]); 
    exit;
}

if($action==='verify_code'){
    $stmt=$pdo->prepare("SELECT id,reset_expires FROM users WHERE email=? AND reset_code=? LIMIT 1");
    $stmt->execute([$email,$code]);
    $user=$stmt->fetch();
    if(!$user){ echo json_encode(['ok'=>false,'msg'=>'Invalid code']); exit; }

    if(strtotime($user['reset_expires']) < time()){
        echo json_encode(['ok'=>false,'msg'=>'Code expired']); exit;
    }
    echo json_encode(['ok'=>true,'msg'=>'Code verified']); exit;
}

if($action==='reset_password'){
    if($password!==$password2){ echo json_encode(['ok'=>false,'msg'=>'Passwords do not match']); exit; }
    if(strlen($password)<6){ echo json_encode(['ok'=>false,'msg'=>'Password too short']); exit; }

    $stmt=$pdo->prepare("SELECT id FROM users WHERE email=? AND reset_code=? LIMIT 1");
    $stmt->execute([$email,$code]);
    $user=$stmt->fetch();
    if(!$user){ echo json_encode(['ok'=>false,'msg'=>'Invalid code']); exit; }

    // Save password
    $hash=password_hash($password,PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE users SET password=?, reset_code=NULL, reset_expires=NULL WHERE id=?")
        ->execute([$hash,$user['id']]);

    echo json_encode(['ok'=>true,'msg'=>'Password successfully reset. You can login now.']); 
    exit;
}

echo json_encode(['ok'=>false,'msg'=>'Invalid request']);
