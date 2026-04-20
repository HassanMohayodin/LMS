<?php

namespace App\Models;

use CodeIgniter\Model;

class PreIssueRequestModel extends Model
{
    protected $table = 'PreIssueRequests';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['book_id', 'user_id', 'status', 'request_date'];

    public function getRequestsByUser($userId)
    {
        return $this->select('PreIssueRequests.*, Books.title, Books.isbn')
                    ->join('Books', 'Books.id = PreIssueRequests.book_id')
                    ->where('user_id', $userId)
                    ->orderBy('request_date', 'DESC')
                    ->findAll();
    }
    
    public function getAllPendingRequests()
    {
        return $this->select('PreIssueRequests.*, Books.title, Books.isbn, Users.name as user_name, Users.role_id')
                    ->join('Books', 'Books.id = PreIssueRequests.book_id')
                    ->join('Users', 'Users.id = PreIssueRequests.user_id')
                    ->where('PreIssueRequests.status', 'pending')
                    ->orderBy('request_date', 'ASC')
                    ->findAll();
    }
}
