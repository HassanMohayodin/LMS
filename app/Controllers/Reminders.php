<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\NotificationModel;
use App\Models\UserModel;

class Reminders extends BaseController
{
    /**
     * Admin dashboard showing reminder log and action buttons.
     */
    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $notifModel = new NotificationModel();
        $transModel = new TransactionModel();
        $userModel  = new UserModel();

        // Get all students and teachers for custom reminder form
        $students = $userModel->select('Users.id, Users.name, Users.email')
                              ->join('Roles', 'Roles.id = Users.role_id')
                              ->where('Roles.name', 'Student')
                              ->orWhere('Roles.name', 'Teacher')
                              ->findAll();

        $data = [
            'title'         => 'Reminders - LMS',
            'notifications' => $notifModel->getAllNotifications(100),
            'sentToday'     => $notifModel->countSentToday(),
            'overdueCount'  => count($transModel->getOverdueTransactions()),
            'dueSoonCount'  => count($transModel->getDueSoonTransactions(2)),
            'students'      => $students,
        ];

        echo view('templates/header', $data);
        echo view('reminders/index', $data);
        echo view('templates/footer');
    }

    /**
     * Send reminder emails to users with overdue books.
     */
    public function sendOverdueReminders()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $transModel = new TransactionModel();
        $notifModel = new NotificationModel();
        $email      = \Config\Services::email();

        $overdueList = $transModel->getOverdueTransactions();
        $sent        = 0;
        $failed      = 0;

        foreach ($overdueList as $row) {
            $daysLate = ceil((time() - strtotime($row['due_date'])) / 86400);
            $fineEst  = $daysLate * 20;
            $dueDate  = date('d M Y', strtotime($row['due_date']));

            $subject = "⚠️ Overdue Book Alert — Action Required";
            $body    = $this->buildEmailTemplate(
                title:   "Your Book is Overdue!",
                name:    $row['name'],
                content: "
                    <p>Your borrowed book <strong>{$row['title']}</strong> was due on <strong>{$dueDate}</strong>.</p>
                    <p>It is now <strong>{$daysLate} day(s) late</strong>.</p>
                    <p style='color:#ef233c;font-weight:bold;font-size:1.1em;'>Estimated Fine: PKR {$fineEst}</p>
                    <p>Please return the book immediately at the library counter to avoid further penalties.</p>
                ",
                type:    'overdue'
            );

            // Send email
            $email->clear();
            $email->setFrom('library@lms.local', 'LMS Library');
            $email->setTo($row['email']);
            $email->setSubject($subject);
            $email->setMessage($body);

            if ($email->send()) {
                $sent++;
            } else {
                $failed++;
            }

            // Always log to DB regardless of email success
            $notifModel->logNotification(
                userId:  $row['user_id'],
                message: "Overdue reminder sent for \"{$row['title']}\" ({$daysLate} day(s) late, est. fine PKR {$fineEst})",
                type:    'overdue'
            );
        }

        $msg = "Overdue reminders: {$sent} email(s) sent, {$failed} failed. " . count($overdueList) . " notifications logged.";
        return redirect()->to('/reminders')->with('success', $msg);
    }

    /**
     * Send reminder emails to users whose books are due within 2 days.
     */
    public function sendDueReminders()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $transModel = new TransactionModel();
        $notifModel = new NotificationModel();
        $email      = \Config\Services::email();

        $dueSoonList = $transModel->getDueSoonTransactions(2);
        $sent        = 0;
        $failed      = 0;

        foreach ($dueSoonList as $row) {
            $dueDate    = date('d M Y', strtotime($row['due_date']));
            $daysLeft   = ceil((strtotime($row['due_date']) - time()) / 86400);

            $subject = "📚 Reminder: Book Due Soon — {$row['title']}";
            $body    = $this->buildEmailTemplate(
                title:   "Your Book is Due Soon",
                name:    $row['name'],
                content: "
                    <p>This is a friendly reminder that your borrowed book <strong>{$row['title']}</strong> is due on <strong>{$dueDate}</strong>.</p>
                    <p>That's in <strong>{$daysLeft} day(s)</strong>.</p>
                    <p>Please return it on time to avoid a fine of <strong>PKR 20 per day</strong> for late returns.</p>
                ",
                type:    'reminder'
            );

            $email->clear();
            $email->setFrom('library@lms.local', 'LMS Library');
            $email->setTo($row['email']);
            $email->setSubject($subject);
            $email->setMessage($body);

            if ($email->send()) {
                $sent++;
            } else {
                $failed++;
            }

            $notifModel->logNotification(
                userId:  $row['user_id'],
                message: "Due-soon reminder sent for \"{$row['title']}\" (due {$dueDate}, {$daysLeft} day(s) left)",
                type:    'reminder'
            );
        }

        $msg = "Due-soon reminders: {$sent} email(s) sent, {$failed} failed. " . count($dueSoonList) . " notifications logged.";
        return redirect()->to('/reminders')->with('success', $msg);
    }

    /**
     * Send a custom reminder email to a specific user or all students.
     */
    public function sendCustomReminder()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $userModel  = new NotificationModel();
        $email      = \Config\Services::email();
        $notifModel = new NotificationModel();
        $userMdl    = new UserModel();

        $subject    = $this->request->getPost('subject') ?: 'Library Reminder — University of Gujrat';
        $message    = $this->request->getPost('message') ?: 'Please return your borrowed books on time.';
        $targetId   = $this->request->getPost('user_id'); // 0 = all

        // Get target users
        if ($targetId && $targetId !== '0') {
            $users = [$userMdl->find($targetId)];
        } else {
            // All students + teachers
            $users = $userMdl->select('Users.id, Users.name, Users.email')
                             ->join('Roles', 'Roles.id = Users.role_id')
                             ->where("Roles.name != 'Admin'")
                             ->findAll();
        }

        $sent = 0; $failed = 0;
        foreach ($users as $user) {
            if (empty($user['email'])) continue;

            $body = $this->buildEmailTemplate(
                title:   $subject,
                name:    $user['name'],
                content: "<p>{$message}</p>",
                type:    'reminder'
            );

            $email->clear();
            $email->setFrom('library@lms.local', 'LMS Library — University of Gujrat');
            $email->setTo($user['email']);
            $email->setSubject($subject);
            $email->setMessage($body);

            if ($email->send()) {
                $sent++;
            } else {
                $failed++;
            }

            $notifModel->logNotification(
                userId:  $user['id'],
                message: "Custom reminder: \"{$subject}\"",
                type:    'reminder'
            );
        }

        $msg = "Custom reminder: {$sent} email(s) sent, {$failed} failed.";
        return redirect()->to('/reminders')->with('success', $msg);
    }

    /**
     * Build a nicely formatted HTML email body.
     */
    private function buildEmailTemplate(string $title, string $name, string $content, string $type): string
    {
        $accentColor = $type === 'overdue' ? '#ef233c' : '#4361ee';
        $icon        = $type === 'overdue' ? '⚠️' : '📚';

        return <<<HTML
        <!DOCTYPE html>
        <html>
        <head><meta charset="UTF-8"></head>
        <body style="margin:0;padding:0;background:#f8f9fc;font-family:Arial,sans-serif;">
            <div style="max-width:580px;margin:30px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <div style="background:{$accentColor};padding:30px 32px;color:#fff;text-align:center;">
                    <div style="font-size:2.5rem;">{$icon}</div>
                    <h2 style="margin:10px 0 0;font-size:1.4rem;">{$title}</h2>
                </div>
                <div style="padding:30px 32px;color:#333;">
                    <p style="margin-bottom:16px;">Dear <strong>{$name}</strong>,</p>
                    {$content}
                    <hr style="margin:24px 0;border:none;border-top:1px solid #eee;">
                    <p style="color:#888;font-size:0.85em;">This is an automated message from the Library Management System — University of Gujrat. Please do not reply to this email.</p>
                </div>
                <div style="background:#f8f9fc;padding:16px 32px;text-align:center;color:#aaa;font-size:0.8rem;">
                    © <?= date('Y') ?> Library Management System — University of Gujrat
                </div>
            </div>
        </body>
        </html>
        HTML;
    }
}
