<?php
final class ModuleController
{
 private ModuleRepository $repository;
 public function __construct(private string $slug,private array $module) { $this->repository=new ModuleRepository($module); }
 public function handle(string $action): void {
  $module=$this->module; $slug=$this->slug; $errors=[]; $seasons=$this->repository->seasons();
  $id=filter_var($_POST['id'] ?? $_GET['id'] ?? 0,FILTER_VALIDATE_INT);
  if($id===false || $id<0) { http_response_code(400); throw new DomainException('Identificador inválido.'); }
  if(!in_array($action,['main','new','edit','delete'],true)) { http_response_code(404); throw new DomainException('Página no encontrada.'); }
  if($action==='delete') {
   if($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); header('Allow: POST'); throw new DomainException('La eliminación requiere un formulario.'); }
   Security::verify();
   if(!$this->repository->find($id)) { http_response_code(404); throw new DomainException('Registro no encontrado.'); }
   if($slug==='usuarios' && $id===$_SESSION['userId']) { http_response_code(422); throw new DomainException('No puedes eliminar tu propio usuario.'); }
   $this->repository->delete($id);
   SimpleLogger::getInstance()->info('Registro eliminado',['module'=>$slug,'id'=>$id,'user'=>$_SESSION['userId']]);
   $_SESSION['flash']='Registro eliminado.'; header("Location: /$slug/main",true,303); return;
  }
  if($action==='main') { $records=$this->repository->all(); require __DIR__.'/../../view/module/list.php'; return; }
  $record=$id ? $this->repository->find($id) : new ModuleRecord();
  if(!$record || ($action==='edit' && !$id)) { http_response_code(404); throw new DomainException('Registro no encontrado.'); }
  if($_SERVER['REQUEST_METHOD']==='POST') {
   Security::verify(); $values=['id'=>$id];
   foreach($module['fields'] as $key=>$spec) {
    [$label,$type]=$spec; $raw=$_POST[$key] ?? '';
    if(!is_string($raw)) { $errors[]="$label: valor inválido."; continue; }
    $v=$type==='password' ? $raw : trim($raw);
    if($type==='password' && $id && $v==='') continue;
    if($type==='number' || $type==='season') {
     $number=filter_var($v,FILTER_VALIDATE_INT);
     if($number===false || ($type==='season' ? !isset($seasons[$number]) : ($number<$spec[2] || $number>$spec[3]))) $errors[]="$label: selecciona un valor válido.";
     $v=$number;
    } else {
     if($v==='') $errors[]="$label es obligatorio.";
     if(mb_strlen($v)>$spec[2]) $errors[]="$label: máximo {$spec[2]} caracteres.";
     if($type==='email' && !filter_var($v,FILTER_VALIDATE_EMAIL)) $errors[]='Correo electrónico inválido.';
     if($type==='password' && (strlen($v)<12 || strlen($v)>72 || !preg_match('/[A-Za-z]/',$v) || !preg_match('/[0-9]/',$v))) $errors[]='La contraseña debe tener de 12 a 72 bytes e incluir letras y números.';
    }
    $values[$key]=$type==='password' ? password_hash($v,PASSWORD_DEFAULT) : $v;
   }
   $record=new ModuleRecord($values);
   if(!$errors) {
    try {
     $savedId=$this->repository->save($record);
     SimpleLogger::getInstance()->info($id?'Registro actualizado':'Registro creado',['module'=>$slug,'id'=>$savedId,'user'=>$_SESSION['userId']]);
     $_SESSION['flash']=$id?'Cambios guardados.':'Registro creado.'; header("Location: /$slug/main",true,303); return;
    } catch(PDOException $ex) {
     if($ex->getCode()==='23000') $errors[]='Ya existe el correo o el número de episodio de esa temporada, o la referencia ya no está disponible.';
     else throw $ex;
    }
   }
   http_response_code(422);
  }
  require __DIR__.'/../../view/module/form.php';
 }
}
