<?php

namespace Modules\Dashboard\Controllers;

use App\Libraries\BaseController;
use Modules\Books\Models\BookModel;
use Modules\Transactions\Models\TransactionModel;
use Modules\Auth\Models\UserModel;

class DashboardController extends BaseController
{
    protected $bookModel;
    protected $transactionModel;
    protected $userModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
        $this->transactionModel = new TransactionModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // Statistik
        $totalBooks = $this->bookModel->countAllResults();
        $totalUsers = $this->userModel->countAllResults();
        $totalBorrowed = $this->transactionModel->where('status', 'borrowed')->countAllResults();
        $totalOverdue = $this->transactionModel->where('status', 'borrowed')
                                              ->where('due_date <', date('Y-m-d'))
                                              ->countAllResults();

        // Recent transactions
        $recentTransactions = $this->transactionModel->getTransactionsWithDetails();
        $recentTransactions = array_slice($recentTransactions, 0, 5);

        // Books with low stock
        $lowStockBooks = $this->bookModel->where('stock <=', 2)->findAll();

        $data = [
            'title' => 'Dashboard',
            'totalBooks' => $totalBooks,
            'totalUsers' => $totalUsers,
            'totalBorrowed' => $totalBorrowed,
            'totalOverdue' => $totalOverdue,
            'recentTransactions' => $recentTransactions,
            'lowStockBooks' => $lowStockBooks
        ];

        return $this->render('Modules\Dashboard\Views\index', $data);
    }
}