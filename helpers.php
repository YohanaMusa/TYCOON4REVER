<?php
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($v){ return number_format((float)$v, 2); }
function is_post(){ return $_SERVER['REQUEST_METHOD']==='POST'; }
?>
