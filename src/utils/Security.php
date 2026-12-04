<?php
final class Security
{
 public static function boot(): void {
  ini_set('session.use_strict_mode','1');
  session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','samesite'=>'Lax','path'=>'/']);
  session_start();
  if(isset($_SESSION['last_activity']) && time()-$_SESSION['last_activity']>1800) { $_SESSION=[]; session_regenerate_id(true); }
  $_SESSION['last_activity']=time(); $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
  header('X-Content-Type-Options: nosniff'); header('X-Frame-Options: SAMEORIGIN'); header('Referrer-Policy: same-origin'); header('Cache-Control: no-store');
 }
 public static function token(): string { return $_SESSION['csrf']; }
 public static function verify(): void {
  $token=$_POST['csrf'] ?? '';
  if(!is_string($token) || !hash_equals(self::token(),$token)) { http_response_code(403); throw new DomainException('Formulario caducado o inválido. Recarga la página.'); }
 }
 public static function logout(): void {
  $_SESSION=[]; $c=session_get_cookie_params();
  setcookie(session_name(),'',time()-42000,$c['path'],$c['domain'],$c['secure'],$c['httponly']); session_destroy();
 }
}
function e(mixed $v): string { return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function csrfField(): string { return '<input type="hidden" name="csrf" value="'.e(Security::token()).'">'; }
