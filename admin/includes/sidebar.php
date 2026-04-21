<aside class="sidebar" id="sidebar">
    <div class="sidebar-header bg-primary text-white">
        <h4 class="mb-1"><i class="fas fa-university me-2"></i> PMB Admin</h4>
        <small class="opacity-75">Administrator Panel</small>
    </div>
    
    <div class="sidebar-nav">
        <a href="dashboard.php" class="nav-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="data_camaba.php" class="nav-item <?php echo $current_page == 'data_camaba.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Data Calon Maba</span>
        </a>
        
        <a href="verifikasi_camaba.php" class="nav-item <?php echo $current_page == 'verifikasi_camaba.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-check"></i>
            <span>Verifikasi Camaba</span>
            <?php
            $notif = getNotifications($conn);
            if($notif['pending_verifikasi'] > 0): ?>
            <span class="badge bg-danger float-end"><?php echo $notif['pending_verifikasi']; ?></span>
            <?php endif; ?>
        </a>
        
        <a href="jurusan.php" class="nav-item <?php echo $current_page == 'jurusan.php' ? 'active' : ''; ?>">
            <i class="fas fa-graduation-cap"></i>
            <span>Kelola Jurusan</span>
        </a>
        
        <a href="mapel.php" class="nav-item <?php echo $current_page == 'mapel.php' ? 'active' : ''; ?>">
            <i class="fas fa-book"></i>
            <span>Kelola Mapel</span>
        </a>
        
        <a href="soal_ujian.php" class="nav-item <?php echo $current_page == 'soal_ujian.php' ? 'active' : ''; ?>">
            <i class="fas fa-question-circle"></i>
            <span>Kelola Soal</span>
        </a>
        
        <a href="hasil_ujian.php" class="nav-item <?php echo $current_page == 'hasil_ujian.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-bar"></i>
            <span>Hasil Ujian</span>
        </a>
        
        <a href="daftar_ulang.php" class="nav-item <?php echo $current_page == 'daftar_ulang.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-graduate"></i>
            <span>Daftar Ulang</span>
            <?php
            if($notif['pending_daftar_ulang'] > 0): ?>
            <span class="badge bg-warning float-end"><?php echo $notif['pending_daftar_ulang']; ?></span>
            <?php endif; ?>
        </a>
        
        <div class="sidebar-divider"></div>
        
        <a href="profile.php" class="nav-item <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
            <i class="fas fa-user"></i>
            <span>Profil</span>
        </a>
        
        <a href="pengaturan.php" class="nav-item <?php echo $current_page == 'pengaturan.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i>
            <span>Pengaturan</span>
        </a>
    </div>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="avatar-sm bg-primary">
                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
            </div>
            <div class="user-details">
                <h6 class="mb-0"><?php echo $_SESSION['username']; ?></h6>
                <small>Administrator</small>
            </div>
        </div>
        <a href="logout.php" class="btn btn-light w-100 mt-2">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </div>
</aside>