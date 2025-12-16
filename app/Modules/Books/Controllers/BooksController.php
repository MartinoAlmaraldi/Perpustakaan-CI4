<?php

namespace Modules\Books\Controllers;

use App\Libraries\BaseController;
use Modules\Books\Models\BookModel;

class BooksController extends BaseController
{
    protected $bookModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $category = $this->request->getGet('category');

        $builder = $this->bookModel;

        if ($search) {
            $builder = $builder->groupStart()
                ->like('title', $search)
                ->orLike('author', $search)
                ->orLike('isbn', $search)
                ->groupEnd();
        }

        if ($category) {
            $builder = $builder->where('category', $category);
        }

        $books = $builder->findAll();
        $categories = $this->bookModel->select('category')
            ->distinct()
            ->findAll();

        // Get current user role
        $currentUserRole = session()->get('role');

        $data = [
            'books' => $books,
            'categories' => array_column($categories, 'category'),
            'search' => $search,
            'category' => $category,
            'title' => 'Daftar Buku',
            'isAdmin' => $currentUserRole === 'admin'
        ];

        return $this->render('Modules\Books\Views\index', $data);
    }

    public function create()
    {
        // Check if user is admin
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Anda tidak memiliki akses untuk menambah buku');
            return redirect()->to(base_url('books'));
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'title' => 'required',
                'author' => 'required',
                'isbn' => 'required|is_unique[books.isbn]',
                'category' => 'required',
                'stock' => 'required|numeric'
            ];

            if ($this->validate($rules)) {
                $this->bookModel->save([
                    'title' => $this->request->getPost('title'),
                    'author' => $this->request->getPost('author'),
                    'isbn' => $this->request->getPost('isbn'),
                    'category' => $this->request->getPost('category'),
                    'stock' => $this->request->getPost('stock'),
                    'description' => $this->request->getPost('description')
                ]);

                session()->setFlashdata('success', 'Buku berhasil ditambahkan');
                return redirect()->to(base_url('books'));
            }
        }

        $data = ['title' => 'Tambah Buku'];
        return $this->render('Modules\Books\Views\create', $data);
    }

    public function edit($id)
    {
        // Check if user is admin
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Anda tidak memiliki akses untuk mengedit buku');
            return redirect()->to(base_url('books'));
        }

        $book = $this->bookModel->find($id);

        if (!$book) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Buku tidak ditemukan');
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'title' => 'required',
                'author' => 'required',
                'isbn' => "required|is_unique[books.isbn,id,{$id}]",
                'category' => 'required',
                'stock' => 'required|numeric'
            ];

            if ($this->validate($rules)) {
                $this->bookModel->update($id, [
                    'title' => $this->request->getPost('title'),
                    'author' => $this->request->getPost('author'),
                    'isbn' => $this->request->getPost('isbn'),
                    'category' => $this->request->getPost('category'),
                    'stock' => $this->request->getPost('stock'),
                    'description' => $this->request->getPost('description')
                ]);

                session()->setFlashdata('success', 'Buku berhasil diupdate');
                return redirect()->to(base_url('books'));
            }
        }

        $data = [
            'book' => $book,
            'title' => 'Edit Buku'
        ];
        return $this->render('Modules\Books\Views\edit', $data);
    }

    public function delete($id)
    {
        // Check if user is admin
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Anda tidak memiliki akses untuk menghapus buku');
            return redirect()->to(base_url('books'));
        }

        $this->bookModel->delete($id);
        session()->setFlashdata('success', 'Buku berhasil dihapus');
        return redirect()->to(base_url('books'));
    }
}