<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    public $timestamps = false;

    protected $casts = [
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    protected $fillable = [
        'receiver_id',
        'sender_id',
        'content',
        'conversation_id'
    ];


    // Permet de récupérer toutes les messages d`une conversation déjà existante.
    public function GetAllMessagesFromConversation($conversationId)
    {
        return $this->where('conversation_id', $conversationId)
            ->orderBy('sent_at')
            ->orderBy('id')
            ->get();
    }

    // Permet de changer le statut du champ read_at avec la date de l`ouverture du message.
    public function MarkConversationMessagesAsRead($conversationId, $receiverId)
    {
        return $this->where('conversation_id', $conversationId)
            ->where('receiver_id', $receiverId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }


    // Permet de creer un message
    public function SendMessage($receiverId, $senderId, $content, $conversationId){
        return $this->create([
            'receiver_id' => $receiverId,
            'sender_id' => $senderId,
            'content' => $content,
            'conversation_id' => $conversationId,
        ]);
    }

}
