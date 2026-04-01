<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="<?= BASE_URL ?>">HDT</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= !isset($_GET['act']) || $_GET['act'] == '/' ? 'active fw-bold' : '' ?>" 
                       href="<?= BASE_URL ?>">Trang chủ</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-dark" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            Chào, <strong><?= htmlspecialchars($_SESSION['user']['full_name'] ?? $_SESSION['user']['name']) ?></strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user-circle me-2"></i>Tài khoản</a></li>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <li><a class="dropdown-item text-danger" href="?act=admin-categories"><i class="fas fa-user-shield me-2"></i>Quản trị</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="?act=logout" onclick="return confirm('Bạn có muốn đăng xuất?')">
                                    <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= isset($_GET['act']) && $_GET['act'] == 'login' ? 'active fw-bold' : '' ?>" 
                           href="?act=login">Đăng nhập</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isset($_GET['act']) && $_GET['act'] == 'register' ? 'active fw-bold' : '' ?>" 
                           href="?act=register">Đăng ký</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>