<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Messagerie commune au client et au partenaire (CU5, BF-11, BF-40, RG15).
 * Classe abstraite (cours PHP Objet) : elle contient tout le traitement, et chaque espace
 * (Client, Partenaire) en hérite en précisant seulement les trois méthodes abstraites.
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

    /** GET /…/messages — page avec la liste des conversations */
    public function index(): View
    {
        $conversations = $this->conversationsAutorisees()
            ->with(['annonce', 'client'])          // charge l'annonce et le client en une seule requête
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

        // Validation : en cas d'erreur, Laravel répond automatiquement 422 avec les messages par champ
        $donnees = $request->validate([
            'contenu' => [
                'required', 'string', 'max:1000',
                function (string $attribut, mixed $valeur, \Closure $echec) {
                    if (Message::contientCoordonnees($valeur)) {
                        $echec('Pour votre sécurité, ne partagez ni email ni numéro de téléphone (RG15).');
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
