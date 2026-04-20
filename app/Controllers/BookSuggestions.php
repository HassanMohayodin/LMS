<?php

namespace App\Controllers;

use App\Models\BookSuggestionModel;

class BookSuggestions extends BaseController
{
    public function index()
    {
        return $this->bySemester(1);
    }

    public function bySemester(int $semester = 1)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Clamp semester between 1 and 8
        $semester = max(1, min(8, (int) $semester));

        $model = new BookSuggestionModel();

        $data = [
            'title'       => 'Book Suggestions - LMS',
            'suggestions' => $model->getSuggestionsBySemester($semester),
            'counts'      => $model->getSemesterCounts(),
            'activeSem'   => $semester,
        ];

        echo view('templates/header', $data);
        echo view('suggestions/index', $data);
        echo view('templates/footer');
    }
}
