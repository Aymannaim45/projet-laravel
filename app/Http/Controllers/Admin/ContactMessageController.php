<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->get();
        return view('admin.messages.index', compact('messages'));
    }

    public function show(string $id)
    {
        $message = ContactMessage::findOrFail($id);
        
        // Auto-mark as read if unread
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }
        
        return view('admin.messages.show', compact('message'));
    }

    public function markRead(string $id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['is_read' => true]);
        
        return redirect()->route('admin.messages.show', $id)
            ->with('success', 'Message marqué comme lu avec succès!');
    }

    public function markAllRead()
    {
        // Update all unread messages to mark them as read
        $updatedCount = ContactMessage::where('is_read', false)->update(['is_read' => true]);
        
        // Redirect back with success message
        return redirect()->route('admin.messages.index')
            ->with('success', $updatedCount > 0 
                ? "{$updatedCount} message(s) marqué(s) comme lu(s) avec succès!" 
                : "Tous les messages sont déjà lus.");
    }

    public function destroy(string $id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted successfully!');
    }
}
