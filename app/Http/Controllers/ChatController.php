<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Http\Requests\SendChatMessageRequest;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $conversations = $this->conversationsFor($request->user());

        return view('chat.index', compact('conversations'));
    }

    /**
     * Every conversation this user is a participant in, most recently active first.
     */
    private function conversationsFor(User $user)
    {
        return ChatConversation::where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->with(['userOne', 'userTwo', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->latest('last_message_at')
            ->get();
    }

    /**
     * Start (or resume) a conversation between the current user and any
     * other user they're allowed to message — see User::canMessage().
     */
    public function start(Request $request, User $user)
    {
        abort_unless($request->user()->canMessage($user), 403, 'You can\'t message this person.');

        $conversation = ChatConversation::between($request->user(), $user);

        return redirect()->route('chat.show', $conversation);
    }

    /**
     * Simple directory for starting a new conversation — lets a user search
     * for anyone they're allowed to message (doctors, admins, pharmacists
     * at other pharmacies, patients who've ordered from them, etc).
     */
    public function create(Request $request)
    {
        $me = $request->user();

        $query = User::where('id', '!=', $me->id);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Without a search term this still pulls a bounded page of
        // candidates (ordered by name) so the directory isn't empty by
        // default; canMessage() is what actually enforces who's allowed
        // to be messaged, so we filter after fetching either way.
        $results = $query->orderBy('name')
            ->limit(50)
            ->get()
            ->filter(fn ($user) => $me->canMessage($user))
            ->values();

        return view('chat.create', compact('results'));
    }

    public function show(Request $request, ChatConversation $conversation)
    {
        $this->authorizeParticipant($request, $conversation);

        $conversation->load(['messages.sender', 'userOne', 'userTwo']);

        // mark incoming messages as read
        $conversation->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->update(['is_read' => true]);

        $conversations = $this->conversationsFor($request->user());

        return view('chat.show', compact('conversation', 'conversations'));
    }

    public function sendMessage(SendChatMessageRequest $request, ChatConversation $conversation)
    {
        $this->authorizeParticipant($request, $conversation);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('chat-attachments', 'private');
        }

        $message = ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $request->user()->id,
            'message' => $request->message,
            'attachment' => $attachmentPath,
        ]);

        $conversation->update(['last_message_at' => now()]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message->load('sender'));
    }

    /**
     * Stream a chat attachment to a verified participant only — attachments
     * live on the private disk, so they can't be served via /storage.
     */
    public function attachment(Request $request, ChatMessage $message)
    {
        $this->authorizeParticipant($request, $message->conversation);

        abort_unless($message->attachment, 404);

        return Storage::disk('private')->download($message->attachment);
    }

    /**
     * Ensure only the two participants tied to this conversation can access it.
     */
    private function authorizeParticipant(Request $request, ChatConversation $conversation): void
    {
        abort_unless($conversation->hasParticipant($request->user()), 403, 'You are not part of this conversation.');
    }
}