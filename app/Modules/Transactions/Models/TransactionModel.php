<?php

namespace Modules\Transactions\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'book_id', 'borrow_date', 'due_date', 
        'return_date', 'status', 'fine_amount', 'notes'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getTransactionsWithDetails()
    {
        return $this->select('transactions.*, users.username, books.title, books.author')
                    ->join('users', 'users.id = transactions.user_id')
                    ->join('books', 'books.id = transactions.book_id')
                    ->orderBy('transactions.created_at', 'DESC')
                    ->findAll();
    }

    public function getBorrowedBooks($userId = null)
    {
        $builder = $this->select('transactions.*, books.title, books.author')
                        ->join('books', 'books.id = transactions.book_id')
                        ->where('transactions.status', 'borrowed');
        
        if ($userId) {
            $builder->where('transactions.user_id', $userId);
        }
        
        return $builder->findAll();
    }

    public function getOverdueBooks()
    {
        return $this->select('transactions.*, users.username, books.title, books.author')
                    ->join('users', 'users.id = transactions.user_id')
                    ->join('books', 'books.id = transactions.book_id')
                    ->where('transactions.status', 'borrowed')
                    ->where('transactions.due_date <', date('Y-m-d'))
                    ->findAll();
    }
}