<header class="header">
    <div class="header-top">
        <div class="container-nav">
            <div class="logo-section">
                <a href="../index.php" class="logo-link">
                    <img src="https://i.ibb.co.com/PZZHsZ3Q/mk-logo-tulisan-white-300x53.png" alt="Manna Kampus Logo" class="logo">
                </a>
            </div>
            <div class="search-section">
                <div class="search-bar">
                    <input type="text" placeholder="Cari barang murah di sini">
                    <button><img src="https://i.ibb.co.com/YTRvFnJK/pngtree-search-vector-icon-png-image-5152503-removebg-preview.png" alt="Search"></button>
                </div>
            </div>
            <div class="user-section"> 
                <div class="user-nav">
                    <a href="<?php echo $isLoggedIn ? '#' : '../verifikasi/Login.php'; ?>">
                        <img src="https://i.ibb.co.com/fV5QS0rh/image-13.png" alt="Cart">
                    </a>
                    <a href="<?php echo $isLoggedIn ? '#' : '../verifikasi/Login.php'; ?>">
                        <img src="https://i.ibb.co.com/T6qR0VV/image-1.png" alt="Notification">
                    </a>
                    <a href="javascript:void(0);" id="wishlist-nav">
                        <img src="https://i.ibb.co.com/MksmHynL/image-3.png" alt="Wishlist">
                    </a>
                    <a href="#"><img src="https://i.ibb.co.com/fGpHdG7v/image-7.png" alt="Customer Service"></a>
                    <?php if ($isLoggedIn): ?>
                        <a href="../verifikasi/logout.php">
                            <img src="https://i.ibb.co.com/h1cPvF2S/12635060.png" alt="Logout">
                        </a>
                    <?php else: ?>
                        <a href="../verifikasi/Login.php">
                            <img src="https://i.ibb.co.com/yBY6hZNZ/login-icon-login-website-button-on-white-background-HYCG40-removebg-preview.png" alt="Login">
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <nav class="main-nav">
        <div class="container">
            <ul>
                <li><a href="#">Layanan Pengiriman</a></li>
                <li><a href="#">Geransi Terbaik</a></li>
                <li><a href="#">Order 24 Jam</a></li>
                <li><a href="#">Harga Terbaik</a></li>
            </ul>
        </div>
    </nav>
</header>