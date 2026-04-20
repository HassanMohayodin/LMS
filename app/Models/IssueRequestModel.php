<?php

namespace App\Models;

use CodeIgniter\Model;

class IssueRequestModel extends Model
{
    protected $table         = 'IssueRequests';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['book_id', 'user_id', 'request_type', 'status', 'created_at'];
    protected $useTimestamps = false;

    /** Check if a user already has a pending request for a book */
    public function hasRequest(int $userId, int $bookId, string $type = null): bool
    {
        $q = $this->where('user_id', $userId)->where('book_id', $bookId)->where('status', 'pending');
        if ($type) $q = $q->where('request_type', $type);
        return $q->countAllResults() > 0;
    }

    /** Get books the user has pending requests for (indexed by book_id => type) */
    public function getUserRequestMap(int $userId): array
    {
        $rows = $this->where('user_id', $userId)->where('status', 'pending')->findAll();
        $map  = [];
        foreach ($rows as $r) {
            $map[$r['book_id']] = $r['request_type'];
        }
        return $map;
    }

    /** Get all pending pre-issue requests for a specific book */
    public function getPreIssueWaitlist(int $bookId): array
    {
        return $this->select('IssueRequests.*, Users.name, Users.email')
                    ->join('Users', 'Users.id = IssueRequests.user_id')
                    ->where('book_id', $bookId)
                    ->where('request_type', 'preissue')
                    ->where('status', 'pending')
                    ->findAll();
    }

    /** Fulful all waitlisted pre-issue requests when book becomes available */
    public function fulfilPreIssueWaitlist(int $bookId): array
    {
        $waitlist = $this->getPreIssueWaitlist($bookId);
        $this->where('book_id', $bookId)->where('request_type', 'preissue')->set('status', 'fulfilled')->update();
        return $waitlist; // return list so controller can send emails
    }
}
