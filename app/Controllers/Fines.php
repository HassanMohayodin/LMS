<?php

namespace App\Controllers;

use App\Models\FineModel;

class Fines extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $fineModel = new FineModel();
        $userId    = session()->get('id');

        if (session()->get('role') === 'admin') {
            $fines = $fineModel->getAllPendingFines();
        } else {
            $fines = $fineModel->getFinesByUser($userId);
        }

        // Recalculate live amounts
        foreach ($fines as &$f) {
            if ($f['status'] === 'pending' && isset($f['due_date']) && strtotime($f['due_date']) < time()) {
                $days = max(0, (int)ceil((time() - strtotime($f['due_date'])) / 86400));
                $f['live_amount'] = $days * 2; // No cap — accumulates at 2 PKR/day
            } else {
                $f['live_amount'] = (float)($f['amount'] ?? 0);
            }
        }
        unset($f);

        $data = [
            'title' => 'Fine Dashboard - LMS',
            'fines' => $fines,
        ];

        echo view('templates/header', $data);
        echo view('fines/dashboard', $data);
        echo view('templates/footer');
    }

    public function challan(int $fineId)
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $fineModel = new FineModel();
        $fine = $fineModel->select('Fines.*, Books.title as book_title, Books.isbn as book_isbn, Users.name as user_name, Users.email, Users.student_id, Transactions.due_date, Transactions.issue_date')
                          ->join('Transactions', 'Transactions.id = Fines.transaction_id')
                          ->join('Books', 'Books.id = Transactions.book_id')
                          ->join('Users', 'Users.id = Fines.user_id')
                          ->find($fineId);

        if (!$fine) return redirect()->to('/fines');

        // Recalculate live amount
        if ($fine['status'] === 'pending' && strtotime($fine['due_date']) < time()) {
            $days = max(0, (int)ceil((time() - strtotime($fine['due_date'])) / 86400));
            $fine['live_amount'] = $days * 2; // No cap
        } else {
            $fine['live_amount'] = (float)$fine['amount'];
        }

        $data = ['title' => 'Fine Challan - LMS', 'fine' => $fine];
        echo view('templates/header', $data);
        echo view('fines/challan', $data);
        echo view('templates/footer');
    }
}
