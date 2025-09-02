<?php
require_once __DIR__.'/auth.php';
function has_role($role){
  return is_logged_in() && (current_user()['role'] === $role);
}
function require_role($role){
  if(!has_role($role)){
    http_response_code(403); die('Forbidden: insufficient privileges.');
  }
}
?>
