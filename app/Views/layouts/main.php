<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>Sistem Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            background: #343a40;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar .nav-link {
            color: #fff;
            padding: 10px 20px;
            border-radius: 0;
            margin: 2px 0;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #495057;
            color: #fff;
        }

        .sidebar .nav-link.logout {
            color: #dc3545;
            border-top: 1px solid #495057;
            margin-top: auto;
        }

        .sidebar .nav-link.logout:hover {
            background: #dc3545;
            color: #fff;
        }

        .sidebar-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: bold;
        }

        .user-info {
            background: #495057;
            padding: 10px 20px;
            margin: 10px 0;
            border-radius: 5px;
            color: #fff;
            font-size: 0.85rem;
        }

        .user-info .user-name {
            font-weight: bold;
            color: #17a2b8;
        }

        .user-info .user-role {
            color: #6c757d;
            text-transform: uppercase;
            font-size: 0.75rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-content">
            <div class="px-3">
                <a class="navbar-brand d-block text-center py-3" href="<?= base_url() ?>">
                    <i class="fas fa-book"></i> Perpustakaan
                </a>

                <!-- User Info -->
                <?php if (session()->get('logged_in')): ?>
                    <div class="user-info">
                        <div class="user-name">
                            <i class="fas fa-user"></i> <?= session()->get('username') ?>
                        </div>
                        <div class="user-role"><?= session()->get('role') ?></div>
                    </div>
                <?php endif; ?>

                <hr class="text-light">
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?= uri_string() == 'dashboard' || uri_string() == '' ? 'active' : '' ?>"
                            href="<?= base_url('dashboard') ?>">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(uri_string(), 'books') === 0 ? 'active' : '' ?>"
                            href="<?= base_url('books') ?>">
                            <i class="fas fa-book"></i> Daftar Buku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(uri_string(), 'transactions') === 0 ? 'active' : '' ?>"
                            href="<?= base_url('transactions') ?>">
                            <i class="fas fa-exchange-alt"></i> Transaksi
                        </a>
                    </li>

                    <?php if (session()->get('role') === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'users') === 0 ? 'active' : '' ?>"
                                href="<?= base_url('users') ?>">
                                <i class="fas fa-users-cog"></i> Kelola User
                            </a>
                        </li>

                        <!-- <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('auth/test-db') ?>">
                            <i class="fas fa-database"></i> Test Database
                        </a> -->
                    </li>
                    <?php endif; ?>
                    
                </ul>
            </div>

            <!-- Logout Button -->
            <?php if (session()->get('logged_in')): ?>
                <div class="px-3">
                    <a class="nav-link logout" href="<?= base_url('auth/logout') ?>"
                        onclick="return confirm('Apakah Anda yakin ingin logout?')">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation for Mobile -->
        <div class="d-md-none mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <button class="btn btn-dark" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>

                <?php if (session()->get('logged_in')): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user"></i> <?= session()->get('username') ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text"><small>Role: <?= session()->get('role') ?></small></span></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"
                                    onclick="return confirm('Apakah Anda yakin ingin logout?')">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="<?= base_url('dashboard') ?>">Dashboard</a>
                </li>
                <?php
                $segments = explode('/', trim(uri_string(), '/'));
                $url = '';
                foreach ($segments as $segment):
                    if (empty($segment)) continue;
                    $url .= '/' . $segment;
                    $isLast = ($segment === end($segments));
                ?>
                    <li class="breadcrumb-item <?= $isLast ? 'active' : '' ?>">
                        <?php if (!$isLast): ?>
                            <a href="<?= base_url($url) ?>"><?= ucfirst($segment) ?></a>
                        <?php else: ?>
                            <?= ucfirst($segment) ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <!-- Page Content -->
        <?= $this->renderSection('content') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = event.target.closest('[onclick="toggleSidebar()"]');
            const dropdown = event.target.closest('.dropdown');

            if (window.innerWidth <= 768 && !sidebar.contains(event.target) && !toggle && !dropdown) {
                sidebar.classList.remove('show');
            }
        });

        // Auto-hide flash messages
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                if (alert.classList.contains('alert-dismissible')) {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }
            });
        }, 5000);
    </script>
</body>

</html>