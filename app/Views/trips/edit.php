<h1 class="h3 mb-3">Modification du trajet</h1>
<?php
$action = \App\Core\Config::url('/trips/' . (int)$trip['id']);
$submitLabel = 'Enregistrer';
require __DIR__ . '/_form.php';