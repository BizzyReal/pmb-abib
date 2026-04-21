<main class="main-content">
    <nav class="topbar navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid">
            <button class="sidebar-toggle btn btn-light d-lg-none me-2" type="button">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="navbar-brand">
                <h1 class="h4 mb-0"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
                <?php if(isset($page_subtitle)): ?>
                <p class="text-muted mb-0 small"><?php echo $page_subtitle; ?></p>
                <?php endif; ?>
            </div>
            
            <div class="navbar-nav ms-auto align-items-center">
                <div class="nav-item dropdown me-3">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
        <i class="fas fa-bell"></i>
        <?php
        // Pastikan variabel ada, jika tidak set ke 0
        $pending = isset($pending) ? $pending : 0;
        $pending_du = isset($pending_du) ? $pending_du : 0;
        $total_notif = $pending + $pending_du;
        
        if($total_notif > 0): ?>
        <span class="badge bg-danger"><?php echo $total_notif; ?></span>
        <?php endif; ?>
    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <h6 class="dropdown-header">Notifikasi</h6>
                        <?php if($pending > 0): ?>
                        <a class="dropdown-item" href="verifikasi_camaba.php">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-user-check text-success"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="mb-0"><?php echo $pending; ?> pendaftar perlu diverifikasi</p>
                                    <small class="text-muted">Baru saja</small>
                                </div>
                            </div>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="nav-item">
                    <a href="profile.php" class="nav-link">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm bg-primary me-2">
                                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                            </div>
                            <div class="d-none d-md-block">
                                <span class="fw-medium"><?php echo $_SESSION['username']; ?></span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </nav>