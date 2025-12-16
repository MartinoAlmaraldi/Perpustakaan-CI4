<?php

namespace Modules\Auth\Controllers;

use App\Libraries\BaseController;
use Modules\Auth\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to(base_url('dashboard'));
        }

        if ($this->request->getMethod() === 'POST') {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            if (!$username || !$password) {
                session()->setFlashdata('error', 'Username dan password harus diisi');
                return redirect()->back();
            }

            $user = $this->userModel->where('username', $username)
                                   ->orWhere('email', $username)
                                   ->first();

            if ($user) {
                $passwordValid = false;
                
                if (strpos($user['password'], '$2y$') === 0) {
                    $passwordValid = password_verify($password, $user['password']);
                } else {
                    $passwordValid = ($password === $user['password']);
                    
                    if ($passwordValid) {
                        $this->userModel->update($user['id'], [
                            'password' => password_hash($password, PASSWORD_DEFAULT)
                        ]);
                    }
                }

                if ($passwordValid) {
                    session()->set([
                        'user_id' => $user['id'],
                        'username' => $user['username'],
                        'email' => $user['email'],
                        'role' => $user['role'],
                        'logged_in' => true
                    ]);

                    session()->setFlashdata('success', 'Login berhasil! Selamat datang, ' . $user['username']);
                    return redirect()->to(base_url('dashboard'));
                } else {
                    session()->setFlashdata('error', 'Username atau password salah');
                    return redirect()->back();
                }
            } else {
                session()->setFlashdata('error', 'Username atau password salah');
                return redirect()->back();
            }
        }

        return $this->render('Modules\Auth\Views\login');
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to(base_url('dashboard'));
        }

        if ($this->request->getMethod() === 'POST') {
            $username = $this->request->getPost('username');
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');
            $confirmPassword = $this->request->getPost('confirm_password');

            $validation = \Config\Services::validation();
            
            $validation->setRules([
                'username' => [
                    'label' => 'Username',
                    'rules' => 'required|min_length[3]|max_length[50]|alpha_numeric|is_unique[users.username]'
                ],
                'email' => [
                    'label' => 'Email',
                    'rules' => 'required|valid_email|is_unique[users.email]'
                ],
                'password' => [
                    'label' => 'Password',
                    'rules' => 'required|min_length[6]'
                ],
                'confirm_password' => [
                    'label' => 'Konfirmasi Password',
                    'rules' => 'required|matches[password]'
                ]
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                $errors = $validation->getErrors();
                $errorMessage = '';
                foreach ($errors as $error) {
                    $errorMessage .= $error . '<br>';
                }
                session()->setFlashdata('error', $errorMessage);
                return redirect()->back()->withInput();
            }

            try {
                // Simpan user baru
                $userData = [
                    'username' => $username,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => 'member' // Default role untuk registrasi public
                ];

                if ($this->userModel->save($userData)) {
                    session()->setFlashdata('success', 
                        'Registrasi berhasil! Silakan login dengan akun yang telah dibuat.');
                    return redirect()->to(base_url('auth/login'));
                } else {
                    session()->setFlashdata('error', 'Terjadi kesalahan saat menyimpan data');
                    return redirect()->back()->withInput();
                }

            } catch (\Exception $e) {
                session()->setFlashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
                return redirect()->back()->withInput();
            }
        }

        // Tampilkan halaman register
        return $this->render('Modules\Auth\Views\register');
    }

    public function logout()
    {
        // Hapus semua session
        session()->destroy();
        session()->setFlashdata('success', 'Anda telah berhasil logout');
        return redirect()->to(base_url('auth/login'));
    }

    /**
     * Method untuk testing koneksi database dan user dummy
     */
    public function testDb()
    {
        try {
            // Test koneksi database
            $db = \Config\Database::connect();
            $query = $db->query('SELECT 1');
            echo "Database connection: OK<br>";

            // Cek tabel users
            if ($db->tableExists('users')) {
                echo "Table 'users' exists<br>";
                
                // Cek data users
                $users = $this->userModel->findAll();
                echo "Total users: " . count($users) . "<br>";
                
                // Reset password untuk user yang sudah ada jika diperlukan
                echo "<h3>Updating demo passwords...</h3>";
                
                // Update password admin jika ada
                $admin = $this->userModel->where('username', 'admin')->first();
                if ($admin) {
                    $this->userModel->update($admin['id'], [
                        'password' => password_hash('admin123', PASSWORD_DEFAULT)
                    ]);
                    echo "Admin password updated to: admin123<br>";
                } else {
                    // Buat admin baru
                    $this->userModel->save([
                        'username' => 'admin',
                        'email' => 'admin@perpustakaan.com',
                        'password' => password_hash('admin123', PASSWORD_DEFAULT),
                        'role' => 'admin'
                    ]);
                    echo "Admin user created!<br>";
                }
                
                // Update password librarian jika ada
                $librarian = $this->userModel->where('username', 'librarian')->first();
                if ($librarian) {
                    $this->userModel->update($librarian['id'], [
                        'password' => password_hash('librarian123', PASSWORD_DEFAULT)
                    ]);
                    echo "Librarian password updated to: librarian123<br>";
                } else {
                    // Buat librarian baru
                    $this->userModel->save([
                        'username' => 'librarian',
                        'email' => 'librarian@perpustakaan.com',
                        'password' => password_hash('librarian123', PASSWORD_DEFAULT),
                        'role' => 'librarian'
                    ]);
                    echo "Librarian user created!<br>";
                }
                
                // Update password member1 jika ada
                $member1 = $this->userModel->where('username', 'member1')->first();
                if ($member1) {
                    $this->userModel->update($member1['id'], [
                        'password' => password_hash('member123', PASSWORD_DEFAULT)
                    ]);
                    echo "Member1 password updated to: member123<br>";
                }
                
                // Tampilkan daftar users
                $users = $this->userModel->findAll();
                echo "<h3>Users List:</h3>";
                echo "<table border='1' cellpadding='5'>";
                echo "<tr><th>Username</th><th>Email</th><th>Role</th><th>Demo Password</th></tr>";
                foreach ($users as $user) {
                    $demoPassword = '';
                    switch ($user['username']) {
                        case 'admin':
                            $demoPassword = 'admin123';
                            break;
                        case 'librarian':
                            $demoPassword = 'librarian123';
                            break;
                        case 'member1':
                        case 'member2':
                            $demoPassword = 'member123';
                            break;
                    }
                    echo "<tr>";
                    echo "<td>{$user['username']}</td>";
                    echo "<td>{$user['email']}</td>";
                    echo "<td>{$user['role']}</td>";
                    echo "<td>{$demoPassword}</td>";
                    echo "</tr>";
                }
                echo "</table>";
                
            } else {
                echo "Table 'users' does not exist. Please run migration first.<br>";
            }
            
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    /**
     * Method untuk reset semua password ke default
     */
    public function resetPasswords()
    {
        try {
            $users = $this->userModel->findAll();
            
            foreach ($users as $user) {
                $newPassword = '';
                switch ($user['username']) {
                    case 'admin':
                        $newPassword = 'admin123';
                        break;
                    case 'librarian':
                        $newPassword = 'librarian123';
                        break;
                    case 'member1':
                    case 'member2':
                        $newPassword = 'member123';
                        break;
                    default:
                        $newPassword = 'default123';
                }
                
                $this->userModel->update($user['id'], [
                    'password' => password_hash($newPassword, PASSWORD_DEFAULT)
                ]);
            }
            
            echo "All passwords have been reset!<br>";
            echo "Login credentials:<br>";
            echo "- admin / admin123<br>";
            echo "- librarian / librarian123<br>";
            echo "- member1 / member123<br>";
            echo "- member2 / member123<br>";
            
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    /**
     * Method untuk cek apakah user sudah login
     */
    public function isLoggedIn()
    {
        return session()->get('logged_in') === true;
    }

    /**
     * Method untuk mendapatkan data user yang sedang login
     */
    public function getCurrentUser()
    {
        if ($this->isLoggedIn()) {
            return [
                'id' => session()->get('user_id'),
                'username' => session()->get('username'),
                'email' => session()->get('email'),
                'role' => session()->get('role')
            ];
        }
        return null;
    }
}