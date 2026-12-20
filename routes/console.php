<?php

/*
| Planificateur de l'agent spécialisé (section 5.4 du cahier des charges).
| Lancé en continu par le service Docker « scheduler » (php artisan schedule:work).
| Propriétaire : Marouane
*/

use Illuminate\Support\Facades\Schedule;

Schedule::command('agent:statuts')->everyFifteenMinutes();   // Ilyass — délai de réponse de 24 h
Schedule::command('agent:rappels')->dailyAt('09:00');   // Ilyass
Schedule::command('agent:infos-client')->everyFiveMinutes();   // Marouane
Schedule::command('agent:notifications')->everyFifteenMinutes();   // Marouane
Schedule::command('agent:evaluations')->dailyAt('10:00');   // Lamiae
Schedule::command('agent:publication-avis')->hourly();   // Lamiae
Schedule::command('agent:factures')->everyFifteenMinutes()->withoutOverlapping();   // Lamiae
Schedule::command('agent:premium')->hourly();   // Taha
