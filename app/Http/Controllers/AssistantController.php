<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Assistant Bivouak (chatbot à règles, accord du professeur) :
 *  1. il aide à trouver du matériel : il pose des questions, comprend les réponses et conclut
 *     par un résumé et les filtres de la recherche (envoyés ensuite à /api/annonces) ;
 *  2. il répond aux questions fréquentes (réserver, annuler, code de connexion, livraison…).
 * Sans IA externe : des mots-clés, des expressions régulières et la session.
 * Propriétaire : Ilyass
 */
class AssistantController extends Controller
{
    /** Activité => mots qui la font reconnaître (sans accents, en minuscules) */
    private const ACTIVITES = [
        'Camping' => ['camping', 'camper', 'tente', 'bivouac', 'sac de couchage', 'rechaud'],
        'Randonnée' => ['randonnee', 'rando', 'trek', 'toubkal', 'montagne', 'sac a dos'],
        'Sports nautiques' => ['nautique', 'kayak', 'paddle', 'plongee', 'snorkeling', 'surf', 'palmes'],
        'Vélo et cyclisme' => ['velo', 'vtt', 'cyclisme'],
        'Pêche' => ['peche', 'canne'],
        'Escalade' => ['escalade', 'grimpe', 'harnais'],
        'Sports de plage' => ['plage', 'parasol'],
        'Jeux de plein air' => ['petanque', 'badminton', 'jeux'],
        "Sports d'hiver" => ['ski', 'snowboard', 'neige', 'oukaimeden'],
    ];

    /** Questions fréquentes : mots-clés (sans accents) => réponse. La première qui correspond est donnée. */
    private const FAQ = [
        [['annul'], "Allez dans « Mes réservations » et cliquez sur « Annuler ». C'est possible tant que la demande est en attente, ou jusqu'à la veille du premier jour si elle est confirmée."],
        [['code', '2fa', 'connexion', 'connecter', 'mot de passe'], "À la connexion, un code à 6 chiffres vous est envoyé par email ; il est valable 10 minutes. Pas reçu ? Regardez dans les spams ou cliquez sur « Renvoyer le code »."],
        [['livraison', 'livrer', 'livre'], "La livraison n'est proposée que si le partenaire l'accepte pour cet objet. Son tarif s'ajoute au montant de la location."],
        [['contacter', 'message', 'parler', 'discuter'], "Sur la fiche d'une annonce, cliquez sur « Contacter » : vous écrivez au partenaire par la messagerie Bivouak. Les numéros et les emails y sont bloqués ; vos coordonnées sont transmises au partenaire seulement après la confirmation."],
        [['proposer', 'mettre en location', 'devenir partenaire', 'mon materiel', 'deposer'], "Créez un compte partenaire, puis cliquez sur « Déposer une annonce » : titre, catégorie, photos, prix par jour, ville et dates de disponibilité."],
        [['notification', 'prevenir', 'alerte'], "Dans « Mes notifications », gardez les notifications actives pour être prévenu des nouvelles annonces. Vous pouvez les couper à tout moment."],
        [['prix', 'montant', 'combien', 'tarif', 'payer', 'paiement'], "Le montant d'une location = nombre de jours × prix par jour, plus la livraison si vous la choisissez. Il s'affiche avant que vous envoyiez la demande."],
        [['reserv', 'louer', 'location'], "Ouvrez la fiche d'une annonce, choisissez vos dates dans le calendrier, puis « Demander à réserver ». Le partenaire a 24 h pour accepter ; vous suivez la demande dans « Mes réservations »."],
        [['aide', 'bonjour', 'salut', 'quoi faire', 'comment ca marche'], "Je peux vous aider à trouver du matériel, ou répondre à vos questions : réserver, annuler, code de connexion, livraison, contacter un partenaire, proposer votre matériel."],
    ];

    private const MOIS = ['janvier' => 1, 'fevrier' => 2, 'mars' => 3, 'avril' => 4, 'mai' => 5, 'juin' => 6,
        'juillet' => 7, 'aout' => 8, 'septembre' => 9, 'octobre' => 10, 'novembre' => 11, 'decembre' => 12];

    /** GET /assistant — la page, avec la première question */
    public function index(Request $request): View
    {
        $request->session()->forget('assistant');

        return view('assistant', [
            'titre' => 'Assistant Bivouak',
            'question' => $this->prochaineQuestion([]),
        ]);
    }

    /** POST /api/assistant — le client écrit, l'assistant répond (JSON) */
    public function repondre(Request $request): JsonResponse
    {
        $donnees = $request->validate(['message' => ['required', 'string', 'max:300']]);
        $texte = $donnees['message'];
        $infos = $request->session()->get('assistant', []);

        // « Recommencer » : on efface ce que l'assistant a retenu
        if (preg_match('/recommencer/i', $texte)) {
            $request->session()->forget('assistant');
            $question = $this->prochaineQuestion([]);
            return response()->json(['ok' => true, 'termine' => false,
                'message' => 'On recommence. ' . $question['texte'], 'choix' => $question['choix']]);
        }

        // Ce que l'assistant sait déjà (session) + ce qu'il comprend dans ce message
        $nouvelles = $this->extraire($texte, $infos['attendu'] ?? null);

        // Une question fréquente, sans critère de recherche : on répond, puis on reprend là où on en était
        $reponseFaq = empty($nouvelles) ? $this->questionFrequente($texte) : null;
        if ($reponseFaq !== null) {
            $question = $this->prochaineQuestion($infos);
            return response()->json(['ok' => true, 'termine' => false,
                'message' => $reponseFaq . ' ' . $question['texte'], 'choix' => $question['choix']]);
        }

        $infos = array_merge($infos, $nouvelles);

        $question = $this->prochaineQuestion($infos);

        // Toutes les informations sont là : conclusion
        if ($question === null) {
            $request->session()->forget('assistant');
            return response()->json([
                'ok' => true,
                'termine' => true,
                'message' => $this->resume($infos),
                'filtres' => $this->filtres($infos),
            ]);
        }

        // Il manque une information : on la demande
        $infos['attendu'] = $question['cle'];
        $request->session()->put('assistant', $infos);

        $debut = empty($nouvelles) ? "Je n'ai pas bien compris. " : '';
        return response()->json(['ok' => true, 'termine' => false,
            'message' => $debut . $question['texte'], 'choix' => $question['choix']]);
    }

    /** La première information qui manque, avec la question et les réponses proposées. */
    private function prochaineQuestion(array $infos): ?array
    {
        if (empty($infos['activite'])) {
            return ['cle' => 'activite', 'texte' => 'Quelle activité prévoyez-vous ?', 'choix' => array_keys(self::ACTIVITES)];
        }
        if (empty($infos['ville'])) {
            return ['cle' => 'ville', 'texte' => 'Dans quelle ville ?', 'choix' => $this->villes()];
        }
        if (empty($infos['date_debut'])) {
            return ['cle' => 'dates', 'texte' => 'Pour quelles dates ? Par exemple : du 12 au 15 décembre.', 'choix' => []];
        }
        if (! array_key_exists('personnes', $infos)) {
            return ['cle' => 'personnes', 'texte' => 'Pour combien de personnes ?', 'choix' => ['1', '2', '4', 'Peu importe']];
        }
        if (! array_key_exists('prix_max', $infos)) {
            return ['cle' => 'budget', 'texte' => 'Quel budget maximum par jour ?', 'choix' => ['50 MAD', '100 MAD', '200 MAD', 'Peu importe']];
        }
        return null;
    }

    /** Comprendre le message : activité, ville, dates, nombre de personnes, budget. */
    private function extraire(string $texte, ?string $attendu): array
    {
        $t = Str::lower(Str::ascii($texte));      // « Décembre » -> « decembre »
        $infos = [];

        foreach (self::ACTIVITES as $libelle => $mots) {
            foreach ($mots as $mot) {
                if (preg_match('/\b' . preg_quote($mot, '/') . '/', $t)) {
                    $infos['activite'] = $libelle;
                    break 2;
                }
            }
        }

        foreach ($this->villes() as $ville) {
            if (str_contains($t, Str::lower(Str::ascii($ville)))) {
                $infos['ville'] = $ville;
                break;
            }
        }

        // Dates : « du 12 au 15 decembre », « du 20/12 au 23/12 », « du 28 decembre au 2 janvier »
        $mois = implode('|', array_keys(self::MOIS));
        $motif = '/(\d{1,2})(?:\s*\/\s*(\d{1,2})|\s+(' . $mois . '))?(?:\/\d{2,4})?\s*(?:au|a|-|jusqu.au)\s*'
               . '(\d{1,2})(?:\s*\/\s*(\d{1,2})|\s+(' . $mois . '))?/';
        if (preg_match($motif, $t, $m)) {
            $moisFin = ! empty($m[5]) ? (int) $m[5] : (! empty($m[6]) ? self::MOIS[$m[6]] : null);
            $moisDebut = ! empty($m[2]) ? (int) $m[2] : (! empty($m[3]) ? self::MOIS[$m[3]] : $moisFin);
            $moisFin = $moisFin ?? $moisDebut;
            $annee = now()->year;

            if ($moisDebut && checkdate($moisDebut, (int) $m[1], $annee) && checkdate($moisFin, (int) $m[4], $annee)) {
                $debut = Carbon::create($annee, $moisDebut, (int) $m[1]);
                $fin = Carbon::create($annee, $moisFin, (int) $m[4]);
                if ($debut->lt(today())) {          // date déjà passée : c'est l'an prochain
                    $debut->addYear();
                    $fin->addYear();
                }
                if ($fin->lt($debut)) {             // « du 28 décembre au 2 janvier »
                    $fin->addYear();
                }
                $infos['date_debut'] = $debut->toDateString();
                $infos['date_fin'] = $fin->toDateString();
            }
        }

        // Personnes : « 4 personnes », « avec 3 amis », « à deux »
        $nombres = ['deux' => 2, 'trois' => 3, 'quatre' => 4, 'cinq' => 5, 'six' => 6];
        if (preg_match('/(\d+)\s*(personnes|pers|adultes)/', $t, $m)) {
            $infos['personnes'] = (int) $m[1];
        } elseif (preg_match('/avec\s+(\d+)\s+(amis|amies|copains|personnes)/', $t, $m)) {
            $infos['personnes'] = (int) $m[1] + 1;
        } elseif (preg_match('/\b(a|en)\s+(deux|trois|quatre|cinq|six)\b/', $t, $m)) {
            $infos['personnes'] = $nombres[$m[2]];
        }

        // Budget : « 100 MAD », « 100 DH », « 150 dirhams »
        if (preg_match('/(\d+)\s*(dh|dirhams?|mad)\b/', $t, $m)) {
            $infos['prix_max'] = (int) $m[1];
        }

        // Réponse courte à la question posée : « 4 », « peu importe »
        if (preg_match('/^\s*(\d{1,4})\s*$/', $t, $m)) {
            if ($attendu === 'personnes') {
                $infos['personnes'] = (int) $m[1];
            } elseif ($attendu === 'budget') {
                $infos['prix_max'] = (int) $m[1];
            }
        }
        if (preg_match('/peu importe|pas de budget|n.importe/', $t) && in_array($attendu, ['personnes', 'budget'], true)) {
            $infos[$attendu === 'budget' ? 'prix_max' : 'personnes'] = null;
        }

        return $infos;
    }

    /** La réponse à une question fréquente, ou null si le message n'en est pas une. */
    private function questionFrequente(string $texte): ?string
    {
        $t = Str::lower(Str::ascii($texte));

        foreach (self::FAQ as [$mots, $reponse]) {
            foreach ($mots as $mot) {
                if (str_contains($t, $mot)) {
                    return $reponse;
                }
            }
        }

        return null;
    }

    /** Les villes où il y a des annonces visibles. */
    private function villes(): array
    {
        return DB::table('V_ANNONCE_VISIBLE')->distinct()->orderBy('ville')->pluck('ville')->all();
    }

    /** La conclusion : ce que le client veut, en une phrase. */
    private function resume(array $infos): string
    {
        $phrase = 'Si je résume : vous cherchez du matériel de « ' . $infos['activite'] . ' » à ' . $infos['ville']
            . ', du ' . Carbon::parse($infos['date_debut'])->format('d/m')
            . ' au ' . Carbon::parse($infos['date_fin'])->format('d/m');
        if (! empty($infos['personnes'])) {
            $phrase .= ', pour ' . $infos['personnes'] . ' personne' . ($infos['personnes'] > 1 ? 's' : '');
        }
        if (! empty($infos['prix_max'])) {
            $phrase .= ', avec ' . $infos['prix_max'] . ' MAD par jour au maximum';
        }
        $phrase .= '.';

        if ($infos['activite'] === 'Camping' && ! empty($infos['personnes'])) {
            $phrase .= ' Conseil : prenez une tente d\'au moins ' . $infos['personnes'] . ' places.';
        }
        return $phrase . ' Voici les annonces disponibles :';
    }

    /** Les filtres pour /api/annonces (paramètres de la recherche de Lina). */
    private function filtres(array $infos): array
    {
        return array_filter([
            'categorie' => Categorie::where('libelle', $infos['activite'])->value('id_categorie'),
            'ville' => $infos['ville'],
            'date_debut' => $infos['date_debut'],
            'date_fin' => $infos['date_fin'],
            'prix_max' => $infos['prix_max'] ?? null,
        ], fn ($valeur) => $valeur !== null);
    }
}
