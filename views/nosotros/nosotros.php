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
     <!--
    <h1>Bienvenida a mi mundo</h1>-->
    <!--Header - menu-->
    <header>
            
    <div class="hora">HORARIO: LUNES A VIERNES - 9am a 7pm / SÁBADOS - 9am a 1pm</div>
    <div class="header-content">
    <div class="logo">
        <img src="../../assets/images/tarjeta.jpg" alt="Logo" class="logo-img" width="80" height="80">
        <a href="../../index.php"> <h1>Happy<b>Dent</b></h1></a>
    </div>
                
    <div class="menu" id="show-menu">
                <nav>
                    <ul>
                    <li><a href="../../index.php"><div class="icon-square"><i class="fas fa-home"></i></div> INICIO</a></li>
                   <li><a href="../especialidades/especialidades.php"><div class="icon-square"><i class="fab fa-youtube"></i></div> ESPECIALIDADES</a></li>

<li><a href="../doctor/login.php"><div class="icon-square"><i class="fas fa-headset"></i></div> DOCTOR</a></li>
<li><a href="../users/login_register.php"><div class="icon-square"><i class="fas fa-home"></i></div> ACCEDER</a></li>

                        

                        
                    </ul>
                </nav>
            </div>
        </div>
        <div id="icon-menu">
            <i class="fas fa-bars"></i>
        </div>
    </header>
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