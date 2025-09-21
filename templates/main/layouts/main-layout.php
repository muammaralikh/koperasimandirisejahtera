<?php
// File: templates/main/layouts/main-layout.php
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title><?php echo htmlspecialchars($pageTitle ?? 'KMS Dukuhwaluh'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription ?? ''); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords ?? ''); ?>">

    <link href="<?php echo BASE_URL; ?>/assets/img/favicon.png" rel="icon">
    <link href="<?php echo BASE_URL; ?>/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

    <?php
    // Memanggil partials navbar
    include __DIR__ . '/../partials/navbar.php';
    ?>

    <main class="main">
        <?php
        // Memanggil file konten spesifik yang path-nya dari variabel $contentView
        // Path relatif dari folder 'templates'
        include __DIR__ . '/../../' . $contentView;
        ?>
    </main>

    <?php
    // Memanggil partials footer
    include __DIR__ . '/../partials/footer.php';
    ?>

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>
    <div id="preloader"></div>

    <script src="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>

</body>

</html>