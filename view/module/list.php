<section class="py-5 bg-light"><div class="container">
 <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
  <div><h2 class="h3 fw-bold"><i class="fa-solid fa-<?=e($module['icon'])?> me-2"></i><?=e($module['title'])?></h2><p class="text-muted mb-0">Explora y administra <?=e(strtolower($module['title']))?> del universo Miraculous.</p></div>
  <?php if(isset($_SESSION['login'])): ?><a class="btn btn-primary" href="/<?=e($slug)?>/new">Agregar <?=e($module['singular'])?></a><?php endif ?>
 </div>
 <?php if(isset($_SESSION['flash'])): ?><div class="alert alert-success" role="status"><?=e($_SESSION['flash'])?></div><?php unset($_SESSION['flash']); endif ?>
 <label class="form-label" for="module-filter">Buscar en <?=e(strtolower($module['title']))?></label><input id="module-filter" class="form-control mb-4" type="search" placeholder="Escribe para filtrar los registros">
 <div class="card shadow-sm border-0"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><caption class="px-3">Registros de <?=e(strtolower($module['title']))?></caption>
 <thead><tr><th scope="col">ID</th><?php foreach($module['fields'] as $field=>$spec): if($spec[1]==='password') continue; ?><th scope="col"><?=e($spec[0])?></th><?php endforeach ?><?php if(isset($_SESSION['login'])): ?><th scope="col">Acciones</th><?php endif ?></tr></thead>
 <tbody id="module-rows"><?php foreach($records as $r): ?><tr><th scope="row"><?=$r->id()?></th>
 <?php foreach($module['fields'] as $field=>$spec): if($spec[1]==='password') continue; ?><td class="module-cell"><?=e($spec[1]==='season' ? ($seasons[$r->get($field)] ?? 'Temporada eliminada') : $r->get($field))?></td><?php endforeach ?>
 <?php if(isset($_SESSION['login'])): ?><td><div class="d-flex gap-2"><a class="btn btn-sm btn-outline-primary" href="/<?=e($slug)?>/edit?id=<?=$r->id()?>" aria-label="Editar registro <?=$r->id()?>">Editar</a>
 <?php if($slug!=='usuarios' || $r->id()!==$_SESSION['userId']): ?><form method="post" action="/<?=e($slug)?>/delete" class="form-delete" data-confirm="<?=e($slug==='temporadas'?'¿Eliminar la temporada y sus episodios y reseñas?':'¿Eliminar este registro?')?>"><?=csrfField()?><input type="hidden" name="id" value="<?=$r->id()?>"><button class="btn btn-sm btn-outline-danger" aria-label="Eliminar registro <?=$r->id()?>">Eliminar</button></form><?php endif ?>
 </div></td><?php endif ?></tr><?php endforeach ?></tbody></table></div>
 <?php if(!$records): ?><p class="text-muted text-center p-4">No hay registros. Agrega el primero para comenzar.</p><?php endif ?></div>
</div></section>
