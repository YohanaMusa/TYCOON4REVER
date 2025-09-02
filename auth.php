<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
require_once __DIR__.'/../config.php';
require_once __DIR__.'/db.php';

function current_user(){
  return $_SESSION['user'] ?? null;
}
function is_logged_in(){ return !!current_user(); }
function require_login(){
  if(!is_logged_in()){
    header('Location: '.BASE_URL.'/public/login.php'); exit;
  }
}
function login($email, $password){
  global $pdo;
  $st = $pdo->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
  $st->execute([$email]);
  $u = $st->fetch();
  if($u && password_verify($password, $u['password'])){
    $_SESSION['user'] = [
      'id'=>$u['id'],
      'name'=>$u['name'],
      'email'=>$u['email'],
      'role'=>$u['role']
    ];
    return true;
  }
  return false;
}
function logout(){
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
      $params = session_get_cookie_params();
      setcookie(session_name(), '', time() - 42000,
          $params['path'], $params['domain'],
          $params['secure'], $params['httponly']
      );
  }
  session_destroy();
}
?>
