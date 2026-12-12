<?php
	$pageTitle = 'Falta de goterón en voladizos y dinteles | Eurodrónex';
	$pageDescription = '¿Hay manchas bajo el balcón o pintura levantada sobre una ventana? Descubre cómo se revisan el goterón y las posibles entradas de agua con dron.';
	$pageCanonical = '/falta-goteron-voladizos-dinteles/';
	$pageKey = 'falta-goteron-voladizos-dinteles';
	$pageStyleKey = 'como-inspeccionar-cubiertas-sin-riesgo-ni-andamios';
	$pageArticle = [
		'headline' => 'Humedades y fisuras en voladizos y dinteles. ¿Falta el goterón?',
		'images' => ['/assets/img/fisura-arista-voladizo.jpg', '/assets/img/aureolas-humedad-voladizo.jpg', '/assets/img/dintel-ventana-revestimiento.jpg'],
	];
	$pageOgImage = $pageArticle['images'][0];
	include_once 'services/bootstrap.php';
?>
<!doctype html>
<html lang="es">
	<head>
		<?php include_once 'services/common-head.php'; ?>
	</head>
	<body class="elementor-kit-6">
		<?php include_once 'components/header.php'; ?>
		<main id="contenido" class="elementor elementor-2428">
			<?php include 'components/falta-goteron-voladizos-dinteles-contenido.php'; ?>
		</main>
		<?php include_once 'components/footer.php'; ?>
		<?php include_once 'services/common-scripts.php'; ?>
	</body>
</html>
