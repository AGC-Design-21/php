<?php
/*
Template Name: Mi HTML Personalizado
*/
?>

<!DOCTYPE html>
<html class="avada-html-layout-wide avada-html-header-position-top" lang="es" prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb#">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
	<title>Reset - Asociación de Estudiantes</title>
	<meta name="description" content="Reset es una asociación de estudiantes sin ánimo de lucro perteneciente a la ETSII-UPM, dedicada a la robótica, electrónica, automática e informática.">
	<link rel="canonical" href="https://www.reset.etsii.upm.es/">
	<meta property="og:locale" content="es_ES">
	<meta property="og:type" content="website">
	<meta property="og:title" content="Reset - Asociación de Estudiantes">
	<meta property="og:description" content="Reset es una asociación de estudiantes sin ánimo de lucro perteneciente a la ETSII-UPM, dedicada a la robótica, electrónica, automática e informática.">
	<meta property="og:url" content="https://www.reset.etsii.upm.es/">
	<meta property="og:site_name" content="Reset">
	<meta property="og:image" content="wp-content/uploads/2017/10/Logo_Reset_259x67.png">
	<meta property="og:image:width" content="259">
	<meta property="og:image:height" content="67">
	<meta property="og:image:type" content="image/png">
	<link rel="shortcut icon" href="wp-content/uploads/2017/10/icon16.png" type="image/x-icon">
	<link rel="apple-touch-icon" sizes="180x180" href="wp-content/uploads/2017/10/Favicon_104x114.png">
	
	<style>
	@font-face {
		font-family: 'Techno';
		font-weight: 100;
		font-display: auto;
		src: url('wp-content/uploads/2022/10/techno_hideo.ttf') format('truetype');
	}
	
	:root {
		--awb-color-orange: #dc8700;
		--awb-color-dark-blue: #0b3558;
		--awb-color-white: #ffffff;
		--awb-color-light-gray: #f5f5f5;
		--awb-color-dark-gray: #333333;
	}
	
	* {
		margin: 0;
		padding: 0;
		box-sizing: border-box;
	}
	
	html { font-size: 16px; }
	body {
		font-family: "Open Sans", Arial, sans-serif;
		color: #333333;
		background-color: #ffffff;
		line-height: 1.6;
	}
	
	a { color: #dc8700; text-decoration: none; transition: all 0.3s ease; }
	a:hover { color: #c17100; }
	
	/* Header Styles */
	.fusion-header-wrapper {
		background-color: #0b3558;
		border-bottom: 1px solid #093148;
		padding: 15px 0;
		position: relative;
		z-index: 1000;
	}
	
	.fusion-header {
		max-width: 1170px;
		margin: 0 auto;
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 0 40px;
	}
	
	.fusion-logo-wrapper {
		display: flex;
		align-items: center;
		margin-right: 60px;
	}
	
	.fusion-logo img {
		max-height: 67px;
		width: auto;
		display: block;
	}
	
	.fusion-main-menu {
		display: flex;
		list-style: none;
		margin: 0;
		padding: 0;
		gap: 35px;
	}
	
	.fusion-menu-item {
		position: relative;
		list-style: none;
	}
	
	.fusion-menu-link {
		color: #ffffff;
		font-weight: 500;
		font-size: 14px;
		padding: 10px 0;
		display: block;
		border-bottom: 3px solid transparent;
		transition: all 0.3s ease;
	}
	
	.fusion-menu-link:hover {
		color: #dc8700;
		border-bottom-color: #dc8700;
	}
	
	.fusion-submenu {
		display: none;
		position: absolute;
		top: 100%;
		left: 0;
		background: #0b3558;
		border: 1px solid #093148;
		min-width: 200px;
		list-style: none;
		padding: 10px 0;
		box-shadow: 0 5px 15px rgba(0,0,0,0.3);
	}
	
	.fusion-menu-item:hover .fusion-submenu {
		display: block;
	}
	
	.fusion-submenu li {
		list-style: none;
	}
	
	.fusion-submenu a {
		display: block;
		padding: 10px 20px;
		color: #ffffff;
		font-size: 13px;
		border-left: 3px solid transparent;
	}
	
	.fusion-submenu a:hover {
		background-color: #104368;
		border-left-color: #dc8700;
	}
	
	/* Slider Styles */
	.fusion-slider-container {
		position: relative;
		width: 100%;
		height: 600px;
		background-size: cover;
		background-position: center;
		display: flex;
		align-items: center;
		justify-content: flex-start;
		overflow: hidden;
		margin: 0 0 40px 0;
	}
	
	.fusion-slider-container::before {
		content: '';
		position: absolute;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		background: rgba(0, 0, 0, 0.35);
		z-index: 1;
	}
	
	.slider-content {
		position: relative;
		z-index: 2;
		padding: 60px 80px;
		color: white;
		max-width: 700px;
	}
	
	.slider-content h1 {
		font-family: 'Techno', Arial, sans-serif;
		font-size: 72px;
		font-weight: 400;
		color: white;
		margin-bottom: 20px;
		text-shadow: 2px 2px 5px rgba(0,0,0,0.3);
	}
	
	.slider-content h2 {
		font-size: 28px;
		color: white;
		margin-bottom: 30px;
		font-weight: 300;
		text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
	}
	
	.slider-btn {
		display: inline-block;
		background-color: #dc8700;
		color: white;
		padding: 12px 30px;
		font-weight: 600;
		text-transform: uppercase;
		font-size: 11px;
		letter-spacing: 1px;
		border-radius: 2px;
		transition: background-color 0.3s ease;
	}
	
	.slider-btn:hover {
		background-color: #c17100;
	}
	
	/* Main Content */
	.fusion-main-container {
		max-width: 1170px;
		margin: 0 auto;
		padding: 0 40px;
		display: grid;
		grid-template-columns: 1fr 320px;
		gap: 40px;
	}
	
	.fusion-content-area {
		background-color: white;
		padding: 40px;
		border-radius: 3px;
	}
	
	.fusion-content-area h1 {
		font-family: 'Techno', Arial, sans-serif;
		font-size: 48px;
		color: #333333;
		margin-bottom: 30px;
		font-weight: 400;
	}
	
	.fusion-content-area p {
		margin-bottom: 20px;
		line-height: 1.8;
		text-align: justify;
		text-indent: 50px;
		color: #666666;
	}
	
	.wip-notice {
		background-color: #fff3cd;
		border-left: 4px solid #ffc107;
		padding: 20px;
		margin: 30px 0;
		border-radius: 3px;
		color: #856404;
	}
	
	.wip-label {
		display: inline-block;
		background-color: #ffc107;
		color: #333;
		padding: 3px 8px;
		border-radius: 2px;
		font-size: 10px;
		font-weight: bold;
		margin-left: 8px;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}
	
	.fusion-sidebar {
		background-color: #ffffff;
		padding: 32px;
		border-radius: 4px;
		border: none;
		box-shadow: 0 4px 12px rgba(0,0,0,0.08);
	}
	
	.fusion-sidebar h3 {
		font-size: 18px;
		color: #0b3558;
		margin: 24px 0 14px 0;
		font-weight: 700;
		text-transform: none;
		letter-spacing: 0;
        font-family: 'Open Sans', Arial, sans-serif;	
	}
	
	.fusion-sidebar h3:first-child {
		margin-top: 0;
	}
	
	.fusion-sidebar p {
		text-indent: 0;
		font-size: 15px;
		line-height: 1.7;
		margin-bottom: 16px;
		color: #666666;
	}
	
	.fusion-sidebar ul {
		list-style: none;
		padding: 0;
		margin: 0 0 20px 0;
	}
	
	.fusion-sidebar li {
		margin: 12px 0;
	}
	
	.fusion-sidebar a {
		color: #dc8700;
		text-decoration: none;
		font-weight: 600;
		font-size: 15px;
		display: inline-block;
		transition: all 0.3s ease;
	}
	
	.fusion-sidebar a:hover {
		text-decoration: none;
		color: #c17100;
		padding-left: 6px;
	}
	
	/* Footer Styles */
	footer.fusion-footer {
		background-color: #2c2c2c;
		color: #999999;
		padding: 60px 40px;
		margin-top: 60px;
		border-top: 3px solid #dc8700;
	}
	
	.footer-content {
		max-width: 1170px;
		margin: 0 auto;
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 60px;
		margin-bottom: 40px;
	}
	
	footer h3 {
		color: #ffffff;
		font-size: 14px;
		margin-bottom: 20px;
		text-transform: uppercase;
		letter-spacing: 1px;
		font-weight: 600;
	}
	
	footer p {
		text-indent: 0;
		text-align: left;
		font-size: 13px;
		line-height: 1.8;
		margin-bottom: 12px;
	}
	
	footer a {
		color: #999999;
		text-decoration: none;
	}
	
	footer a:hover {
		color: #dc8700;
	}
	
	.footer-bottom {
		text-align: center;
		padding-top: 30px;
		border-top: 1px solid #414141;
		max-width: 1170px;
		margin: 0 auto;
		font-size: 12px;
		color: #666666;
	}
	
	/* Responsive Design */
	@media (max-width: 1024px) {
		.fusion-header {
			padding: 0 20px;
		}
		
		.fusion-main-container {
			padding: 0 20px;
			grid-template-columns: 1fr;
		}
		
		.fusion-sidebar {
			order: 2;
		}
	}
	
	@media (max-width: 768px) {
		.fusion-header {
			flex-direction: column;
			gap: 20px;
		}
		
		.fusion-main-menu {
			flex-direction: column;
			gap: 15px;
		}
		
		.fusion-slider-container {
			height: 400px;
		}
		
		.slider-content {
			padding: 30px;
		}
		
		.slider-content h1 {
			font-size: 42px;
		}
		
		.slider-content h2 {
			font-size: 20px;
		}
	}
	</style>
</head>

<body class="home wp-singular page-template-default page page-id-7 wp-theme-Avada">
	
	<!-- Header -->
	<header class="fusion-header-wrapper">
		<div class="fusion-header">
			<div class="fusion-logo-wrapper">
				<a href="index.html">
					<img src="wp-content/uploads/2017/10/Logo_Reset_259x67.png" alt="Reset Logo" class="fusion-logo">
				</a>
			</div>
			
			<nav>
				<ul class="fusion-main-menu">
					<li class="fusion-menu-item">
						<a href="cybertech-2026.html" class="fusion-menu-link">Cybertech 2026</a>
					</li>
					<li class="fusion-menu-item">
						<a href="talleresct.html" class="fusion-menu-link">Talleres </a>
					</li>
					<li class="fusion-menu-item">
						<a href="#" class="fusion-menu-link">Servicios </a>
						<ul class="fusion-submenu">
							<li><a href="impresiones.html">Impresión 3D </a></li>
							<li><a href="taller.html">Taller / Workshop </a></li>
						</ul>
					</li>
					<li class="fusion-menu-item">
						<a href="#" class="fusion-menu-link">Proyectos <span class="wip-label">Páginas en construcción</span></a>
						<ul class="fusion-submenu">
							<li><a href="#">Todos <span class="wip-label">Páginas en construcción</span></a></li>
							<li><a href="#">En curso <span class="wip-label">Páginas en construcción</span></a></li>
							<li><a href="#">Finalizados <span class="wip-label">Páginas en construcción</span></a></li>
						</ul>
					</li>
					<li class="fusion-menu-item">
						<a href="#" class="fusion-menu-link">Conócenos <span class="wip-label">Páginas en construcción</span></a>
						<ul class="fusion-submenu">
							<li><a href="#">Equipo <span class="wip-label">Páginas en construcción</span></a></li>
						</ul>
					</li>
				</ul>
			</nav>
		</div>
	</header>
	
	<!-- Slider -->
	<a href="cybertech-2026.html" class="slider-link" title="Cybertech 2026" style="display:block; text-decoration:none; color:inherit;">
		<div class="fusion-slider-container" style="background-image: url('wp-content/uploads/2017/11/IMG_20160415_123537prog.jpg');">
			<div class="slider-content">
				<h1>Cybertech 2026</h1>
				<h2>La mayor competición de robótica de la UPM — 13-17 de Abril</h2>
				<a href="cybertech-2026.html" class="slider-btn">Ver más</a>
			</div>
		</div>
	</a>
	
	<!-- Main Content -->
	<div class="fusion-main-container">
		<main class="fusion-content-area">
			<h1>Quiénes somos</h1>
			
			<p>Reset es una asociación de estudiantes sin ánimo de lucro perteneciente a la ETSII-UPM, dedicada a la robótica, electrónica, automática e informática. Nuestra base es la libre transmisión de conocimientos entre todos los miembros y cualquiera que tenga ganas de aprender. Realizamos proyectos propios, competiciones, asistimos a eventos representando a la Universidad Politécnica de Madrid e impartimos talleres totalmente gratuitos. Ofrecemos un servicio de impresión 3D y préstamo de herramientas exclusivo a los alumnos y personal de la ETSII.</p>
			
			<p>Muchos de nosotros entramos en la carrera queriéndonos convertir en MacGyver, con ganas de cacharrear, de tocar, entender y construir, si este es tu caso, Reset es tu lugar, y para conseguir esto hemos obtenido el apoyo de diversos departamentos, unidades docentes y otras asociaciones.</p>
			
			<div class="wip-notice">
				<strong>⚙️ Página en desarrollo:</strong> Esta web está siendo actualizada. Los enlaces a las diferentes secciones serán habilitados próximamente. Gracias por su paciencia.
			</div>
		</main>
		
		<!-- Sidebar -->
		<aside class="fusion-sidebar">
			<h3>Redes Sociales</h3>
			<p>Síguenos en nuestras plataformas para estar al día de todas nuestras actividades y eventos.</p>
			<ul>
				<li><a href="https://www.facebook.com/ResetETSII/" target="_blank">Facebook</a></li>
				<li><a href="https://twitter.com/reset_etsii" target="_blank">Twitter</a></li>
				<li><a href="https://www.instagram.com/aereset/" target="_blank">Instagram</a></li>
				<li><a href="mailto:aereset@gmail.com">Email</a></li>
			</ul>
			
			<h3>Contacto</h3>
			<p><a href="mailto:aereset@gmail.com" style="color: #dc8700; font-weight: 700; font-size: 16px;">aereset@gmail.com</a></p>
			
			<h3>Ubicación</h3>
			<p>ETSII-UPM<br>Madrid, España</p>
		</aside>
	</div>
	
	<!-- Footer -->
	<footer class="fusion-footer">
		<div class="footer-content">
			<div>
				<h3>Navegación</h3>
				<ul style="list-style: none; padding: 0; margin: 0;">
					<li><a href="#">Inicio</a></li>
					<li><a href="#">Proyectos</a></li>
					<li><a href="#">Talleres</a></li>
					<li><a href="#">Servicios</a></li>
					<li><a href="#">Conócenos</a></li>
				</ul>
			</div>
			<div>
				<h3>Enlaces</h3>
				<ul style="list-style: none; padding: 0; margin: 0;">
					<li><a href="https://www.facebook.com/ResetETSII/" target="_blank">Facebook</a></li>
					<li><a href="https://twitter.com/reset_etsii" target="_blank">Twitter</a></li>
					<li><a href="https://www.instagram.com/aereset/" target="_blank">Instagram</a></li>
					<li><a href="mailto:aereset@gmail.com">Email</a></li>
				</ul>
			</div>
		</div>
		
		<div class="footer-bottom">
			<p>&copy; Copyright 2010-2026 Asociación de Estudiantes Reset | Todos los derechos reservados</p>
		</div>
	</footer>

</body>

</html>
