
    <?php
    session_start();
    $isLoggedIn = isset($_SESSION['username']);
    ?>
    <script>
        var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
    </script>



    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manna Kampus - Belanja Murah Spektakuler</title>

        <link rel="stylesheet" href="style.css">
    </head>
    <body>

    <!-- Preloader -->
    <div id="preloader">
    <div class="loader"></div>
    </div>

    <header class="header">
            <div class="header-top">
            <div class="container-nav">
                <div class="logo-section">
                    <a href="#" class="logo-link">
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
                        <a href="<?php echo $isLoggedIn ? '#' : 'verifikasi/Login.php'; ?>">
                            <img src="https://i.ibb.co.com/fV5QS0rh/image-13.png" alt="Cart">
                        </a>
                        <a href="<?php echo $isLoggedIn ? '#' : 'verifikasi/Login.php'; ?>">
                            <img src="https://i.ibb.co.com/T6qR0VV/image-1.png" alt="Notification">
                        </a>
                        <a href="javascript:void(0);" id="wishlist-nav">
                           <img src="https://i.ibb.co.com/MksmHynL/image-3.png" alt="Wishlist">
                           </a>

                        <a href="#"><img src="https://i.ibb.co.com/fGpHdG7v/image-7.png" alt="Customer Service"></a>
                        
                        <?php if ($isLoggedIn): ?>
                            <a href="verifikasi/logout.php">
                                <img src="https://i.ibb.co.com/h1cPvF2S/12635060.png" alt="Logout">
                            </a>
                        <?php else: ?>
                            <a href="verifikasi/Login.php">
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

        <main>
        <section class="hero-banner-section">
        <div class="container-banner-grid">
            <div class="banner-1-wrapper">
                <div class="banner-slider-container">
                    <div class="banner-slider" id="bannerSlider1">
                        <div class="slide"><img src="https://i.ibb.co.com/nMy4mm9T/1643197175-update-versi.jpg" alt="Banner Slide 1.1"></div>
                        <div class="slide"><img src="https://i.ibb.co.com/8g5NgxSd/1664587898-Whats-App-Image-2022-09-30-at-16-22-55.jpg" alt="Banner Slide 1.2"></div>
                        <div class="slide"><img src="https://i.ytimg.com/vi/-sbBDJJEeHQ/maxresdefault.jpg" alt="Banner Slide 1.3"></div>
                    </div>
                    <button class="prev-btn">&#10094;</button>
                    <button class="next-btn">&#10095;</button>
                    <div class="slider-dots"></div>
                </div>
            </div>

            <div class="left-banners-wrapper">
                <div class="banner-slider-container">
                    <div class="banner-slider" id="bannerSlider2">
                        <div class="slide"><img src="https://i.ibb.co.com/NdBy23GP/image.png" alt="Banner Slide 2.1"></div>
                        <div class="slide"><img src="https://i.ibb.co.com/8g5NgxSd/1664587898-Whats-App-Image-2022-09-30-at-16-22-55.jpg" alt="Banner Slide 2.2"></div>
                    </div>
                    
                </div>
                
                <div class="banner-slider-container">
                    <div class="banner-slider" id="bannerSlider3">
                        <div class="slide"><img src="https://asset-2.tribunnews.com/shopping/foto/bank/images/kahf-skin-energizing-and-brightening-face-wash-100-ml-srge.jpg" alt="Banner Slide 3.1"></div>
                        <div class="slide"><img src="https://i.ibb.co.com/Q7vWhbXF/1735619757-Whats-App-Image-2024-12-31-at-11-23-50-1-1.jpg" alt="Banner Slide 3.2"></div>
                    </div>
                
                </div>
            </div>
        </div>
    </section>

            <section class="category-section">
                <div class="container">
                    <h2>Kategori</h2>
                    <div class="category-grid">
                        <a href="#" class="category-item"><img src="https://i.ibb.co.com/gbZDCS2N/1640937706-makanan.png" alt="Makanan"><p>Makanan</p></a>
                        <a href="#" class="category-item"><img src="https://i.ibb.co.com/SX35Q0dn/1640940325-siapminum.png" alt="Minuman"><p>Minuman</p></a>
                        <a href="#" class="category-item"><img src="https://i.ibb.co.com/dRQCDM2/1640937971-kecantikan.png" alt="Kecantikan"><p>Kecantikan & Perawatan</p></a>
                        <a href="#" class="category-item"><img src="https://i.ibb.co.com/QjMdy8Pj/1640938083-ibubayi.png" alt="Ibu & Anak"><p>Ibu & Anak</p></a>
                        <a href="#" class="category-item"><img src="https://i.ibb.co.com/s9xmNMSM/1640941255-food.png" alt="Produk Khusus"><p>Produk Khusus</p></a>
                        <a href="#" class="category-item"><img src="https://i.ibb.co.com/JFmqdmyK/1640940522-kesehatan.png" alt="Kesehatan"><p>Perawatan & Anti Kuman</p></a>
                        <a href="#" class="category-item"><img src="https://i.ibb.co.com/1fzMpgtZ/1640941934-pembersihmck.png" alt="Detergen"><p>Perawatan & Detergen</p></a>
                    </div>
                </div>
            </section>

        <section class="promo-section">
        <div class="container">
            <h2>Promo Berlangsung</h2>
        
            <div class="product-carousel">
                </div>
        </div>
    </section>

            <section class="product-section latest-section">
                <div class="container">
                    <div class="section-header">
                        <h2>Produk Terbaru</h2>
                        <a href="#" class="see-all">Lihat Semua >></a>
                    </div>
                    <div class="product-grid">
                    

                    
                    </div>
                </div>
            </section>

            <section class="product-section bestseller-section">
                <div class="container">
                    <div class="section-header">
                        <h2>Produk Terlaris</h2>
                        <a href="#" class="see-all">Lihat Semua >></a>
                    </div>
                    <div class="product-grid">
                
                        
                
                    </div>
                </div>
            </section>

            <section class="brand-group-section">
                <div class="container-brands">
                    <h3>OUR GROUP Manna Kampus</h3>
                    <div class="brand-logos">
                        <img src="https://i.ibb.co.com/rRLrVFp7/1587808518-mannabakery-min.jpg" alt="Manna Kampus">
                        <img src="https://i.ibb.co.com/rX2NPSK/1587822989-mkcafe-min.jpg" alt="Manna Bakery">
                        <img src="https://i.ibb.co.com/FkGjsm6g/1587823023-roemi-min.jpg" alt="MK">
                        <img src="https://i.ibb.co.com/Ps2fyPyR/1643028286-1587808497-mannakampus-min-1.jpg" alt="Roem">
                    </div>
                </div>
            </section>
        </main>

        <footer class="footer">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-about">
                        <h4>Tentang Kami</h4>
                        <p>Manna Kampus</p>
                        <p>Jl. Jend. A. Yani, Kec. Kadipaten, Kab. Bantul, DIY 55184</p>
                        <p>Layanan Pengaduan Konsumen MANNA KAMPUS</p>
                        <p>Direktorat Jenderal Perlindungan Konsumen dan Tertib Niaga</p>
                        <p>Whatsapp: +62 855 1111 1010</p>
                    </div>
                    <div class="footer-links">
                        <h4>Page</h4>
                        <ul>
                            <li><a href="#">Term of Service</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Blog</a></li>
                        </ul>
                    </div>
                    <div class="footer-customer-service">
                        <h4>Customer Services</h4>
                        <ul>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">About us</a></li>
                        </ul>
                    </div>
                    <div class="footer-download">
                        <h4>Download</h4>
                        <a href="#"><img src="https://i.ibb.co.com/gMCmtYD4/appsoter.png" alt="Google Play"></a>
                        <a href="#"><img src="https://i.ibb.co.com/KBPfNQJ/downloadappstore.png" alt="App Store"></a>
                    </div>
                </div>
            </div>
        </footer>

        <div id="productModal" class="modal">
            <div class="modal-content">
                <span class="close-btn">&times;</span>
                <div class="product-details">
                    <img src="" alt="" id="modal-product-image">
                    <div class="info-wrapper">
                        <h3 id="modal-product-title">Nama Produk</h3>
                        <p id="modal-product-price">Rp. 0</p>
                        <div class="quantity-control">
                            <button class="quantity-btn minus-btn">-</button>
                            <span id="quantity-value">1</span>
                            <button class="quantity-btn plus-btn">+</button>
                        </div>
                    </div>
                </div>
                <div class="product-variants">
        <p>Deskripsi produk adalah penjelasan tertulis yang menggambarkan fitur, manfaat, dan karakteristik suatu produk dengan tujuan membantu calon pembeli memahami nilai dan fungsi produk tersebut.</p>
        <h4>Varian:</h4>
        <div class="variants-wrapper">
            </div>
    </div>
                <?php if ($isLoggedIn): ?>
                    <button class="add-to-cart-modal">Tambahkan ke Keranjang</button>
                    <?php else: ?>
                <a href="verifikasi/Login.php" class="add-to-cart-modal">Login Yuk !!</a>
                <?php endif; ?>

            </div>
        </div>
        
    <div id="notif-success" class="notifs">
            <h4>Product Sudah Di keranjang</h4>
            <p>Selamat berbelanja</p>
        </div>

        <div id="cart-sidebar" class="cart-sidebar">
        <div class="cart-header">
            <h2>Keranjang Belanja</h2>
            <button id="close-cart-btn" class="close-btn">&times;</button>
        </div>
        <div class="cart-content" id="cart-content">
            <p class="empty-cart-text">Keranjang Anda kosong.</p>
            </div>
        <div class="cart-summary">
            <div class="summary-row">
                <span>Total Produk:</span>
                <span id="cart-total-items">0</span>
            </div>
            <div class="summary-row">
                <span>Subtotal:</span>
                <span id="cart-subtotal">Rp. 0</span>
            </div>
        </div>
        <button class="checkout-btn">Lanjutkan ke Pembayaran</button>
    </div>
    <div id="cart-overlay" class="cart-overlay"></div>

    <a class="whatsapp-text" target="_blank">Perlu Batuan?</a>
    <a href="https://wa.me/nomor_telepon_anda" class="whatsapp-float" target="_blank">
        <img src="https://i.ibb.co.com/XfvWvvQS/6c784972cbf5806215d46fbda8b0c46a-removebg-preview.png" alt="WhatsApp">
    </a>

    <script>
    var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
</script>

        <script src="scripts.js"></script>
    <script>
    window.addEventListener("load", function() {
        document.body.classList.add("loaded");
    });
    </script>

    <div id="wishlist-sidebar" class="wishlist-sidebar">
    <div class="wishlist-header">
        <h2>Wishlist Saya</h2>
        <button id="close-wishlist-btn" class="close-btn">&times;</button>
    </div>
    <div class="wishlist-content" id="wishlist-content"> <p class="empty-wishlist-text">Belum ada produk di wishlist.</p>
    </div>
</div>
<div id="wishlist-overlay" class="wishlist-overlay"></div>

    </body>
    </html>