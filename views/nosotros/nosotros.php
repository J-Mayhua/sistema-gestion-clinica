<?php require_once __DIR__ . '/../../config/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros</title>
   
    <link rel="stylesheet" href="../../assets/css/nosotros.css"> 
    <link rel="stylesheet" href="../../assets/css/mision.css"> 
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">

</head>
<body>
    <?php $headerVariant = 'public'; include __DIR__ . '/../cabecera/cabecera.php'; ?>
   <!--Portada-->
   <div class="container-all" id="move-content">

<div class="article-container-cover">
    <h1 id="titulopag">    
</h1>
</div>     
   <!-- Sección Misión y Visión -->
<!-- Sección Misión y Visión -->
<div class="vision-mision-container">
  <div class="vision-container">
    <img class="circular-image" src="../../assets/images/vision.jpg" alt="Visión de la empresa">
    <h2>VISION</h2>
    <p>Para el año 2025 la Clínica HAPPY DENT será reconocida por el desarrollo de centros de cuidado clínico con enfoque de atención basada en valor, consolidándose como una institución con estándares superiores de calidad, innovación y desarrollo tecnológico y como un gran lugar para trabajar.</p>
  </div>
  
  <div class="mision-container">
    <h2>MISION</h2>
    <p>Contribuir al cuidado de la vida y la recuperación de la salud, a través de la prestación de servicios de alta complejidad, centrados en la persona, con un equipo humano cálido y calificado para alcanzar desenlaces clínicos superiores, promover el cuidado del medio ambiente, la sostenibilidad económica y la permanencia en el tiempo.</p>
    <img class="circular-image" src="../../assets/images/mision.jpg" alt="Misión de la empresa">
  </div>
</div>
 <!--Contenido de letras-->
 

</div>

    <script src="../../assets/js/script_menu.js"></script>
    <script src="../../assets/js/styles.js"></script>


    <a href="<?= e(app_url('views/users/logout.php')) ?>">Cerrar sesión</a>
<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>