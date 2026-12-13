<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

/**
 * Messagerie commune au client et au partenaire (CU5, BF-11, BF-40, RG15).
 * Classe abstraite (cours PHP Objet) : elle contient tout le traitement, et chaque espace
 * (Client, Partenaire) en hérite en précisant seulement les méthodes abstraites.
 * Propriétaire : Marouane
 */
abstract class MessagerieBaseController extends Controller
{
    /** 'CLIENT' ou 'PARTENAIRE' : qui écrit. */
    abstract protected function expediteur(): string;

    /** Les conversations auxquelles l'utilisateur connecté a le droit d'accéder. */
    abstract protected function conversationsAutorisees(): Builder;

    /** Nom de la vue Blade de la page. */
    abstract protected function vue(): string;

    /** Le compte connecté (Client ou Partenaire). */
    abstract protected function compte(): Model;

    /** GET /…/messages — page avec la liste des conversations */
    public function index(): View
    {
        $moi = $this->expediteur();

        $conversations = $this->conversationsAutorisees()
            ->with(['annonce.partenaire', 'client'])   // charge l'annonce, son partenaire et le client en une fois
            ->withCount(['messages as non_lus' => function (Builder $requete) use ($moi) {
                // nombre de messages de l'autre personne pas encore lus (badge dans la liste)
                $requete->where('lu', false)->where('expediteur_type', '<>', $moi);
            }])
            ->orderByDesc('date_creation')
            ->get();

        return view($this->vue(), ['titre' => 'Messages', 'conversations' => $conversations]);
    }

    /** GET /api/…/conversations/{id}/messages — messages d'une conversation (JSON) */
    public function messages(string $id): JsonResponse
    {
        // findOrFail : 404 si la conversation n'existe pas OU n'appartient pas à l'utilisateur
        $conversation = $this->conversationsAutorisees()->findOrFail($id);

        // Les messages de l'autre personne sont maintenant lus
        Message::where('id_conversation', $conversation->id_conversation)
            ->where('expediteur_type', '<>', $this->expediteur())
            ->where('lu', false)
            ->update(['lu' => true]);

        return response()->json([
            'ok' => true,
            'moi' => $this->expediteur(),
            'messages' => $conversation->messages()->get(['num_message', 'contenu', 'date_envoi', 'expediteur_type']),
        ]);
    }

    /** POST /api/…/conversations/{id}/messages — envoyer un message (JSON) */
    public function envoyer(Request $request, string $id): JsonResponse
    {
        $conversation = $this->conversationsAutorisees()->findOrFail($id);
        $compte = $this->compte();

        // Compte bloqué par l'administrateur : plus le droit d'écrire, même s'il est encore connecté
        if ($compte->statut_compte === 'bloque') {
            return response()->json(['ok' => false, 'erreur' => 'Votre compte est bloqué.'], 403);
        }

        // Annonce archivée ou supprimée : la conversation est fermée
        if ($conversation->annonce->statut !== Annonce::STATUT_ACTIVE) {
            return response()->json(['ok' => false, 'erreur' => "Cette annonce n'est plus disponible."], 403);
        }

        // Après 3 tentatives de partage de coordonnées en 24 h, l'envoi est suspendu
        $cleTentatives = 'rg15:' . $this->expediteur() . ':' . $compte->getKey();
        if (RateLimiter::tooManyAttempts($cleTentatives, 3)) {
            return response()->json(['ok' => false,
                'erreur' => 'Envoi suspendu 24 h : plusieurs tentatives de partage de coordonnées.'], 403);
        }

        // Les 4 derniers messages de la même personne, pour repérer un numéro découpé
        $precedents = Message::where('id_conversation', $conversation->id_conversation)
            ->where('expediteur_type', $this->expediteur())
            ->orderByDesc('num_message')
            ->limit(4)
            ->pluck('contenu')
            ->reverse()
            ->all();

        // Validation : en cas d'erreur, Laravel répond automatiquement 422 avec les messages par champ
        $donnees = $request->validate([
            'contenu' => [
                'required', 'string', 'max:1000',
                function (string $attribut, mixed $valeur, \Closure $echec) use ($precedents, $cleTentatives) {
                    if (Message::contientCoordonnees($valeur) || Message::numeroDecoupe($precedents, $valeur)) {
                        RateLimiter::hit($cleTentatives, 86400);   // une tentative de plus, comptée pendant 24 h
                        $echec('Pour votre sécurité, ne partagez ni coordonnées, ni lien, ni autre application (RG15).');
                    }
                },
            ],
        ]);

        // Transaction : deux envois en même temps ne peuvent pas prendre le même numéro
        $numero = DB::transaction(function () use ($conversation, $donnees) {
            $numero = (int) Message::where('id_conversation', $conversation->id_conversation)
                ->lockForUpdate()
                ->max('num_message') + 1;

            Message::create([
                'id_conversation' => $conversation->id_conversation,
                'num_message' => $numero,
                'contenu' => trim($donnees['contenu']),
                'expediteur_type' => $this->expediteur(),
            ]);

            return $numero;
        });

        return response()->json(['ok' => true, 'num_message' => $numero], 201);
    }
}