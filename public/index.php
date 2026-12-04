<?php
chdir(dirname(__DIR__));
require_once './src/loader.php';
Security::boot();
$base='';
ob_start();
try {
    $frontController->getRoute();
} catch (DomainException $ex) {
    if(http_response_code()===200) http_response_code(400);
    echo '<section class="container py-5"><div class="alert alert-danger" role="alert">'.e($ex->getMessage()).'</div><a href="/">Volver al inicio</a></section>';
} catch (Throwable $ex) {
    http_response_code(500);
    error_log('ED3: '.$ex->getMessage());
    echo '<section class="container py-5"><div class="alert alert-danger" role="alert">No se pudo completar la operación. Inténtalo de nuevo.</div></section>';
}
$content=ob_get_clean();
if(http_response_code()>=300 && http_response_code()<400) exit;
?>
<!DOCTYPE html>
<html lang="es"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Miraculous - Catálogo y Reseñas</title>
<link rel="icon" type="image/svg+xml" href="/resources/imagenes/ladybug.svg">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;600;700&display=swap">
<link rel="stylesheet" href="/resources/css/style.css">
</head><body class="d-flex flex-column min-vh-100">
<?php include './view/static/header.php'; include './view/static/navigator.php'; ?>
<main id="inicio" class="flex-grow-1"><?=$content?></main>
<?php include './view/static/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/resources/js/main.js"></script>
</body></html>
