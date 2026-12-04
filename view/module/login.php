<section class="py-5 bg-light"><div class="container"><div class="max-w-700 mx-auto">
 <h2 class="h3 fw-bold">Iniciar sesión</h2><p class="text-muted">Usa tu correo o nombre de usuario para administrar el catálogo.</p>
 <?php if($error): ?><div class="alert alert-danger" role="alert"><?=e($error)?></div><?php endif ?>
 <form method="post" action="/login" class="card card-body shadow-sm p-4 form-data"><?=csrfField()?>
 <div class="mb-3"><label for="email" class="form-label">Correo o usuario</label><input id="email" name="email" class="form-control" autocomplete="username" required maxlength="100" value="<?=e(is_string($_POST['email'] ?? '') ? ($_POST['email'] ?? '') : '')?>"></div>
 <div class="mb-4"><label for="password" class="form-label">Contraseña</label><input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required></div>
 <button class="btn btn-primary" type="submit">Entrar</button></form>
 </div></div></section>
