<section class="hero-section text-white text-center py-5 position-relative overflow-hidden">
    <div class="container py-4 position-relative z-1">
        <div class="row justify-content-center">
            <div class="col-lg-8 hero-box">
                <span class="badge bg-dark fs-6 mb-3 px-3 py-2 rounded-pill"><i class="fa-solid fa-star me-1"></i> Equipo Miraculous</span>
                <h2 class="display-5 fw-bold mb-3 text-white">Reseñas de temporadas de Miraculous</h2>
                <p class="lead mb-4">Consulta las temporadas de <em>Miraculous: Las aventuras de Ladybug</em> y comparte tu opinión con reseñas y calificaciones de 1 a 5 estrellas.</p>
                <a href="./temporadas/main" class="btn btn-light btn-lg px-4 shadow mb-2"><i class="fa-solid fa-tv me-1"></i> Ver temporadas</a>
                <a href="./resenas/main" class="btn btn-dark btn-lg px-4 shadow mb-2"><i class="fa-solid fa-pen-to-square me-1"></i> Escribir reseña</a>
            </div>
        </div>
    </div>
    <div class="hero-bg-overlay"></div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">¿Qué puedes hacer aquí?</h2>
            <p class="text-muted">Este sistema reúne la información de cada temporada de la serie y las reseñas que escriben los usuarios registrados.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <article class="card h-100 shadow-sm border-0 hover-lift card-miraculous text-center">
                    <div class="card-body p-4">
                        <div class="icon-circle bg-primary text-white mx-auto mb-3"><i class="fa-solid fa-tv fs-4"></i></div>
                        <h3 class="h5 fw-bold">Temporadas</h3>
                        <p class="text-muted small">Consulta el año de estreno y de qué trata cada temporada. Disponible para todos.</p>
                        <a href="./temporadas/main" class="btn btn-outline-primary btn-sm">Ir a temporadas</a>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="card h-100 shadow-sm border-0 hover-lift card-miraculous card-cat text-center">
                    <div class="card-body p-4">
                        <div class="icon-circle bg-success text-white mx-auto mb-3"><i class="fa-solid fa-star fs-4"></i></div>
                        <h3 class="h5 fw-bold">Reseñas</h3>
                        <p class="text-muted small">Escribe, edita y elimina reseñas de cada temporada. <strong>Requiere iniciar sesión.</strong></p>
                        <a href="./resenas/main" class="btn btn-outline-primary btn-sm">Ir a reseñas</a>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="card h-100 shadow-sm border-0 hover-lift card-miraculous text-center">
                    <div class="card-body p-4">
                        <div class="icon-circle bg-dark text-white mx-auto mb-3"><i class="fa-solid fa-users fs-4"></i></div>
                        <h3 class="h5 fw-bold">Usuarios</h3>
                        <p class="text-muted small">Administra a las personas que pueden iniciar sesión. <strong>Requiere iniciar sesión.</strong></p>
                        <a href="./usuarios/main" class="btn btn-outline-primary btn-sm">Ir a usuarios</a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light" aria-labelledby="catalogo-heading"><div class="container">
<h2 id="catalogo-heading" class="h3 text-center mb-4">Explora el universo Miraculous</h2>
<div class="row g-4">
<?php foreach(['personajes'=>['Personajes','Conoce sus identidades y su historia.','mask'],'episodios'=>['Episodios','Organiza los capítulos por temporada.','film'],'miraculous'=>['Miraculous','Descubre los kwamis, poderes y joyas.','gem']] as $slug=>$card): ?>
<div class="col-md-4"><article class="card h-100 shadow-sm border-0 card-miraculous text-center"><div class="card-body p-4"><i class="fa-solid fa-<?=e($card[2])?> fs-2 text-primary mb-3" aria-hidden="true"></i><h3 class="h5"><?=e($card[0])?></h3><p><?=e($card[1])?></p><p class="small text-muted">Requiere iniciar sesión.</p><a class="btn btn-outline-primary" href="/<?=e($slug)?>/main">Ver <?=e(strtolower($card[0]))?></a></div></article></div>
<?php endforeach ?></div></div></section>
<section id="portada" class="py-5 bg-light border-top">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5 text-center">
                <img src="./resources/imagenes/logo.jpeg" alt="Logotipo oficial UPEMOR" class="logo-img rounded bg-white p-2 shadow-sm mb-3" style="height: 120px; width: auto;">
                <h2 class="h4 fw-bold">Universidad Politécnica del Estado de Morelos</h2>
                <dl class="portada-datos mb-3">
                    <dt>Carrera</dt>
                    <dd>Ingeniería en Tecnologías de la Información e Innovación Digital</dd>
                    <dt>Asignatura</dt>
                    <dd>Aplicaciones Web</dd>
                    <dt>Profesora</dt>
                    <dd>Nancy Zuñiga E.</dd>
                    <dt>Evidencia</dt>
                    <dd>Evidencia de producto Unidad 4: Publicación de Aplicaciones Web</dd>
                </dl>
                <a href="https://github.com/pcao251301-maker/ED3" target="_blank" rel="noopener" class="btn btn-dark"><i class="fa-brands fa-github me-1"></i> Repositorio en GitHub</a>
            </div>
            <div class="col-lg-7">
                <div class="card shadow-sm border-0 card-miraculous">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-people-group text-primary me-2"></i>Integrantes del equipo</h3>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr><th scope="col">#</th><th scope="col">Nombre del alumno</th><th scope="col">Matrícula</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td>1</td><td>Arenal Araujo José Manuel</td><td>AAJO252151</td></tr>
                                    <tr><td>2</td><td>Poluceno Quevedo Karla Nicole</td><td>PQKO251689</td></tr>
                                    <tr><td>3</td><td>Popoca Cortez Andrés Cuauhtémoc</td><td>PCAO251301</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

