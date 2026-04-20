<?php

namespace App\Controllers;

use App\Models\IssueRequestModel;
use App\Models\BookModel;
use App\Models\NotificationModel;

class BookRequests extends BaseController
{
    /** Student requests an available book (will come pick up at library) */
    public function request(int $bookId)
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $userId    = session()->get('id');
        $reqModel  = new IssueRequestModel();
        $bookModel = new BookModel();
        $book      = $bookModel->find($bookId);

        if (!$book) {
            return $this->respondWithJson(['success' => false, 'message' => 'Book not found']);
        }

        // Prevent duplicate requests
        if ($reqModel->hasRequest($userId, $bookId, 'request')) {
            return $this->respondWithJson(['success' => false, 'message' => 'Already requested']);
        }

        $reqModel->insert([
            'book_id'      => $bookId,
            'user_id'      => $userId,
            'request_type' => 'request',
            'status'       => 'pending',
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        // Log notification for this student
        $notifModel = new NotificationModel();
        $notifModel->logNotification(
            userId:  $userId,
            message: "Your request for \"{$book['title']}\" has been placed. Please visit the library counter to collect.",
            type:    'reminder'
        );

        return $this->respondWithJson([
            'success' => true,
            'message' => 'Requested! Please come to the library counter to collect your book.',
        ]);
    }

    /** Student requests a pre-issue for a borrowed book */
    public function preIssue(int $bookId)
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $userId    = session()->get('id');
        $reqModel  = new IssueRequestModel();
        $bookModel = new BookModel();
        $book      = $bookModel->find($bookId);

        if (!$book) {
            return $this->respondWithJson(['success' => false, 'message' => 'Book not found']);
        }

        if ($reqModel->hasRequest($userId, $bookId, 'preissue')) {
            return $this->respondWithJson(['success' => false, 'message' => 'Already on waitlist']);
        }

        $reqModel->insert([
            'book_id'      => $bookId,
            'user_id'      => $userId,
            'request_type' => 'preissue',
            'status'       => 'pending',
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        $notifModel = new NotificationModel();
        $notifModel->logNotification(
            userId:  $userId,
            message: "You are on the waitlist for \"{$book['title']}\". We'll notify you when it becomes available.",
            type:    'reminder'
        );

        return $this->respondWithJson([
            'success' => true,
            'message' => 'You are on the waitlist! We will notify you when this book is returned.',
        ]);
    }

    /**
     * Mark a book as returned (admin action).
     * Automatically notifies all pre-issue waitlist students via email.
     */
    public function markReturned(int $transactionId)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $db          = \Config\Database::connect();
        $txnRow      = $db->query("SELECT * FROM Transactions WHERE id = {$transactionId}")->getRowArray();
        if (!$txnRow) return redirect()->back()->with('error', 'Transaction not found.');

        // Mark transaction returned
        $db->query("UPDATE Transactions SET status='returned', return_date=GETDATE() WHERE id={$transactionId}");
        // Mark book available
        $db->query("UPDATE Books SET status='available' WHERE id={$txnRow['book_id']}");

        // Notify pre-issue waitlist
        $reqModel  = new IssueRequestModel();
        $bookModel = new BookModel();
        $book      = $bookModel->find($txnRow['book_id']);
        $waitlist  = $reqModel->fulfilPreIssueWaitlist($txnRow['book_id']);

        if (!empty($waitlist)) {
            $email      = \Config\Services::email();
            $notifModel = new NotificationModel();
            foreach ($waitlist as $w) {
                $email->clear();
                $email->setFrom('library@lms.local', 'LMS Library');
                $email->setTo($w['email']);
                $email->setSubject("📚 Your Pre-Requested Book is Now Available!");
                $email->setMessage("
                    <p>Dear {$w['name']},</p>
                    <p>Great news! The book you pre-requested — <strong>{$book['title']}</strong> — has just been returned to the library and is now available.</p>
                    <p>Please visit the library counter at your earliest convenience to collect it.</p>
                    <p><em>LMS Library Team</em></p>
                ");
                $email->send();

                $notifModel->logNotification(
                    userId:  $w['user_id'],
                    message: "Pre-requested book \"{$book['title']}\" is now available. Please collect it from the library.",
                    type:    'availability'
                );
            }
        }

        return redirect()->back()->with('success', 'Book marked as returned. ' . count($waitlist) . ' waitlist student(s) notified.');
    }

    private function respondWithJson(array $data): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->response->setHeader('Content-Type', 'application/json')->setBody(json_encode($data));
    }
}
