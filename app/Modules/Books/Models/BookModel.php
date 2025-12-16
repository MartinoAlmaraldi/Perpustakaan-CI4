<?php

namespace Modules\Books\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table            = 'books';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title', 'author', 'isbn', 'category', 'stock', 'description'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'title'    => 'required|max_length[255]',
        'author'   => 'required|max_length[255]',
        'isbn'     => 'required|is_unique[books.isbn]|max_length[20]',
        'category' => 'required|max_length[100]',
        'stock'    => 'required|integer|greater_than_equal_to[0]'
    ];

    protected $validationMessages = [
        'title' => [
            'required' => 'Judul buku harus diisi',
            'max_length' => 'Judul buku maksimal 255 karakter'
        ],
        'author' => [
            'required' => 'Penulis harus diisi',
            'max_length' => 'Nama penulis maksimal 255 karakter'
        ],
        'isbn' => [
            'required' => 'ISBN harus diisi',
            'is_unique' => 'ISBN sudah terdaftar',
            'max_length' => 'ISBN maksimal 20 karakter'
        ],
        'category' => [
            'required' => 'Kategori harus diisi',
            'max_length' => 'Kategori maksimal 100 karakter'
        ],
        'stock' => [
            'required' => 'Stok harus diisi',
            'integer' => 'Stok harus berupa angka',
            'greater_than_equal_to' => 'Stok tidak boleh kurang dari 0'
        ]
    ];

    /**
     * Get all available books (with stock > 0)
     */
    public function getAvailableBooks()
    {
        return $this->where('stock >', 0)->findAll();
    }

    /**
     * Get books with low stock (stock <= 2)
     */
    public function getLowStockBooks($threshold = 2)
    {
        return $this->where('stock <=', $threshold)->findAll();
    }

    /**
     * Get all unique categories
     */
    public function getCategories()
    {
        return $this->select('category')
                    ->distinct()
                    ->orderBy('category', 'ASC')
                    ->findAll();
    }

    /**
     * Search books by title, author, or ISBN
     */
    public function searchBooks($keyword)
    {
        return $this->groupStart()
                    ->like('title', $keyword)
                    ->orLike('author', $keyword)
                    ->orLike('isbn', $keyword)
                    ->groupEnd()
                    ->findAll();
    }

    /**
     * Get books by category
     */
    public function getBooksByCategory($category)
    {
        return $this->where('category', $category)->findAll();
    }

    /**
     * Update book stock
     */
    public function updateStock($bookId, $newStock)
    {
        return $this->update($bookId, ['stock' => $newStock]);
    }

    /**
     * Decrease book stock (for borrowing)
     */
    public function decreaseStock($bookId, $quantity = 1)
    {
        $book = $this->find($bookId);
        if ($book && $book['stock'] >= $quantity) {
            return $this->update($bookId, ['stock' => $book['stock'] - $quantity]);
        }
        return false;
    }

    /**
     * Increase book stock (for returning)
     */
    public function increaseStock($bookId, $quantity = 1)
    {
        $book = $this->find($bookId);
        if ($book) {
            return $this->update($bookId, ['stock' => $book['stock'] + $quantity]);
        }
        return false;
    }

    /**
     * Check if book is available for borrowing
     */
    public function isAvailable($bookId)
    {
        $book = $this->find($bookId);
        return $book && $book['stock'] > 0;
    }

    /**
     * Get book statistics
     */
    public function getBookStats()
    {
        $totalBooks = $this->countAllResults(false);
        $availableBooks = $this->where('stock >', 0)->countAllResults(false);
        $outOfStockBooks = $this->where('stock', 0)->countAllResults();
        $lowStockBooks = $this->where('stock <=', 2)->where('stock >', 0)->countAllResults();

        return [
            'total' => $totalBooks,
            'available' => $availableBooks,
            'out_of_stock' => $outOfStockBooks,
            'low_stock' => $lowStockBooks
        ];
    }

    /**
     * Get books with pagination and filters
     */
    public function getBooksWithFilters($search = null, $category = null, $perPage = 10)
    {
        $builder = $this;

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

        return $builder->orderBy('created_at', 'DESC')
                       ->paginate($perPage);
    }

    /**
     * Custom validation for update (exclude current record from unique check)
     */
    public function validateForUpdate($data, $id)
    {
        $rules = $this->validationRules;
        
        // Modify ISBN rule to exclude current record
        if (isset($data['isbn'])) {
            $rules['isbn'] = "required|is_unique[books.isbn,id,{$id}]|max_length[20]";
        }

        return $this->validate($data, $rules);
    }
}