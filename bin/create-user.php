<?php
// Solo CLI: ADMIN_NAME, ADMIN_EMAIL, ADMIN_PHONE y ADMIN_PASSWORD en el entorno.
if(PHP_SAPI!=='cli') { http_response_code(404); exit; }
require dirname(__DIR__).'/src/persistence/Database.php';
$name=getenv('ADMIN_NAME'); $email=getenv('ADMIN_EMAIL'); $password=getenv('ADMIN_PASSWORD');
if(!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password ?: '')<12 || strlen($password)>72 || !preg_match('/[a-zA-Z]/',$password) || !preg_match('/[0-9]/',$password)) {
 fwrite(STDERR,"Define ADMIN_NAME, ADMIN_EMAIL y ADMIN_PASSWORD (12-72 bytes, letras y números).\n"); exit(1);
}
$q=Database::getInstance()->connection()->prepare('INSERT INTO user (name,phone,email,password) VALUES (?,?,?,?)');
$q->execute([$name,getenv('ADMIN_PHONE') ?: 'Sin especificar',$email,password_hash($password,PASSWORD_DEFAULT)]);
echo "Usuario creado.\n";
