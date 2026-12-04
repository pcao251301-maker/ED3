<?php $uri=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm" aria-label="Navegación Principal"><div class="container">
<a class="navbar-brand d-lg-none" href="/">Miraculous</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="navbarMain"><ul class="navbar-nav w-100 justify-content-around fw-semibold">
<li class="nav-item"><a class="nav-link <?=$uri==='/'?'active':''?>" href="/">Inicio</a></li>
<?php foreach($modules as $slug=>$module): ?>
<li class="nav-item"><a class="nav-link <?=str_starts_with($uri,'/'.$slug.'/')?'active':''?>" href="/<?=e($slug)?>/main"><i class="fa-solid fa-<?=e($module['icon'])?> me-1" aria-hidden="true"></i><?=e($module['title'])?><?php if(!($module['public'] ?? false) && !isset($_SESSION['login'])): ?><span class="ms-1" title="Requiere iniciar sesión" aria-label="Requiere iniciar sesión">🔒</span><?php endif ?></a></li>
<?php endforeach ?></ul></div></div></nav>
