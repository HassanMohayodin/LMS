<?php

namespace App\Models;

use CodeIgniter\Model;

class BookSuggestionModel extends Model
{
    protected $table      = 'BookSuggestions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['semester', 'course_code', 'title', 'author', 'created_at'];

    /**
     * Get all suggestions for a given semester.
     */
    public function getSuggestionsBySemester(int $semester): array
    {
        return $this->where('semester', $semester)
                    ->orderBy('course_code', 'ASC')
                    ->findAll();
    }

    /**
     * Get a count of suggestions per semester for display.
     */
    public function getSemesterCounts(): array
    {
        $db = \Config\Database::connect();
        $query = $db->query(
            'SELECT semester, COUNT(*) AS total FROM BookSuggestions GROUP BY semester ORDER BY semester ASC'
        );
        $rows   = $query->getResultArray();
        $counts = [];
        foreach ($rows as $row) {
            $counts[(int)$row['semester']] = (int)$row['total'];
        }
        return $counts;
    }
}
