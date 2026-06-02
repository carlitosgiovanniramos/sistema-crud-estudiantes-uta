<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>UTA</title>
    <link rel="stylesheet" href="css/styles.css" />
    <link
      rel="stylesheet"
      type="text/css"
      href="jquery/themes/black/easyui.css"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="jquery/themes/icon.css"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="jquery/themes/color.css"
    />
    <link
      rel="stylesheet"
      type="text/css"
      href="jquery/demo/demo.css"
    />
    <script
      type="text/javascript"
      src="jquery/jquery.min.js"
    ></script>
    <script
      type="text/javascript"
      src="jquery/jquery.easyui.min.js"
    ></script>
  </head>
  <body>
    <header>
      <img src="images/LogoUTA.png" alt="logoUTA" />
    </header>

    <nav>
      <ul>
        <li><a href="index.php?opcion=inicio">Inicio</a></li>
        <li><a href="index.php?opcion=nosotros">Nosotros</a></li>
        <li><a href="index.php?opcion=servicios">Servicios</a></li>
        <li><a href="index.php?opcion=contactanos">Contactanos</a></li>
      </ul>
    </nav>

    <main>
      <section>
        <article>
          <?php
          $mvc = new ControllerEnlacesPaginas();
          $mvc->EnlacesPaginasModelo();
          ?>
        </article>
      </section>
    </main>
    <footer>
      <p>&copy; 2023 Mi Sitio Web. Todos los derechos reservados.</p>
    </footer>
  </body>
</html>
