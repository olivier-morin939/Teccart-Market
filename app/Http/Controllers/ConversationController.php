<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Message;
use App\Models\Listing;
class ConversationController extends Controller
{

    protected $UserObj;
    protected $ConversationObj;

    protected $MessageObj;

    protected $ArticleObj;

    ///<summary>
    // Initialise les dépendances du contrôleur.
    ///</summary>
    public function __construct()
    {
        $this->UserObj = new User();
        $this->ConversationObj = new Conversation();
        $this->MessageObj = new Message();
        $this->ArticleObj = new Article();
    }

    ///<summary>
    // Affiche les conversations envoyées et reçues.
    ///</summary>
    public function index(Request $request)
    {
        $user = $request->user();
        return view('Conversations', [
            'title' => 'Mes conversations',
            'user' => $user,
            'conversations' => $this->ConversationObj->GetAllConversationsByUserId($user->id),
        ]);
    }

    ///<summary>
    // Cette methode va créer une conversation avec un autre utilisateur ainsi qu`un article concerner.
    // Elle va créer cela en base de donner et rediriger l`utilsateur sur la bonne route avec un message
    // de succes correspondant ou un message d`erreur correspondant.
    ///</summary>
    public function createConversation(Request $request){
        $userId = $request->user()->id;
        $validatedData = $request->validate([
            'listing_id' => ['required', 'integer', 'exists:listings,id'],
        ]);
        $listing = Listing::findOrFail($validatedData['listing_id']);

        if ((int) $listing->seller_id === (int) $userId) {
            return redirect()->back()->with('error', 'Vous êtes propriétaire de cette annonce.');
        }

        $newConversation = $this->ConversationObj->CreateConversation(
            $userId,
            $listing->seller_id,
            $listing->id
        );

        return redirect()->route('conversation.getConversation', $newConversation->id);
    }

    ///<summary>
    // Cette methode va afficher la conversation sur laquel on vient de cliquer sur la route /conversations
    // Elle va trouver les utilisateurs ainsi que l'article concerner par cette conversation et les donner 
    // à la vue.
    ///</summary>
    public function showConversation($id)
    {
        
        $userId = auth()->id();
        $currentConversation = $this->ConversationObj->GetConversationById($id, $userId);
        $this->MessageObj->MarkConversationMessagesAsRead($currentConversation->id, $userId);
        $otherUserId = (int) $currentConversation->sender_id === (int) $userId
            ? $currentConversation->receiver_id
            : $currentConversation->sender_id;

        $conversationContent = $this->MessageObj->GetAllMessagesFromConversation($currentConversation->id);
        $senderUser = $this->UserObj->GetUserById($userId);
        $receiverUser = $this->UserObj->GetUserById($otherUserId);
        $articleId = $currentConversation->listing->article_id;
        $currentArticle = $this->ArticleObj->GetArticleById($articleId);

        return view('ShowConversation', [
            'title' => 'Conversation - ' . $id,
            'conversation' => $currentConversation,
            'senderUser' => $senderUser,
            'receiverUser' => $receiverUser,
            'concernedArticle' => $currentArticle,
            'conversationContent' => $conversationContent,
        ]);
    }


    ///<summary>
    // Cette methode va supprimer la conversation sur laquel on vient de cliquer sur la route /conversations
    // Elle va trouver la conversation correspondante en base de données et la delete directement.
    // Elle va rediriger l`utilisateur sur la bonne route avec le message adapter selon l`état de l`opération
    ///</summary>
    public function deleteConversation($id)
    {
        $this->ConversationObj->DeleteConversationById($id, auth()->id());

        return redirect('/conversations')->with('success', 'La conversation a été supprimée.');
    }
}
