<?php

namespace Modules\Users\Controllers;

use App\Libraries\BaseController;
use Modules\Auth\Models\UserModel;

class UsersController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses ditolak. Hanya admin yang dapat mengelola user.');
            return redirect()->to(base_url('dashboard'));
        }

        $search = $this->request->getGet('search') ?? '';
        $role = $this->request->getGet('role') ?? '';

        $builder = $this->userModel;

        if (!empty($search)) {
            $builder = $builder->groupStart()
                ->like('username', $search)
                ->orLike('email', $search)
                ->groupEnd();
        }

        if (!empty($role)) {
            $builder = $builder->where('role', $role);
        }

        $users = $builder->orderBy('created_at', 'DESC')->findAll();

        $roles = ['admin', 'librarian', 'member'];

        $data = [
            'title' => 'Kelola User',
            'users' => $users,
            'roles' => $roles,
            'search' => $search,
            'role' => $role
        ];

        return $this->render('Modules\Users\Views\index', $data);
    }

    public function create()
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses ditolak. Hanya admin yang dapat mengelola user.');
            return redirect()->to(base_url('dashboard'));
        }

        if ($this->request->getMethod() === 'POST') {
            $username = trim($this->request->getPost('username'));
            $email = trim($this->request->getPost('email'));
            $password = $this->request->getPost('password');
            $confirmPassword = $this->request->getPost('confirm_password');
            $role = $this->request->getPost('role');

            // Validasi input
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
                ],
                'role' => [
                    'label' => 'Role',
                    'rules' => 'required|in_list[admin,librarian,member]'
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
                $userData = [
                    'username' => $username,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => $role,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                if ($this->userModel->save($userData)) {
                    session()->setFlashdata('success', 'User berhasil ditambahkan!');
                    return redirect()->to(base_url('users'));
                } else {
                    session()->setFlashdata('error', 'Terjadi kesalahan saat menyimpan data');
                    return redirect()->back()->withInput();
                }
            } catch (\Exception $e) {
                session()->setFlashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
                return redirect()->back()->withInput();
            }
        }

        $data = [
            'title' => 'Tambah User',
            'roles' => ['admin', 'librarian', 'member']
        ];

        return $this->render('Modules\Users\Views\create', $data);
    }

    public function edit($id)
    {
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses ditolak. Hanya admin yang dapat mengelola user.');
            return redirect()->to(base_url('dashboard'));
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'User tidak ditemukan');
            return redirect()->to(base_url('users'));
        }

        if ($user['id'] == session()->get('user_id')) {
            session()->setFlashdata('error', 'Anda tidak dapat mengedit akun Anda sendiri melalui halaman ini');
            return redirect()->to(base_url('users'));
        }

        if ($this->request->getMethod() === 'POST') {
            $username = trim($this->request->getPost('username'));
            $email = trim($this->request->getPost('email'));
            $password = $this->request->getPost('password');
            $confirmPassword = $this->request->getPost('confirm_password');
            $role = $this->request->getPost('role');

            $validation = \Config\Services::validation();

            $rules = [
                'username' => [
                    'label' => 'Username',
                    'rules' => 'required|min_length[3]|max_length[50]|alpha_numeric'
                ],
                'email' => [
                    'label' => 'Email',
                    'rules' => 'required|valid_email'
                ],
                'role' => [
                    'label' => 'Role',
                    'rules' => 'required|in_list[admin,librarian,member]'
                ]
            ];

            // Cek unique username (kecuali untuk user yang sedang diedit)
            if (trim($username) != trim($user['username'])) {
                $rules['username']['rules'] .= '|is_unique[users.username]';
            }

            // Cek unique email (kecuali untuk user yang sedang diedit)
            if (trim(strtolower($email)) != trim(strtolower($user['email']))) {
                $rules['email']['rules'] .= '|is_unique[users.email]';
            }

            // Jika password diisi, validasi password
            if (!empty($password)) {
                $rules['password'] = [
                    'label' => 'Password',
                    'rules' => 'min_length[6]'
                ];
                $rules['confirm_password'] = [
                    'label' => 'Konfirmasi Password',
                    'rules' => 'matches[password]'
                ];
            }

            $validation->setRules($rules);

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
                // Update user data
                $userData = [
                    'username' => $username,
                    'email' => $email,
                    'role' => $role,
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                // Jika password diisi, update password
                if (!empty($password)) {
                    $userData['password'] = password_hash($password, PASSWORD_DEFAULT);
                }

                // Debug: Log data yang akan diupdate
                log_message('debug', 'Updating user ID ' . $id . ' with data: ' . json_encode($userData));

                $result = $this->userModel->update($id, $userData);

                if ($result !== false) {
                    session()->setFlashdata('success', 'User berhasil diupdate!');
                    return redirect()->to(base_url('users'));
                } else {
                    // Log error dari model
                    $modelErrors = $this->userModel->errors();
                    log_message('error', 'Model errors: ' . json_encode($modelErrors));

                    session()->setFlashdata('error', 'Terjadi kesalahan saat mengupdate data: ' . implode(', ', $modelErrors));
                    return redirect()->back()->withInput();
                }
            } catch (\Exception $e) {
                log_message('error', 'Exception in edit user: ' . $e->getMessage());
                session()->setFlashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
                return redirect()->back()->withInput();
            }
        }

        $data = [
            'title' => 'Edit User',
            'user' => $user,
            'roles' => ['admin', 'librarian', 'member']
        ];

        return $this->render('Modules\Users\Views\edit', $data);
    }

    public function delete($id)
    {
        // Cek apakah user adalah admin
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses ditolak. Hanya admin yang dapat mengelola user.');
            return redirect()->to(base_url('dashboard'));
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'User tidak ditemukan');
            return redirect()->to(base_url('users'));
        }

        // Tidak bisa hapus user yang sedang login
        if ($user['id'] == session()->get('user_id')) {
            session()->setFlashdata('error', 'Anda tidak dapat menghapus akun Anda sendiri');
            return redirect()->to(base_url('users'));
        }

        if ($this->request->getMethod() === 'POST') {
            try {
                if ($this->userModel->delete($id)) {
                    session()->setFlashdata('success', 'User berhasil dihapus!');
                } else {
                    session()->setFlashdata('error', 'Terjadi kesalahan saat menghapus user');
                }
            } catch (\Exception $e) {
                session()->setFlashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        return redirect()->to(base_url('users'));
    }

    public function resetPassword($id)
    {
        // Cek apakah user adalah admin
        if (session()->get('role') !== 'admin') {
            session()->setFlashdata('error', 'Akses ditolak. Hanya admin yang dapat mengelola user.');
            return redirect()->to(base_url('dashboard'));
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'User tidak ditemukan');
            return redirect()->to(base_url('users'));
        }

        // Tidak bisa reset password user yang sedang login
        if ($user['id'] == session()->get('user_id')) {
            session()->setFlashdata('error', 'Anda tidak dapat mereset password akun Anda sendiri melalui halaman ini');
            return redirect()->to(base_url('users'));
        }

        if ($this->request->getMethod() === 'POST') {
            try {
                // Generate password default berdasarkan role
                $defaultPassword = '';
                switch ($user['role']) {
                    case 'admin':
                        $defaultPassword = 'admin123';
                        break;
                    case 'librarian':
                        $defaultPassword = 'librarian123';
                        break;
                    case 'member':
                        $defaultPassword = 'member123';
                        break;
                    default:
                        $defaultPassword = 'password123';
                }

                $userData = [
                    'password' => password_hash($defaultPassword, PASSWORD_DEFAULT),
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                if ($this->userModel->update($id, $userData)) {
                    session()->setFlashdata(
                        'success',
                        "Password user {$user['username']} berhasil direset ke: {$defaultPassword}"
                    );
                } else {
                    session()->setFlashdata('error', 'Terjadi kesalahan saat mereset password');
                }
            } catch (\Exception $e) {
                session()->setFlashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        return redirect()->to(base_url('users'));
    }
}
