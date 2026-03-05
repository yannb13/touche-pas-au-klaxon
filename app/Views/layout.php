<?php
/** @var string $view */
/** @var array|null $flash */
/** @var array|null $authUser */
$viewFile = \App\Core\App::root() . '/app/Views/' . $view . '.php';
?>
<!doctype html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Touche pas au klaxon</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="/assets/css/app.css" rel="stylesheet">
    </head>
    <body data-base-path="<?= htmlspecialchars(\App\Core\Config::basePath()) ?>">
        <?php require \App\Core\App::root() . '/app/Views/partials/header.php'; ?>

        <main class="container py-4">
            <?php if ($flash): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <?php endif; ?>

            <?php require $viewFile; ?>
        </main>

        <?php require \App\Core\App::root() . '/app/Views/partials/footer.php'; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="/assets/js/app.js"></script>
    </body>
</html>