<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\RegistrarAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Get notifications for the authenticated admin
     */
    public function index(Request $request)
    {
        /** @var RegistrarAdmin $admin */
        $admin = Auth::guard('registrar_admin')->user();
        
        if (!$admin) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'notifications' => [],
                    'unread_count' => 0,
                    'error' => 'Admin not authenticated'
                ], 401);
            }
            return redirect()->route('admin.login');
        }
        
        // Check if it's an AJAX request (for dropdown)
        if ($request->ajax() || $request->wantsJson()) {
            $notifications = $admin->notifications()
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
            
            $unreadCount = $admin->unreadNotifications()->count();
            
            return response()->json([
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);
        }
        
        // For full page view with search and filters
        $query = $admin->notifications()->orderBy('created_at', 'desc');
        
        // Search functionality
        $search = $request->get('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }
        
        // Filter by type
        $type = $request->get('type');
        if ($type) {
            $query->where('type', $type);
        }
        
        // Filter by read status
        $status = $request->get('status');
        if ($status === 'unread') {
            $query->where('is_read', false);
        } elseif ($status === 'read') {
            $query->where('is_read', true);
        }
        
        $notifications = $query->paginate(15)->withQueryString();
        $unreadCount = $admin->unreadNotifications()->count();
        
        // Get unique notification types for filter dropdown
        $notificationTypes = $admin->notifications()
            ->select('type')
            ->distinct()
            ->pluck('type')
            ->filter()
            ->values();
        
        return view('admin.notifications.index', compact('admin', 'notifications', 'unreadCount', 'notificationTypes', 'search', 'type', 'status'));
    }

    /**
     * Mark a specific notification as read
     */
    public function markAsRead(Request $request, $id)
    {
        /** @var RegistrarAdmin $admin */
        $admin = Auth::guard('registrar_admin')->user();
        
        $notification = $admin->notifications()->find($id);
        
        if (!$notification) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found'
                ], 404);
            }
            return redirect()->route('admin.notifications.index')->with('error', 'Notification not found');
        }
        
        $notification->update(['is_read' => true]);
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);
        }
        
        return redirect()->route('admin.notifications.index')->with('success', 'Notification marked as read');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request)
    {
        /** @var RegistrarAdmin $admin */
        $admin = Auth::guard('registrar_admin')->user();
        
        $admin->notifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read'
        ]);
    }

    /**
     * Delete a specific notification
     */
    public function destroy(Request $request, $id)
    {
        /** @var RegistrarAdmin $admin */
        $admin = Auth::guard('registrar_admin')->user();
        
        $notification = $admin->notifications()->find($id);
        
        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found'
            ], 404);
        }
        
        $notification->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Notification deleted'
        ]);
    }
}
