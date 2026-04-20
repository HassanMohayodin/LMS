<?php

namespace App\Controllers;

use App\Models\NotificationModel;

class Notifications extends BaseController
{
    /**
     * Student / Teacher notification inbox.
     * Marks all as read when this page is opened.
     */
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId     = session()->get('id');
        $notifModel = new NotificationModel();

        // Fetch all before marking read (so we can still show "new" badge on load)
        $notifications = $notifModel->getByUser($userId, 50);

        // Mark all read now that the student has visited
        $notifModel->markAllRead($userId);

        $data = [
            'title'         => 'Notifications — LMS',
            'name'          => session()->get('name'),
            'role'          => session()->get('role'),
            'notifications' => $notifications,
            'unreadCount'   => 0, // already marked read
        ];

        echo view('templates/header', $data);
        echo view('notifications/index', $data);
        echo view('templates/footer');
    }

    /**
     * Clear (delete) all notifications for the current user.
     */
    public function clearAll()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId     = session()->get('id');
        $notifModel = new NotificationModel();

        $notifModel->where('user_id', $userId)->delete();

        return redirect()->to('/notifications')->with('success', 'All notifications cleared successfully.');
    }
}
