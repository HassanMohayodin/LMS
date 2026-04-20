<?php

namespace App\Libraries;

class EmailService
{
    public function sendNotification($to, $subject, $messageContent)
    {
        $email = \Config\Services::email();
        $email->setTo($to);
        $email->setFrom('system@lms.local', 'LMS Notifications');
        $email->setSubject($subject);
        $email->setMessage($messageContent);
        
        if ($email->send()) {
            log_message('info', "Email successfully sent to {$to}: {$subject}");
            return true;
        } else {
            log_message('error', "Email sending failed to {$to}: " . $email->printDebugger(['headers']));
            return false;
        }
    }

    public function sendOverdueNotice($to, $bookTitle, $dueDate)
    {
        $subject = 'Overdue Book Notice - LMS';
        $message = "<h3>Notice: Book Overdue</h3><p>Your library book '{$bookTitle}' was due on {$dueDate}. Please return it immediately to avoid further fines.</p>";
        $this->sendNotification($to, $subject, $message);
    }
}
