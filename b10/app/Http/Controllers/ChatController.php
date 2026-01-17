<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\NewConversation;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Display the chat page for customers.
     */
    public function customerChat()
    {
        $user = Auth::user();
        
        // Get or create conversation for the customer
        $conversation = Conversation::firstOrCreate(
            ['customer_id' => $user->id, 'status' => 'open'],
            ['customer_id' => $user->id]
        );

        // If it's a new conversation, broadcast to admins
        if ($conversation->wasRecentlyCreated) {
            broadcast(new NewConversation($conversation))->toOthers();
        }

        $messages = $conversation->messages()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('chat.customer', compact('conversation', 'messages', 'user'));
    }

    /**
     * Test chat page (simple mode without WebSocket)
     */
    public function testChat()
    {
        $user = Auth::user();
        
        // Get or create conversation for the user
        if ($user->role === 'customer') {
            $conversation = Conversation::firstOrCreate(
                ['customer_id' => $user->id, 'status' => 'open'],
                ['customer_id' => $user->id]
            );
        } else {
            // For admin, get latest open conversation or create one
            $conversation = Conversation::where('status', 'open')
                ->latest()
                ->first();
            
            if (!$conversation) {
                // Create a test conversation
                $customer = \App\Models\User::where('role', 'customer')->first();
                $conversation = Conversation::create([
                    'customer_id' => $customer->id,
                    'admin_id' => $user->id,
                    'status' => 'open'
                ]);
            }
        }

        $messages = $conversation->messages()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('chat.test', compact('conversation', 'messages', 'user'));
    }

    /**
     * Display the admin chat dashboard.
     */
    public function adminDashboard()
    {
        $user = Auth::user();
        
        $conversations = Conversation::with(['customer', 'latestMessage'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('chat.admin-dashboard', compact('conversations', 'user'));
    }

    /**
     * Display a specific conversation for admin.
     */
    public function adminChat($conversationId)
    {
        $user = Auth::user();
        
        $conversation = Conversation::with('customer')->findOrFail($conversationId);
        
        // Assign admin to conversation if not assigned
        if (!$conversation->admin_id) {
            $conversation->update(['admin_id' => $user->id]);
        }

        $messages = $conversation->messages()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        $conversation->messages()
            ->where('user_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat.admin', compact('conversation', 'messages', 'user'));
    }

    /**
     * Send a message.
     */
    public function sendMessage(Request $request, $conversationId)
    {
        try {
            $request->validate([
                'content' => 'required|string|max:1000',
            ]);

            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $conversation = Conversation::find($conversationId);
            if (!$conversation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Conversation not found'
                ], 404);
            }

            // Create the message
            $message = Message::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user->id,
                'content' => $request->content,
            ]);

            // Update conversation timestamp
            $conversation->touch();

            // Broadcast the message
            broadcast(new MessageSent($message, $user))->toOthers();

            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'conversation_id' => $message->conversation_id,
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_role' => $user->role,
                    'content' => $message->content,
                    'created_at' => $message->created_at->toDateTimeString(),
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Chat send message error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get messages for a conversation (for polling fallback).
     */
    public function getMessages($conversationId)
    {
        $user = Auth::user();
        $conversation = Conversation::findOrFail($conversationId);

        $messages = $conversation->messages()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'conversation_id' => $message->conversation_id,
                    'user_id' => $message->user_id,
                    'user_name' => $message->user->name,
                    'user_role' => $message->user->role,
                    'content' => $message->content,
                    'created_at' => $message->created_at->toDateTimeString(),
                ];
            });

        return response()->json(['messages' => $messages]);
    }

    /**
     * Close a conversation.
     */
    public function closeConversation($conversationId)
    {
        $conversation = Conversation::findOrFail($conversationId);
        $conversation->update(['status' => 'closed']);

        return response()->json(['success' => true]);
    }

    /**
     * Display messages saved in database
     */
    public function viewMessagesDb()
    {
        $messages = Message::with(['user', 'conversation'])
            ->latest()
            ->get();

        $conversations = Conversation::withCount('messages')
            ->with(['customer', 'admin'])
            ->latest()
            ->get();

        $users = User::all();

        $messageCount = Message::count();
        $conversationCount = Conversation::count();
        $userCount = User::count();
        $openCount = Conversation::where('status', 'open')->count();

        return view('chat.messages-db', compact(
            'messages',
            'conversations',
            'users',
            'messageCount',
            'conversationCount',
            'userCount',
            'openCount'
        ));
    }

    public function listConversations()
    {
        $conversations = Conversation::with(['customer', 'latestMessage'])
            ->where('status', 'open')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($conversation) {
                return [
                    'id' => $conversation->id,
                    'customer_name' => $conversation->customer->name,
                    'latest_message' => $conversation->latestMessage?->content,
                    'updated_at' => $conversation->updated_at->toDateTimeString(),
                ];
            });

        return response()->json(['conversations' => $conversations]);
    }
}
