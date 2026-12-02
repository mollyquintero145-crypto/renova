<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>ReNova | Construye un mejor mañana</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <!-- MENU DE NAVEGACION -->
    <header class="navbar">
        <div class="logo">
             ReNova
            <small>Construye un mejor mañana</small>
        </div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="materiales/publicar.php">
                Publicar residuos
            </a>
            <a href="materiales/buscar.php">
                Buscar materiales
            </a>
            <a href="#nosotros">Sobre nosotros</a>
            <a href="#contacto">Contacto</a>
        </nav>
        <div class="botones">
            <a href="usuarios/login.php"
               class="btn-login">Iniciar sesión</a>
            <a href="usuarios/registro.php"
               class="btn-registro">Registrarse</a>
        </div>
    </header>
    <!-- PORTADA PRINCIPAL -->
    <section class="hero">
        <div class="hero-texto">
            <h1>RENOVA</h1>
            <h2>
                Todos merecemos 
                nuevas oportunidades
            </h2>
            <p>
                Conecta, reutiliza y cuida el planeta.
                Aquí puedes encontrar y compartir materiales
                de construcción que aún pueden ser útiles.
            </p>
            <a href="materiales/buscar.php"
               class="btn-principal">
                Explorar ahora →
            </a>
        </div>
        
    </section>
    <!-- BENEFICIOS -->
    <section class="beneficios">
        <div>
            <h3> Reduce residuos</h3>
            <p>Disminuye el impacto ambiental.</p>
        </div>
        <div>
            <h3> Reutiliza materiales</h3>
            <p>Dale un nuevo uso a lo que ya existe.</p>
        </div>
        <div>
            <h3> Conecta tu comunidad</h3>
            <p>Encuentra o comparte recursos.</p>
        </div>
        <div>
            <h3> Construye un futuro verde</h3>
            <p>Pequeñas acciones, grandes cambios.</p>
        </div>
    </section>
    <!-- MATERIALES DISPONIBLES -->
    <section class="materiales">
        <h2>Residuos disponibles</h2>
        <div class="contenedor-tarjetas">
            <div class="tarjeta">
                <img src="img/pintura.jpeg"
                     alt="Pintura sobrante">
                <h3>Pintura sobrante</h3>
                <p>Bosa, Bogotá</p>
                <a href="materiales/buscar.php">
                    Ver más
                </a>
            </div>
            <div class="tarjeta">
                <img src="img/ceramica.jpeg"
                     alt="Cerámicas">
                <h3>Cerámicas</h3>
                <p>Kennedy, Bogotá </p>
                <a href="materiales/buscar.php">
                    Ver más
                </a>
            </div>
            <div class="tarjeta">
                <img src="img/maderas.jpeg"
                     alt="Madera">
                <h3>Madera</h3>
                <p>Suba, Bogotá </p>
                <a href="materiales/buscar.php">
                    Ver más
                </a>
            </div>
        </div>
    </section>
    <!-- COMO FUNCIONA -->
    <section class="funciona" id="nosotros">
        <h2>¿Cómo funciona?</h2>
        <p>1. Regístrate y publica los materiales
           que ya no necesitas.</p>
        <p>2. Busca residuos disponibles en la plataforma.</p>
        <p>3. Contacta con el proveedor y dale un nuevo uso.</p>
    </section>
    <!-- PIE DE PAGINA -->
    <footer id="contacto">
        <h2> RENOVA</h2>
        <p>
        Construyendo juntos un mundo más sostenible.
        </p>
        <p>© 2026 ReNova. Todos los derechos reservados.</p>
    </footer>
    <script src="js/scripts.js"></script>
</body>
</html>