<section class="py-5 bg-light"><div class="container"><div class="max-w-700 mx-auto">
 <h2 class="h3 fw-bold"><?= $record->id()?'Editar':'Agregar' ?> <?=e($module['singular'])?></h2>
 <?php foreach($errors as $error): ?><div class="alert alert-danger" role="alert"><?=e($error)?></div><?php endforeach ?>
 <form method="post" action="/<?=e($slug)?>/<?=$record->id()?'edit':'new'?>" class="card card-body shadow-sm border-0 p-4 form-data">
 <?=csrfField()?><input type="hidden" name="id" value="<?=$record->id()?>">
 <?php foreach($module['fields'] as $field=>$spec): [$label,$type]=$spec; ?><div class="mb-3"><label for="<?=e($field)?>" class="form-label fw-semibold"><?=e($label)?></label>
 <?php if($type==='textarea'): ?><textarea class="form-control" id="<?=e($field)?>" name="<?=e($field)?>" rows="4" maxlength="<?=$spec[2]?>" required><?=e($record->get($field))?></textarea>
 <?php elseif($type==='season'): ?><select class="form-select" id="<?=e($field)?>" name="<?=e($field)?>" required><option value="">Selecciona una temporada</option><?php foreach($seasons as $sid=>$name): ?><option value="<?=$sid?>" <?=$sid==$record->get($field)?'selected':''?>><?=e($name)?></option><?php endforeach ?></select>
 <?php else: ?><input class="form-control" id="<?=e($field)?>" name="<?=e($field)?>" type="<?=e($type)?>" value="<?=$type==='password'?'':e($record->get($field))?>" <?=$type==='number'?'min="'.$spec[2].'" max="'.$spec[3].'"':'maxlength="'.$spec[2].'"'?> <?=($type==='password' && $record->id())?'':'required'?> <?=$type==='password'?'autocomplete="new-password" minlength="12"':''?>><?php endif ?>
 <?php if($type==='password'): ?><div class="form-text">12 a 72 caracteres, con letras y números. <?=$record->id()?'Deja vacío para conservar la contraseña.':''?></div><?php endif ?></div><?php endforeach ?>
 <div class="d-flex justify-content-end gap-2"><a class="btn btn-outline-secondary" href="/<?=e($slug)?>/main">Cancelar</a><button class="btn btn-primary" type="submit">Guardar</button></div>
 </form></div></div></section>
