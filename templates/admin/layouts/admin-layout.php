<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Admin Panel'); ?> </title>

    <link rel="shortcut icon" type="image/png" href="<?php echo BASE_URL_ADMIN; ?>/images/logos/favicon.png" />
    <link rel="stylesheet" href="<?php echo BASE_URL_ADMIN; ?>/css/styles.min.css" />
</head>

<body>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <?php include __DIR__ . '/../partials/sidebar.php'; ?>

        <div class="body-wrapper">
            <?php include __DIR__ . '/../partials/navbar.php'; ?>

            <div class="container-fluid">
                <?php include __DIR__ . '/../../' . $contentView; ?>

                <div class="py-6 px-6 text-center">
                    <p class="mb-0 fs-4">Design and Developed by <a href="https://adminmart.com/" target="_blank"
                            class="pe-1 text-primary text-decoration-underline">AdminMart.com</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo BASE_URL_ADMIN; ?>/libs/jquery/dist/jquery.min.js"></script>
    <script src="<?php echo BASE_URL_ADMIN; ?>/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL_ADMIN; ?>/js/sidebarmenu.js"></script>
    <script src="<?php echo BASE_URL_ADMIN; ?>/js/app.min.js"></script>
    <script src="<?php echo BASE_URL_ADMIN; ?>/libs/simplebar/dist/simplebar.js"></script>
</body>

</html>