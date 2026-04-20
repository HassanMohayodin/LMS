<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\IssueRequestModel;

class BookCatalog extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $bookModel = new BookModel();
        $userId    = session()->get('id');
        $reqModel  = new IssueRequestModel();

        $query   = $this->request->getVar('query') ?? '';
        $filters = [
            'course_code'    => $this->request->getVar('course_code'),
            'degree_program' => $this->request->getVar('degree_program'),
            'css'            => $this->request->getVar('css'),
            'gat'            => $this->request->getVar('gat'),
        ];

        $books      = $bookModel->searchBooks($query, $filters);
        $requestMap = $reqModel->getUserRequestMap($userId);

        $data = [
            'title'        => 'Book Catalog - LMS',
            'books'        => $books,
            'search_query' => $query,
            'filters'      => $filters,
            'requestMap'   => $requestMap,
        ];

        echo view('templates/header', $data);
        echo view('catalog/list', $data);
        echo view('templates/footer');
    }

    public function details(int $id)
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/login');

        $bookModel = new BookModel();
        $book      = $bookModel->find($id);
        $userId    = session()->get('id');
        $reqModel  = new IssueRequestModel();

        if (!$book) return redirect()->to('/catalog');

        $data = [
            'title'      => $book['title'] . ' - LMS',
            'book'       => $book,
            'reqType'    => $reqModel->getUserRequestMap($userId)[$id] ?? null,
        ];

        echo view('templates/header', $data);
        echo view('catalog/details', $data);
        echo view('templates/footer');
    }
}
