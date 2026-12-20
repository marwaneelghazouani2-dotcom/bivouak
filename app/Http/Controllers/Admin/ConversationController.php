<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function afficher(string $id): View
    {
        $conversation = Conversation::query()
            ->with(['client', 'annonce.partenaire'])
            ->findOrFail((int) $id);

        return view('admin.conversation', [
            'titre' => 'Conversation #'.$conversation->id_conversation,
            'conversation' => $conversation,
            'messages' => $conversation->messages()->paginate(50),
        ]);
    }
}
