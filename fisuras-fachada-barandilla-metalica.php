<?php
	$pageTitle = 'Fisuras en la fachada junto a la barandilla | Eurodrónex';
	$pageDescription = '¿Se desprende el revestimiento donde el pasamanos entra en el muro? Mira cómo se distinguen los indicios de dilatación y corrosión y solicita una inspección.';
	$pageCanonical = '/fisuras-fachada-barandilla-metalica/';
	$pageKey = 'fisuras-fachada-barandilla-metalica';
	$pageStyleKey = 'como-inspeccionar-cubiertas-sin-riesgo-ni-andamios';
	$pageArticle = [
		'headline' => '¿Por qué se agrieta la fachada junto a la barandilla metálica?',
		'images' => ['/assets/img/barandilla-metalica-empotrada-fachada.jpg', '/assets/img/fisura-pasamanos-revoco-desprendido.jpg'],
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
			<?php include 'components/fisuras-fachada-barandilla-metalica-contenido.php'; ?>
		</main>
		<?php include_once 'components/footer.php'; ?>
		<?php include_once 'services/common-scripts.php'; ?>
	</body>
</html>
