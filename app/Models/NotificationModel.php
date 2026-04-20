<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table            = 'Notifications';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'message', 'type', 'is_read', 'created_at'];
    protected $useTimestamps    = false;

    /** Unread notifications for a specific user */
    public function getUnread($userId)
    {
        return $this->where('user_id', $userId)
                    ->where('is_read', 0)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /** Count of unread notifications for a user (for badge) */
    public function getUnreadCount(int $userId): int
    {
        return $this->where('user_id', $userId)
                    ->where('is_read', 0)
                    ->countAllResults();
    }

    /** All notifications for a specific user (inbox) */
    public function getByUser(int $userId, int $limit = 50): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /** Mark all notifications for a user as read */
    public function markAllRead(int $userId): void
    {
        $this->where('user_id', $userId)
             ->set(['is_read' => 1])
             ->update();
    }

    /** Mark a single notification as read */
    public function markRead(int $notifId): void
    {
        $this->where('id', $notifId)->set(['is_read' => 1])->update();
    }

    /**
     * Save a notification log entry.
     */
    public function logNotification(int $userId, string $message, string $type): void
    {
        $this->insert([
            'user_id'    => $userId,
            'message'    => $message,
            'type'       => $type,
            'is_read'    => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get all notification records for the admin log.
     */
    public function getAllNotifications(int $limit = 100): array
    {
        return $this->select('Notifications.*, Users.name as user_name, Users.email')
                    ->join('Users', 'Users.id = Notifications.user_id')
                    ->orderBy('Notifications.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Count notifications sent today.
     */
    public function countSentToday(): int
    {
        $today = date('Y-m-d');
        $db    = \Config\Database::connect();
        $q = $db->query(
            "SELECT COUNT(*) AS cnt FROM Notifications WHERE CAST(created_at AS DATE) = '" . $today . "'"
        );
        $row = $q->getRowArray();
        return (int)($row['cnt'] ?? 0);
    }
}
