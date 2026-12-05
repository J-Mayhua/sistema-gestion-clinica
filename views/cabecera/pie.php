<?php require_once __DIR__ . '/../../config/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer - HappyDent</title>
    
    <link rel="stylesheet" href="<?= e(app_url('assets/css/pie.css')) ?>">   
   
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>    
    <!-- Footer -->
    <div class="container-footer">
        <footer>
            <div class="redes-footer">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f icon-redes-footer"></i></a>
                <a href="#" aria-label="Google Plus"><i class="fab fa-google-plus-g icon-redes-footer"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram icon-redes-footer"></i></a>
                <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp icon-redes-footer"></i></a>
            </div>

            <hr>
            <h4>UBÍCANOS EN:<br>
            Av. Ejemplo 123 - Ciudad Demo<br>
            CONTACTOS:<br>
            CEL: 900 000 000<br>
            WHATSAPP: 900 000 000</h4>
            <p class="copyright">© <span id="current-year">2025</span> HappyDent - Todos los derechos reservados</p>
        </footer>
    </div>
</body>
</html>