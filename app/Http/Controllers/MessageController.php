<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{

    protected $ConversationObj;
    protected $MessageObj;

    ///<summary>
    // Initialise les dépendances du contrôleur.
    ///</summary>
    public function __construct()
    {
        $this->ConversationObj = new Conversation();
        $this->MessageObj = new Message();
    }

    ///<summary>
    // Cette route va être responsable de stocker un message dans la conversation.
    // Elle va sauvegarder le message en base de données et rediriger l`utilisateur sur la 
    // bonne route avec le bon message selon l`état de l`opération effectuer.
    ///</summary>
    public function store(Request $request, $conversationId)
    {
        $userId = $request->user()->id;
        $conversation = $this->ConversationObj->GetConversationById($conversationId, $userId);
        $validatedData = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
        ]);

        $receiverId = (int) $conversation->sender_id === (int) $userId
            ? $conversation->receiver_id
            : $conversation->sender_id;

         $this->MessageObj->SendMessage(
            $receiverId,
            $userId,
            $validatedData['content'],
            $conversation->id
        );

        return redirect()->route('conversation.getConversation', $conversation->id);
    }
}
