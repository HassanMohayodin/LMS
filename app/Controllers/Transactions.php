<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\PreIssueRequestModel;
use App\Models\BookModel;
use App\Models\FineModel;

class Transactions extends BaseController
{
    public function __construct()
    {
        helper(['url', 'form']);
    }

    public function history()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = session()->get('id');
        $transModel = new TransactionModel();
        
        $data = [
            'title' => 'My Transactions - LMS',
            'transactions' => $transModel->getHistoryByUser($userId)
        ];

        echo view('templates/header', $data);
        echo view('transactions/history', $data);
        echo view('templates/footer');
    }

    public function request($bookId)
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $bookModel = new BookModel();
        $book = $bookModel->find($bookId);
        
        if (!$book || $book['status'] !== 'available') {
            return redirect()->back()->with('error', 'Book is not available for request.');
        }

        $requestModel = new PreIssueRequestModel();
        $requestModel->save([
            'book_id' => $bookId,
            'user_id' => session()->get('id'),
            'status' => 'pending'
        ]);

        // Temporarily set book status to requested so others don't snag it
        $bookModel->update($bookId, ['status' => 'requested']);

        return redirect()->to('/catalog')->with('success', 'Pre-issue request sent successfully.');
    }

    // Admin/Teacher function to directly issue book
    public function issue_book()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') == 'student') {
            return redirect()->to('/dashboard');
        }
        
        // Form logic here for direct issue
    }

    public function return_book($transId)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') == 'student') {
            return redirect()->to('/dashboard'); // Only admin/librarian returns
        }

        $transModel = new TransactionModel();
        $trans = $transModel->find($transId);
        
        if ($trans && $trans['status'] == 'issued') {
            // Check overdue
            $dueDate = strtotime($trans['due_date']);
            $nowDate = time();
            
            $transModel->update($transId, [
                'status' => 'returned',
                'return_date' => date('Y-m-d H:i:s')
            ]);
            
            $bookModel = new BookModel();
            $bookModel->update($trans['book_id'], ['status' => 'available']);

            // Simple Fine Calculation (e.g., 20 PKR per late day)
            if ($nowDate > $dueDate) {
                $daysLate = ceil(($nowDate - $dueDate) / (60 * 60 * 24));
                if($daysLate > 0){
                    $fineAmount = $daysLate * 20;
                    $fineModel = new FineModel();
                    $fineModel->save([
                        'user_id' => $trans['user_id'],
                        'transaction_id' => $transId,
                        'amount' => $fineAmount,
                        'status' => 'pending'
                    ]);
                }
            }

            return redirect()->back()->with('success', 'Book returned successfully.');
        }
        return redirect()->back()->with('error', 'Invalid transaction.');
    }
}
