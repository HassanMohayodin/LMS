<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\FineModel;
use App\Models\BookSuggestionModel;
use App\Models\UserModel;
use App\Models\IssueRequestModel;
use App\Models\BookModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $role   = session()->get('role');
        $userId = session()->get('id');

        if ($role === 'student') {
            return $this->studentDashboard($userId);
        }

        if ($role === 'admin') {
            $adminCtrl = new Admin();
            return $adminCtrl->dashboard();
        }

        if ($role === 'teacher') {
            return $this->teacherDashboard($userId);
        }

        $data = [
            'title' => 'Dashboard - LMS',
            'name'  => session()->get('name'),
            'role'  => $role,
        ];
        echo view('templates/header', $data);
        echo view('dashboard/' . $role, $data);
        echo view('templates/footer');
    }

    private function studentDashboard(int $userId)
    {
        $transModel   = new TransactionModel();
        $fineModel    = new FineModel();
        $suggModel    = new BookSuggestionModel();
        $userModel    = new UserModel();
        $reqModel     = new IssueRequestModel();

        $semester     = $userModel->getSemester($userId);
        $suggestions  = $suggModel->getSuggestionsBySemester($semester);
        $activeTxns   = $transModel->getActiveByUser($userId);
        $allHistory   = $transModel->getHistoryByUser($userId);
        $upcomingDue  = $transModel->getUpcomingDueByUser($userId, 7);
        $fines        = $fineModel->getFinesByUser($userId);
        $liveFinePKR  = $fineModel->getLivePendingTotal($userId);
        $requestMap   = $reqModel->getUserRequestMap($userId);

        // Live fine amount per fine record (recalculate in controller)
        foreach ($fines as &$f) {
            if ($f['status'] === 'pending' && strtotime($f['due_date']) < time()) {
                $days = max(0, ceil((time() - strtotime($f['due_date'])) / 86400));
                $f['live_amount'] = min(100, $days * 2);
            } else {
                $f['live_amount'] = (float)$f['amount'];
            }
        }
        unset($f);

        $data = [
            'title'       => 'Dashboard - LMS',
            'name'        => session()->get('name'),
            'role'        => 'student',
            'semester'    => $semester,
            'suggestions' => $suggestions,
            'activeTxns'  => $activeTxns,
            'allHistory'  => $allHistory,
            'upcomingDue' => $upcomingDue,
            'fines'       => $fines,
            'liveFinePKR' => $liveFinePKR,
            'issuedCount' => count($activeTxns),
            'overdueCount'=> count(array_filter($activeTxns, fn($t) => strtotime($t['due_date']) < time())),
            'requestMap'  => $requestMap,
        ];

        echo view('templates/header', $data);
        echo view('dashboard/student', $data);
        echo view('templates/footer');
    }
    private function teacherDashboard(int $userId)
    {
        $transModel = new TransactionModel();
        $fineModel  = new FineModel();
        $bookModel  = new BookModel();
        $db         = \Config\Database::connect();

        // Get courses assigned to this teacher
        $courses = $db->query("SELECT course_code, course_name FROM TeacherCourses WHERE teacher_id = {$userId}")->getResultArray();
        $courseCodes = array_column($courses, 'course_code');

        // Get books matching assigned course codes
        $suggestedBooks = [];
        if (!empty($courseCodes)) {
            $placeholders = implode(',', array_fill(0, count($courseCodes), '?'));
            $suggestedBooks = $db->query(
                "SELECT * FROM Books WHERE course_code IN ({$placeholders}) ORDER BY status, title",
                $courseCodes
            )->getResultArray();
        }

        $activeTxns   = $transModel->getActiveByUser($userId);
        $allHistory   = $transModel->getHistoryByUser($userId);
        $fines        = $fineModel->getFinesByUser($userId);
        $liveFinePKR  = $fineModel->getLivePendingTotal($userId);

        foreach ($fines as &$f) {
            if ($f['status'] === 'pending' && strtotime($f['due_date']) < time()) {
                $days = max(0, ceil((time() - strtotime($f['due_date'])) / 86400));
                $f['live_amount'] = min(100, $days * 2);
            } else {
                $f['live_amount'] = (float)$f['amount'];
            }
        }
        unset($f);

        $data = [
            'title'          => 'Dashboard - LMS',
            'name'           => session()->get('name'),
            'role'           => 'teacher',
            'courses'        => $courses,
            'suggestedBooks' => $suggestedBooks,
            'activeTxns'     => $activeTxns,
            'allHistory'     => $allHistory,
            'fines'          => $fines,
            'liveFinePKR'    => $liveFinePKR,
            'issuedCount'    => count($activeTxns),
            'overdueCount'   => count(array_filter($activeTxns, fn($t) => strtotime($t['due_date']) < time())),
        ];

        echo view('templates/header', $data);
        echo view('dashboard/teacher', $data);
        echo view('templates/footer');
    }
}
