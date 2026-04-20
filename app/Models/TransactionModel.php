<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'Transactions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['book_id', 'user_id', 'issue_date', 'due_date', 'return_date', 'status'];

    public function getHistoryByUser($userId)
    {
        return $this->select('Transactions.*, Books.title, Books.isbn, Books.author')
                    ->join('Books', 'Books.id = Transactions.book_id')
                    ->where('user_id', $userId)
                    ->orderBy('issue_date', 'DESC')
                    ->findAll();
    }

    public function getActiveByUser(int $userId): array
    {
        return $this->select('Transactions.*, Books.title, Books.isbn, Books.author')
                    ->join('Books', 'Books.id = Transactions.book_id')
                    ->where('Transactions.user_id', $userId)
                    ->where('Transactions.status', 'issued')
                    ->orderBy('due_date', 'ASC')
                    ->findAll();
    }

    public function getUpcomingDueByUser(int $userId, int $days = 7): array
    {
        $db    = \Config\Database::connect();
        $now   = date('Y-m-d H:i:s');
        $limit = date('Y-m-d H:i:s', strtotime("+{$days} days"));
        $sql   = "SELECT Transactions.*, Books.title, Books.author FROM Transactions
                  INNER JOIN Books ON Books.id = Transactions.book_id
                  WHERE Transactions.user_id = {$userId}
                    AND Transactions.status = 'issued'
                    AND Transactions.due_date >= '{$now}'
                    AND Transactions.due_date <= '{$limit}'
                  ORDER BY due_date ASC";
        return $db->query($sql)->getResultArray();
    }

    public function getIssuedCountByUser(int $userId): int
    {
        return $this->where('user_id', $userId)->where('status', 'issued')->countAllResults();
    }
    
    public function getAllTransactions()
    {
        return $this->select('Transactions.*, Books.title, Books.isbn, Users.name as user_name')
                    ->join('Books', 'Books.id = Transactions.book_id')
                    ->join('Users', 'Users.id = Transactions.user_id')
                    ->orderBy('issue_date', 'DESC')
                    ->findAll();
    }
    
    public function getOverdueTransactions()
    {
        return $this->select('Transactions.*, Books.title, Users.name, Users.email')
                    ->join('Books', 'Books.id = Transactions.book_id')
                    ->join('Users', 'Users.id = Transactions.user_id')
                    ->where('Transactions.status', 'issued')
                    ->where('Transactions.due_date <', date('Y-m-d H:i:s'))
                    ->findAll();
    }

    public function getMostIssuedBooks(int $limit = 10): array
    {
        $db = \Config\Database::connect();
        $sql = "SELECT TOP {$limit} Books.id, Books.title, Books.author, Books.isbn,
                       COUNT(Transactions.id) AS borrow_count
                FROM Transactions
                INNER JOIN Books ON Books.id = Transactions.book_id
                GROUP BY Books.id, Books.title, Books.author, Books.isbn
                ORDER BY borrow_count DESC";
        return $db->query($sql)->getResultArray();
    }

    public function getDueSoonTransactions(int $days = 2): array
    {
        $db    = \Config\Database::connect();
        $now   = date('Y-m-d H:i:s');
        $limit = date('Y-m-d H:i:s', strtotime("+{$days} days"));
        $sql   = "SELECT Transactions.*, Books.title, Users.name, Users.email
                  FROM Transactions
                  INNER JOIN Books ON Books.id = Transactions.book_id
                  INNER JOIN Users ON Users.id = Transactions.user_id
                  WHERE Transactions.status = 'issued'
                    AND Transactions.due_date >= '{$now}'
                    AND Transactions.due_date <= '{$limit}'";
        return $db->query($sql)->getResultArray();
    }
}
