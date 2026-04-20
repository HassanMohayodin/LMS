<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table = 'Books';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['title', 'author', 'isbn', 'course_code', 'degree_program', 'css', 'gat', 'status', 'added_at'];

    public function searchBooks($query = '', $filters = [])
    {
        $builder = $this->builder();
        
        if (!empty($query)) {
            $builder->groupStart()
                    ->like('title', $query)
                    ->orLike('author', $query)
                    ->orLike('isbn', $query)
                    ->groupEnd();
        }
        
        if (!empty($filters['course_code'])) {
            $builder->where('course_code', $filters['course_code']);
        }
        
        if (!empty($filters['degree_program'])) {
            $builder->where('degree_program', $filters['degree_program']);
        }
        
        if (!empty($filters['css'])) {
            $builder->where('css', 1);
        }
        
        if (!empty($filters['gat'])) {
            $builder->where('gat', 1);
        }
        
        return $builder->get()->getResultArray();
    }
}
