<?php
final class AuthController
{
 public function login(): void {
  $error='';
  if($_SERVER['REQUEST_METHOD']==='POST') {
   Security::verify(); $identity=$_POST['email'] ?? ''; $password=$_POST['password'] ?? '';
   if(!is_string($identity) || !is_string($password)) { http_response_code(400); throw new DomainException('Credenciales inválidas.'); }
   $q=Database::getInstance()->connection()->prepare('SELECT * FROM user WHERE email=? OR name=? LIMIT 2');
   $q->execute([trim($identity),trim($identity)]); $users=$q->fetchAll(); $user=count($users)===1 ? $users[0] : null;
   if($user && password_verify($password,$user['password'])) {
    session_regenerate_id(true); $_SESSION['login']=1; $_SESSION['userId']=(int)$user['id'];
    $_SESSION['userName']=$user['name']; $_SESSION['userEmail']=$user['email']; $_SESSION['csrf']=bin2hex(random_bytes(32));
    SimpleLogger::getInstance()->info('Inicio de sesión',['user'=>$user['id']]); header('Location: /',true,303); return;
   }
   http_response_code(401); $error='Usuario o contraseña incorrectos. Si hay nombres repetidos, utiliza tu correo.';
  }
  require __DIR__.'/../../view/module/login.php';
 }
}
