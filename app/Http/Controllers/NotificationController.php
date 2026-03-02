<?php

namespace App\Http\Controllers;

use App\Models\NotificationApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = NotificationApp::where('utilisateur_id', $user->id);

        // Filtres
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('lu')) {
            $query->where('lu', $request->lu === 'true');
        }

        // Tri
        $query->orderBy('date_envoi', 'desc');

        $notifications = $query->paginate(20);

        // Statistiques
        $stats = [
            'total' => NotificationApp::where('utilisateur_id', $user->id)->count(),
            'non_lues' => NotificationApp::where('utilisateur_id', $user->id)
                ->where('lu', false)->count(),
            'aujourd_hui' => NotificationApp::where('utilisateur_id', $user->id)
                ->whereDate('date_envoi', today())->count(),
        ];

        return view('notifications.index', compact('notifications', 'stats'));
    }

    /**
     * Mark a notification as read.
     */
    public function marquerLue(NotificationApp $notification)
    {
        if ($notification->utilisateur_id !== Auth::id()) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $notification->marquerCommeLue();

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read.
     */
    public function marquerToutesLues()
    {
        $user = Auth::user();

        NotificationApp::where('utilisateur_id', $user->id)
            ->where('lu', false)
            ->update([
                'lu' => true,
                'date_lecture' => now()
            ]);

        return response()->json(['success' => true]);
    }

    /**
     * Get unread notifications count.
     */
    public function getUnreadCount()
    {
        $user = Auth::user();
        $count = NotificationApp::where('utilisateur_id', $user->id)
            ->where('lu', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Get recent notifications.
     */
    public function getRecent()
    {
        $user = Auth::user();
        $notifications = NotificationApp::where('utilisateur_id', $user->id)
            ->orderBy('date_envoi', 'desc')
            ->take(10)
            ->get();

        return response()->json($notifications);
    }

    /**
     * Delete a notification.
     */
    public function destroy(NotificationApp $notification)
    {
        if ($notification->utilisateur_id !== Auth::id()) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $notification->delete();

        return response()->json(['success' => true]);
    }
}
