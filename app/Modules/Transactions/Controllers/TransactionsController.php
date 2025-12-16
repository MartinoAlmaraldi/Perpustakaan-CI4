<?php

namespace Modules\Transactions\Controllers;

use App\Libraries\BaseController;
use Modules\Transactions\Models\TransactionModel;
use Modules\Books\Models\BookModel;
use Modules\Auth\Models\UserModel;
// Add proper TCPDF import


class TransactionsController extends BaseController
{
    protected $transactionModel;
    protected $bookModel;
    protected $userModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->bookModel = new BookModel();
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');

        $builder = $this->transactionModel->select('transactions.*, users.username, books.title, books.author')
            ->join('users', 'users.id = transactions.user_id')
            ->join('books', 'books.id = transactions.book_id');

        if ($search) {
            $builder->groupStart()
                ->like('books.title', $search)
                ->orLike('books.author', $search)
                ->orLike('users.username', $search)
                ->groupEnd();
        }

        if ($status) {
            $builder->where('transactions.status', $status);
        }

        $transactions = $builder->orderBy('transactions.created_at', 'DESC')->findAll();

        $data = [
            'transactions' => $transactions,
            'search' => $search,
            'status' => $status,
            'title' => 'Transaksi Perpustakaan'
        ];

        return $this->render('Modules\Transactions\Views\index', $data);
    }

    public function borrow()
    {
        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'user_id' => 'required',
                'book_id' => 'required',
                'due_date' => 'required'
            ];

            if ($this->validate($rules)) {
                $bookId = $this->request->getPost('book_id');
                $book = $this->bookModel->find($bookId);

                if ($book['stock'] > 0) {
                    // Kurangi stok buku
                    $this->bookModel->update($bookId, ['stock' => $book['stock'] - 1]);

                    // Tambah transaksi
                    $this->transactionModel->save([
                        'user_id' => $this->request->getPost('user_id'),
                        'book_id' => $bookId,
                        'borrow_date' => date('Y-m-d'),
                        'due_date' => $this->request->getPost('due_date'),
                        'status' => 'borrowed',
                        'notes' => $this->request->getPost('notes')
                    ]);

                    session()->setFlashdata('success', 'Buku berhasil dipinjam');
                    return redirect()->to(base_url('transactions'));
                } else {
                    session()->setFlashdata('error', 'Stok buku tidak tersedia');
                }
            }
        }

        $data = [
            'books' => $this->bookModel->where('stock >', 0)->findAll(),
            'users' => $this->userModel->findAll(),
            'title' => 'Peminjaman Buku'
        ];

        return $this->render('Modules\Transactions\Views\borrow', $data);
    }

    public function return($id)
    {
        $transaction = $this->transactionModel->find($id);

        if (!$transaction || $transaction['status'] !== 'borrowed') {
            session()->setFlashdata('error', 'Transaksi tidak valid');
            return redirect()->to(base_url('transactions'));
        }

        if ($this->request->getMethod() === 'POST') {
            $returnDate = date('Y-m-d');
            $fine = 0;

            // Hitung denda jika terlambat
            if ($returnDate > $transaction['due_date']) {
                $lateDays = (strtotime($returnDate) - strtotime($transaction['due_date'])) / (60 * 60 * 24);
                $fine = $lateDays * 1000; // Denda 1000 per hari
            }

            // Update transaksi
            $this->transactionModel->update($id, [
                'return_date' => $returnDate,
                'status' => 'returned',
                'fine_amount' => $fine,
                'notes' => $this->request->getPost('notes')
            ]);

            // Tambah stok buku
            $book = $this->bookModel->find($transaction['book_id']);
            $this->bookModel->update($transaction['book_id'], ['stock' => $book['stock'] + 1]);

            session()->setFlashdata('success', 'Buku berhasil dikembalikan' . ($fine > 0 ? ' dengan denda Rp ' . number_format($fine) : ''));
            return redirect()->to(base_url('transactions'));
        }

        $data = [
            'transaction' => $this->transactionModel->select('transactions.*, users.username, books.title, books.author')
                ->join('users', 'users.id = transactions.user_id')
                ->join('books', 'books.id = transactions.book_id')
                ->find($id),
            'title' => 'Pengembalian Buku'
        ];

        return $this->render('Modules\Transactions\Views\return', $data);
    }
}