<header class="site-header text-white py-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="<?=$base?>/" class="d-flex align-items-center gap-3 text-decoration-none">
            <img src="<?=$base?>/resources/imagenes/ladybug.svg" alt="Logotipo Miraculous Reseñas" class="logo-img" style="height: 50px; width: auto;">
            <h1 class="h4 mb-0 fw-bold text-light">Miraculous <span class="text-mlb-red">Reseñas</span></h1>
        </a>
        <nav aria-label="Sesión de usuario">
            <ul class="nav align-items-center">
                <?php if(isset($_SESSION["login"])){ ?>
                    <li class="nav-item text-white-50 px-2"><i class="fa-solid fa-circle-user me-1"></i> <?=htmlspecialchars($_SESSION["userName"])?></li>
                    <li class="nav-item"><form method="post" action="/logout"><?=csrfField()?><button class="btn btn-sm btn-outline-light ms-2" type="submit">Cerrar sesión</button></form></li>
                <?php }else{ ?>
                    <li class="nav-item"><a href="<?=$base?>/login" class="btn btn-sm btn-primary ms-2"><i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar sesión</a></li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>

