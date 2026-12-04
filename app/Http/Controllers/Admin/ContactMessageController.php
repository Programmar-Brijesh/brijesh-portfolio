<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    /**
     * Display a listing of contact messages in the admin inbox.
     */
    public function index(Request $request, ContactService $contactService): View|JsonResponse
    {
        $status = $request->query('status');
        $search = $request->query('q');

        $messages = $contactService->getPaginatedMessages($status, $search, 15);
        $unreadCount = $contactService->getUnreadCount();
        $totalCount = $contactService->getTotalCount();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.messages._table', compact(
                    'messages',
                    'unreadCount',
                    'totalCount',
                    'status',
                    'search'
                ))->render(),
                'unread_count' => $unreadCount,
                'total_count' => $totalCount,
                'total' => $messages->total(),
            ]);
        }

        return view('admin.messages.index', compact(
            'messages',
            'unreadCount',
            'totalCount',
            'status',
            'search'
        ));
    }

    /**
     * Display the specified contact message details.
     */
    public function show(int $id, ContactService $contactService): View
    {
        $message = $contactService->getMessageById($id);

        // Automatically mark unread message as read upon opening
        if ($message->isUnread()) {
            $contactService->markAsRead($message);
        }

        return view('admin.messages.show', compact('message'));
    }

    /**
     * Toggle read/unread status of a message.
     */
    public function toggleRead(int $id, ContactService $contactService): RedirectResponse|JsonResponse
    {
        $message = $contactService->getMessageById($id);
        $wasUnread = $message->isUnread();

        $contactService->toggleReadStatus($message);

        $statusText = $wasUnread ? 'marked as read' : 'marked as unread';
        $messageText = "Message from {$message->name} has been {$statusText}.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $messageText,
                'is_unread' => $message->fresh()->isUnread(),
                'is_read' => ! $message->fresh()->isUnread(),
                'unread_count' => $contactService->getUnreadCount(),
                'total_count' => $contactService->getTotalCount(),
            ]);
        }

        return redirect()->back()
            ->with('status', $messageText)
            ->with('success', "Message has been {$statusText}.");
    }

    /**
     * Delete the specified contact message.
     */
    public function destroy(int $id, ContactService $contactService): RedirectResponse|JsonResponse
    {
        $message = $contactService->getMessageById($id);
        $senderName = $message->name;

        $contactService->deleteMessage($message);

        $messageText = "Message from {$senderName} deleted successfully.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $messageText,
                'id' => $id,
                'unread_count' => $contactService->getUnreadCount(),
                'total_count' => $contactService->getTotalCount(),
            ]);
        }

        return redirect()->route('admin.messages.index')
            ->with('status', $messageText)
            ->with('success', "Message deleted successfully.");
    }
}


