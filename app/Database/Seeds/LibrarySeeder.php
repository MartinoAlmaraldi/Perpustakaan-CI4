<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LibrarySeeder extends Seeder
{
    public function run()
    {
        // Insert Admin User
        $this->db->table('users')->insert([
            'username' => 'admin',
            'email' => 'admin@perpustakaan.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // Insert Regular Users
        $users = [
            ['username' => 'john_doe', 'email' => 'john@email.com', 'password' => password_hash('user123', PASSWORD_DEFAULT), 'role' => 'user'],
            ['username' => 'jane_smith', 'email' => 'jane@email.com', 'password' => password_hash('user123', PASSWORD_DEFAULT), 'role' => 'user'],
            ['username' => 'bob_wilson', 'email' => 'bob@email.com', 'password' => password_hash('user123', PASSWORD_DEFAULT), 'role' => 'user'],
        ];

        foreach ($users as $user) {
            $user['created_at'] = date('Y-m-d H:i:s');
            $user['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('users')->insert($user);
        }

        // Insert Books
        $books = [
            ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'isbn' => '978-0123456789', 'category' => 'Novel', 'stock' => 5, 'description' => 'Novel tentang kehidupan anak-anak di Belitung'],
            ['title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'isbn' => '978-0123456790', 'category' => 'Sejarah', 'stock' => 3, 'description' => 'Novel sejarah Indonesia'],
            ['title' => 'Filosofi Teras', 'author' => 'Henry Manampiring', 'isbn' => '978-0123456791', 'category' => 'Self Help', 'stock' => 7, 'description' => 'Buku tentang filosofi stoikisme'],
            ['title' => 'Atomic Habits', 'author' => 'James Clear', 'isbn' => '978-0123456792', 'category' => 'Self Help', 'stock' => 4, 'description' => 'Panduan membangun kebiasaan baik'],
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'isbn' => '978-0123456793', 'category' => 'Programming', 'stock' => 2, 'description' => 'Panduan menulis kode yang bersih'],
        ];

        foreach ($books as $book) {
            $book['created_at'] = date('Y-m-d H:i:s');
            $book['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('books')->insert($book);
        }
    }
}