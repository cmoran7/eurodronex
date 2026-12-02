<?php
    $pageTitle = 'Gracias por contactar | EuroDroneX';
    $pageDescription = 'Confirmación de su solicitud de información a EuroDroneX.';
    $pageCanonical = '/gracias/';
    $pageKey = 'gracias';
    $pageStyleKey = 'para-quien';
    $pageNoindex = true;
    include_once 'services/bootstrap.php';
    header('X-Robots-Tag: noindex, nofollow');
    $contactSuccess = $_SESSION['contact_success'] ?? null;
    unset($_SESSION['contact_success']);
    $contactConfirmed = is_string($contactSuccess) && preg_match('/^[a-f0-9]{32}$/', $contactSuccess);
    session_write_close();
?>
<!doctype html>
<html lang="es">
    <head>
        <?php include_once 'services/common-head.php'; ?>
    </head>
    <body class="elementor-kit-6">
        <?php include_once 'components/header.php'; ?>
        <main id="contenido" class="audiences-page">
            <?php include 'components/gracias-contenido.php'; ?>
        </main>
        <?php if ($contactConfirmed): ?>
        <script>
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({
                event: 'contact_form_success',
                form_id: 'contacto',
                submission_id: <?= json_encode($contactSuccess) ?>
            });
        </script>
        <?php endif; ?>
        <?php include_once 'components/footer.php'; ?>
        <?php include_once 'services/common-scripts.php'; ?>
    </body>
</html>
