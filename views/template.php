<html>
	<head>
        <title>CUARTO SOFTWARE</title>
	    <link rel="stylesheet" type="text/css" href="css/estilos.css">
		<link rel="stylesheet" type="text/css" href="https://www.jeasyui.com/easyui/themes/default/easyui.css">
		<link rel="stylesheet" type="text/css" href="https://www.jeasyui.com/easyui/themes/icon.css">
		<link rel="stylesheet" type="text/css" href="https://www.jeasyui.com/easyui/themes/color.css">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
		<script type="text/javascript" src="https://www.jeasyui.com/easyui/jquery.min.js"></script>
		<script type="text/javascript" src="https://www.jeasyui.com/easyui/jquery.easyui.min.js"></script>
	</head>

	<body>

		<header>
			<img src="imagenes/banner.png" alt="Banner" width="100%">
		</header>

		<nav>
			<ul>
				<li><a href="index.php?opcion=inicio">Inicio</a></li>
				<li><a href="index.php?opcion=nosotros">Nosotros</a></li>
				<li><a href="index.php?opcion=servicios">Servicios</a></li>
				<li><a href="index.php?opcion=contactanos">Contactanos</a></li>
			</ul>
		</nav>

        <article>
            <?php
                $mvc = new ControllerEnlacesPagina();
                $mvc->EnlacesPaginasModel();
            ?>
        </article>

		<footer>
			Derechos reservados por 4to Software
		</footer>

	</body>
</html>