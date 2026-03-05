<h1 class="h3 mb-3">Création d'un trajet</h1>
<p class="text-muted">Les informations utilisateur sont pré-renseignées et non modifiables.</p>
<?php
$action = \App\Core\Config::url('/trips');
$submitLabel = 'Créer';
require __DIR__ . '/_form.php';