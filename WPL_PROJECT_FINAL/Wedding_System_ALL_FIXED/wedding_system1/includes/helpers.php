<?php
function h($str){ return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect($url){ header("Location: ".$url); exit; }
function flash_set($key, $msg){ $_SESSION[$key] = $msg; }
function flash_get($key){
  if (!isset($_SESSION[$key])) return null;
  $m = $_SESSION[$key];
  unset($_SESSION[$key]);
  return $m;
}
