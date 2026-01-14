<?php

namespace App\Http\Controllers\Admin;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with('sender')->latest()->paginate(15);
        return view('admin.messages.index', compact('messages'));
    }

    public function create()
    {
        return view('admin.messages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string',
            'sender_type' => 'required|in:dosen,akademik',
            'attachment' => 'nullable|file|max:10240',
            'send_notification' => 'nullable|boolean',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment_url'] = $request->file('attachment')->store('messages', 'public');
        }

        $validated['sender_id'] = auth()->id();
        $message = Message::create($validated);

        // Broadcast to all mahasiswa
        $this->broadcastMessage($message);

        return back()->with('success', 'Pesan berhasil dikirim ke semua mahasiswa');
    }

    private function broadcastMessage($message)
    {
        // Send notifications to all students
        // Will be implemented with FCM
    }

    public function edit($id)
    {
        $message = Message::findOrFail($id);
        $this->authorize('update', $message);
        return view('admin.messages.edit', compact('message'));
    }

    public function update(Request $request, $id)
    {
        $message = Message::findOrFail($id);
        $this->authorize('update', $message);

        $validated = $request->validate([
            'message' => 'required|string',
            'sender_type' => 'required|in:dosen,akademik',
        ]);

        $message->update($validated);

        return back()->with('success', 'Pesan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $this->authorize('delete', $message);
        
        // Delete associated notifications from notifications table
        \App\Models\Notification::where('type', 'message')
            ->where('from', $message->user_id ?? 'Admin')
            ->where('title', $message->subject ?? 'Pesan')
            ->delete();
        
        $message->delete();

        return back()->with('success', 'Pesan berhasil dihapus');
    }
}
