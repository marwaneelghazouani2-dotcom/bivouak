<?php
/**
 * Lance les tâches de l'agent spécialisé.
 * Docker : exécuté toutes les heures par le service « agent ».
 * Sans Docker : php bin/agent.php (ou tâche planifiée / cron).
 */
require dirname(__DIR__) . '/app/bootstrap.php';

$taches = [
    new App\Agent\MiseAJourStatuts(),
    new App\Agent\TransmissionInfosClient(),
    new App\Agent\FormulairesEvaluation(),
    new App\Agent\PublicationCommentaires(),
    new App\Agent\NotificationClients(),
    new App\Agent\ExpirationPremium(),
    new App\Agent\RappelsLocation(),
    new App\Agent\FacturesPdf(),
];

echo '[agent] ' . date('Y-m-d H:i:s') . PHP_EOL;
foreach ($taches as $tache) {
    $tache->executer();
}
