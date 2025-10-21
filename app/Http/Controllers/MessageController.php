<?php

namespace App\Http\Controllers;

use App\Events\MessageCreated;
use App\Models\Message;
use App\Models\Travel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Travel $travel)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        $messages = $travel->messages()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return response()->json($messages);
    }

    public function store(Request $request, Travel $travel)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        $request->validate([
            'body' => 'required|string|max:1000',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:jpeg,png,jpg,gif,pdf,doc,docx|max:10240',
        ]);

        $data = $request->all();
        $data['travel_id'] = $travel->id;
        $data['user_id'] = Auth::id();

        // Handle file attachments
        if ($request->hasFile('attachments')) {
            $attachments = [];
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments', 'public');
                $attachments[] = [
                    'path' => $path,
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
            $data['attachments'] = $attachments;
        }

        $message = Message::create($data);

        // Broadcast the message
        broadcast(new MessageCreated($message))->toOthers();

        return response()->json($message->load('user'));
    }
}
