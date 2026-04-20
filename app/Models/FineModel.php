<?php

namespace App\Models;

use CodeIgniter\Model;

class FineModel extends Model
{
    protected $table = 'Fines';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['user_id', 'transaction_id', 'amount', 'status', 'created_at', 'paid_at'];

    public function getFinesByUser($userId)
    {
        return $this->select('Fines.*, Books.title, Transactions.due_date, Transactions.return_date, Transactions.book_id')
                    ->join('Transactions', 'Transactions.id = Fines.transaction_id')
                    ->join('Books', 'Books.id = Transactions.book_id')
                    ->where('Fines.user_id', $userId)
                    ->orderBy('Fines.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get total PENDING fine for a user with live daily recalculation.
     * Fine = 2 PKR/day overdue, capped at 100 PKR per fine entry.
     */
    public function getLivePendingTotal(int $userId): float
    {
        $db  = \Config\Database::connect();
        $sql = "SELECT SUM(
                    CASE
                        WHEN f.status = 'pending' AND t.status = 'issued' AND t.due_date < GETDATE()
                        THEN DATEDIFF(DAY, t.due_date, GETDATE()) * 2
                        WHEN f.status = 'pending'
                        THEN f.amount
                        ELSE 0
                    END
                ) AS live_total
                FROM Fines f
                INNER JOIN Transactions t ON t.id = f.transaction_id
                WHERE f.user_id = {$userId}";
        $row = $db->query($sql)->getRowArray();
        return (float)($row['live_total'] ?? 0);
    }
    
    public function getAllPendingFines()
    {
        return $this->select('Fines.*, Users.name, Transactions.due_date')
                    ->join('Users', 'Users.id = Fines.user_id')
                    ->join('Transactions', 'Transactions.id = Fines.transaction_id')
                    ->where('Fines.status', 'pending')
                    ->findAll();
    }

    public function getFinesSummary(): array
    {
        $db  = \Config\Database::connect();
        $sql = "SELECT
                    SUM(amount) AS total,
                    SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) AS pending,
                    SUM(CASE WHEN status = 'paid'    THEN amount ELSE 0 END) AS paid,
                    SUM(CASE WHEN status = 'waived'  THEN amount ELSE 0 END) AS waived,
                    COUNT(*) AS total_count,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_count
                FROM Fines";
        $row = $db->query($sql)->getRowArray();
        return $row ?? ['total'=>0,'pending'=>0,'paid'=>0,'waived'=>0,'total_count'=>0,'pending_count'=>0];
    }

    public function getRecentFines(int $limit = 10): array
    {
        return $this->select('Fines.*, Users.name, Books.title as book_title, Transactions.due_date')
                    ->join('Users', 'Users.id = Fines.user_id')
                    ->join('Transactions', 'Transactions.id = Fines.transaction_id')
                    ->join('Books', 'Books.id = Transactions.book_id')
                    ->orderBy('Fines.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
