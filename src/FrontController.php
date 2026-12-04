<?php
final class FrontController
{
 public function __construct(private array $modules) {}
 public function getRoute(): void {
  $route=rtrim(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH) ?? '/', '/') ?: '/';
  if(!in_array($_SERVER['REQUEST_METHOD'],['GET','POST'],true)) { http_response_code(405); header('Allow: GET, POST'); throw new DomainException('Método no permitido.'); }
  if($route==='/') { require __DIR__.'/../view/home.php'; return; }
  if($route==='/login') { (new AuthController())->login(); return; }
  if($route==='/logout') {
   if($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); header('Allow: POST'); throw new DomainException('Usa el botón Cerrar sesión.'); }
   Security::verify(); Security::logout(); header('Location: /',true,303); return;
  }
  if(!preg_match('#^/([a-z]+)/([a-z]+)$#',$route,$m) || !isset($this->modules[$m[1]])) { http_response_code(404); throw new DomainException('Página no encontrada.'); }
  [$full,$slug,$action]=$m; $module=$this->modules[$slug];
  if((!($module['public'] ?? false) || $action!=='main') && !isset($_SESSION['login'])) { header('Location: /login',true,303); return; }
  (new ModuleController($slug,$module))->handle($action);
 }
}
