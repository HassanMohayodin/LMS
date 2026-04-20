<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\BookModel;
use App\Models\TransactionModel;
use App\Models\FineModel;

class Admin extends BaseController
{
    public function __construct()
    {
        // Add auth check inside methods or via filters
    }

    private function restrict()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') != 'admin') {
            return redirect()->to('/dashboard');
        }
    }

    /** Admin dashboard with real stats */
    public function dashboard()
    {
        $this->restrict();
        $transModel = new TransactionModel();
        $fineModel  = new FineModel();
        $bookModel  = new BookModel();
        $userModel  = new UserModel();

        $finesSummary = $fineModel->getFinesSummary();
        $data = [
            'title'       => 'Admin Dashboard - LMS',
            'name'        => session()->get('name'),
            'role'        => 'admin',
            'totalBooks'  => $bookModel->countAllResults(),
            'activeUsers' => $userModel->where('is_active', 1)->countAllResults(),
            'overdueList' => $transModel->getOverdueTransactions(),
            'overdueCount'=> count($transModel->getOverdueTransactions()),
            'mostIssued'  => $transModel->getMostIssuedBooks(5),
            'pendingFines'=> $finesSummary['pending'] ?? 0,
        ];

        echo view('templates/header', $data);
        echo view('dashboard/admin', $data);
        echo view('templates/footer');
    }

    public function users()
    {
        $this->restrict();
        $userModel = new UserModel();
        $data = [
            'title' => 'Manage Users',
            'users' => $userModel->select('Users.*, Roles.name as role_name')->join('Roles', 'Roles.id = Users.role_id')->findAll()
        ];
        
        echo view('templates/header', $data);
        // Assuming admin/users view is provided in full system
        echo view('templates/sidebar');
        echo "<div class='wrapper'><div class='content glass-card p-5 mt-4'><h2>Manage Users</h2><hr>
              <table class='table table-hover'><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr></thead>
              <tbody>";
        foreach($data['users'] as $u) {
            $status = $u['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
            $btn = $u['is_active'] ? "<button class='btn btn-sm btn-danger'>Deactivate</button>" : "<button class='btn btn-sm btn-success'>Activate</button>";
            echo "<tr><td>{$u['name']}</td><td>{$u['email']}</td><td>{$u['role_name']}</td><td>{$status}</td><td>{$btn}</td></tr>";
        }
        echo "</tbody></table></div></div></div>";
        echo view('templates/footer');
    }

    public function books()
    {
        $this->restrict();
        $bookModel = new BookModel();
        $data = [
            'title' => 'Manage Books',
            'books' => $bookModel->findAll()
        ];

        echo view('templates/header', $data);
        echo view('templates/sidebar');
        echo "<div class='wrapper'><div class='content glass-card p-5 mt-4'><h2>Manage Books</h2> <button class='btn btn-brand mb-3'>Add New Book</button><hr>
              <table class='table table-hover'><thead><tr><th>Title</th><th>Author</th><th>ISBN</th><th>Status</th><th>Action</th></tr></thead>
              <tbody>";
        foreach($data['books'] as $b) {
            $status = $b['status'] == 'available' ? '<span class="badge bg-success">'.$b['status'].'</span>' : '<span class="badge bg-warning">'.$b['status'].'</span>';
            echo "<tr><td>{$b['title']}</td><td>{$b['author']}</td><td>{$b['isbn']}</td><td>{$status}</td><td><button class='btn btn-sm btn-outline-primary'>Edit</button></td></tr>";
        }
        echo "</tbody></table></div></div></div>";
        echo view('templates/footer');
    }

    public function reports()
    {
        $this->restrict();

        $transModel = new TransactionModel();
        $fineModel  = new FineModel();

        $data = [
            'title'        => 'Reports - LMS',
            'mostIssued'   => $transModel->getMostIssuedBooks(10),
            'overdue'      => $transModel->getOverdueTransactions(),
            'finesSummary' => $fineModel->getFinesSummary(),
            'recentFines'  => $fineModel->getRecentFines(10),
        ];

        echo view('templates/header', $data);
        echo view('admin/reports', $data);
        echo view('templates/footer');
    }

    public function reportsExportPdf(string $type = 'most-issued')
    {
        $this->restrict();

        $transModel = new TransactionModel();
        $fineModel  = new FineModel();

        // Build HTML content based on report type
        $html  = '<style>body{font-family:Arial,sans-serif;font-size:12px;}';
        $html .= 'table{width:100%;border-collapse:collapse;margin-top:10px;}';
        $html .= 'th{background:#4361ee;color:#fff;padding:8px;text-align:left;}';
        $html .= 'td{padding:7px;border-bottom:1px solid #eee;}';
        $html .= 'h2{color:#4361ee;} .badge-red{color:#c0392b;} .badge-grn{color:#27ae60;}</style>';
        $html .= '<h2>Library Management System - Report</h2>';
        $html .= '<p><strong>Generated:</strong> ' . date('d M Y, H:i') . '</p><hr>';

        if ($type === 'most-issued') {
            $rows  = $transModel->getMostIssuedBooks(10);
            $html .= '<h3>Most Issued Books (Top 10)</h3>';
            $html .= '<table><tr><th>#</th><th>Title</th><th>Author</th><th>ISBN</th><th>Times Borrowed</th></tr>';
            foreach ($rows as $i => $row) {
                $html .= "<tr><td>" . ($i+1) . "</td><td>{$row['title']}</td><td>{$row['author']}</td><td>{$row['isbn']}</td><td><strong>{$row['borrow_count']}</strong></td></tr>";
            }
            $html .= '</table>';
            $filename = 'most_issued_books_' . date('Ymd') . '.pdf';

        } elseif ($type === 'overdue') {
            $rows  = $transModel->getOverdueTransactions();
            $html .= '<h3>Overdue Books</h3>';
            $html .= '<table><tr><th>Book</th><th>Borrower</th><th>Email</th><th>Due Date</th><th>Days Late</th></tr>';
            foreach ($rows as $row) {
                $daysLate = ceil((time() - strtotime($row['due_date'])) / 86400);
                $html .= "<tr><td>{$row['title']}</td><td>{$row['name']}</td><td>{$row['email']}</td>"
                       . "<td>" . date('d M Y', strtotime($row['due_date'])) . "</td>"
                       . "<td class='badge-red'><strong>{$daysLate} days</strong></td></tr>";
            }
            $html .= '</table>';
            $filename = 'overdue_books_' . date('Ymd') . '.pdf';

        } else { // fines-summary
            $summary = $fineModel->getFinesSummary();
            $recent  = $fineModel->getRecentFines(20);
            $html .= '<h3>Fines Summary</h3>';
            $html .= "<table><tr><th>Metric</th><th>Value</th></tr>";
            $html .= "<tr><td>Total Fines Generated</td><td>PKR " . number_format($summary['total'] ?? 0, 2) . "</td></tr>";
            $html .= "<tr><td>Pending</td><td class='badge-red'>PKR " . number_format($summary['pending'] ?? 0, 2) . "</td></tr>";
            $html .= "<tr><td>Paid</td><td class='badge-grn'>PKR " . number_format($summary['paid'] ?? 0, 2) . "</td></tr>";
            $html .= "<tr><td>Waived</td><td>PKR " . number_format($summary['waived'] ?? 0, 2) . "</td></tr>";
            $html .= "<tr><td>Pending Cases</td><td><strong>" . ($summary['pending_count'] ?? 0) . "</strong></td></tr></table>";
            $html .= '<h3 style="margin-top:20px">Recent Fines (Latest 20)</h3>';
            $html .= '<table><tr><th>Book</th><th>User</th><th>Amount</th><th>Status</th><th>Date</th></tr>';
            foreach ($recent as $f) {
                $html .= "<tr><td>{$f['book_title']}</td><td>{$f['name']}</td>"
                       . "<td>PKR {$f['amount']}</td><td>{$f['status']}</td>"
                       . "<td>" . date('d M Y', strtotime($f['created_at'])) . "</td></tr>";
            }
            $html .= '</table>';
            $filename = 'fines_summary_' . date('Ymd') . '.pdf';
        }

        try {
            $mpdf = new \Mpdf\Mpdf([
                'margin_top'    => 15,
                'margin_bottom' => 15,
                'margin_left'   => 15,
                'margin_right'  => 15,
            ]);
            $mpdf->SetTitle('LMS Report');
            $mpdf->SetAuthor('Library Management System');
            $mpdf->WriteHTML($html);
            $mpdf->Output($filename, 'D'); // D = download
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'PDF generation failed: ' . $e->getMessage());
        }
    }
}
