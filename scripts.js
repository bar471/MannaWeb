document.addEventListener('DOMContentLoaded', () => {
    // === Bagian Keranjang Belanja ===
    const cartIcon = document.querySelector('.user-nav a[href="#"] img[alt="Cart"]');
    const cartSidebar = document.getElementById('cart-sidebar');
    const cartOverlay = document.getElementById('cart-overlay');
    const closeCartBtn = document.getElementById('close-cart-btn');
    const cartContent = document.getElementById('cart-content');
    const cartTotalItems = document.getElementById('cart-total-items');
    const cartSubtotal = document.getElementById('cart-subtotal');
    const successNotif = document.getElementById('notif-success');
    const whatsappIcon = document.querySelector('.whatsapp-float');

    // === Bagian Wishlist ===
    const wishlistIcon = document.getElementById('wishlist-icon');
    const wishlistSidebar = document.getElementById('wishlist-sidebar');
    const wishlistOverlay = document.getElementById('wishlist-overlay');
    const closeWishlistBtn = document.getElementById('close-wishlist-btn');
    const wishlistContent = document.getElementById('wishlist-content');
    const wishlistNav = document.getElementById('wishlist-nav');

    // === Bagian Modal Produk ===
    const modal = document.getElementById('productModal');
    const closeBtn = document.querySelector('.close-btn');
    const plusBtn = document.querySelector('.plus-btn');
    const minusBtn = document.querySelector('.minus-btn');
    const quantityValue = document.getElementById('quantity-value');
    const addToCartModalBtn = document.querySelector('.add-to-cart-modal');

    const modalProductImage = document.getElementById('modal-product-image');
    const modalProductTitle = document.getElementById('modal-product-title');
    const modalProductPrice = document.getElementById('modal-product-price');
    const modalProductDesc = document.querySelector('.product-variants p');

    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let quantity = 1;
    let currentProductData = null;
    let selectedVariant = null;

    // --- Fungsi Notifikasi ---
    const showSuccessNotification = (message = 'Produk ditambahkan ke keranjang!', isSuccess = true) => {
        if (!successNotif) {
            console.error('Elemen notif-success tidak ditemukan.');
            return;
        }
        successNotif.textContent = message;
        successNotif.style.backgroundColor = isSuccess ? '#28a745' : '#dc3545';
        successNotif.style.display = 'block';
        setTimeout(() => {
            successNotif.style.opacity = '1';
        }, 10);
        setTimeout(() => {
            successNotif.style.opacity = '0';
            setTimeout(() => {
                successNotif.style.display = 'none';
            }, 500);
        }, 2000);
    };

    // --- Fungsi Keranjang ---
    const saveCart = () => {
        if (cart) {
            localStorage.setItem('cart', JSON.stringify(cart));
        }
    };

const renderCart = () => {
    if (!cartContent) return;

    if (cart.length === 0) {
        cartContent.innerHTML = `<p class="empty-cart-text">Keranjang Anda kosong.</p>`;
        if (cartTotalItems) cartTotalItems.textContent = '0';
        if (cartSubtotal) cartSubtotal.textContent = 'Rp. 0';
        return;
    }

    let totalItems = 0;
    let subtotal = 0;
    let cartHtml = '';

    cart.forEach(item => {
        const itemPrice = item.discount_price ? item.discount_price : item.price;
        totalItems += item.quantity;
        subtotal += itemPrice * item.quantity;

        cartHtml += `
            <div class="cart-item">
                <img src="${item.image_url}" alt="${item.name}">
                <div class="item-details">
                    <p class="item-name">${item.name}</p>
                    ${item.variant ? `<p class="item-variant">Varian: ${item.variant}</p>` : ""}
                    <p class="item-price">Rp. ${parseFloat(itemPrice).toLocaleString('id-ID')}</p>
                    <div class="item-quantity-control">
                        <button class="quantity-btn minus-btn" data-id="${item.id}" data-variant="${item.variant || ''}">-</button>
                        <span class="quantity-value">${item.quantity}</span>
                        <button class="quantity-btn plus-btn" data-id="${item.id}" data-variant="${item.variant || ''}">+</button>
                    </div>
                </div>
                <button class="remove-cart-item-btn" data-id="${item.id}" data-variant="${item.variant || ''}">&times;</button>
            </div>
        `;
    });

    cartContent.innerHTML = cartHtml;
    if (cartTotalItems) cartTotalItems.textContent = totalItems;
    if (cartSubtotal) cartSubtotal.textContent = `Rp. ${subtotal.toLocaleString('id-ID')}`;

    document.querySelectorAll('.cart-item .plus-btn, .cart-item .minus-btn').forEach(btn => {
        btn.removeEventListener('click', updateQuantity);
        btn.addEventListener('click', updateQuantity);
    });

     document.querySelectorAll('.remove-cart-item-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const productId = e.target.getAttribute('data-id');
            const productVariant = e.target.getAttribute('data-variant');
            
            cart = cart.filter(p => p.id != productId || (p.variant || '') !== productVariant);
            
            saveCart();
            renderCart();
            showSuccessNotification("Produk dihapus dari keranjang.");
        });
    });
};
    const updateQuantity = async (event) => {
        const productId = event.target.getAttribute('data-id');
        const productVariant = event.target.getAttribute('data-variant');

        try {
            const response = await fetch(`get_products.php?id=${productId}`);
            if (!response.ok) throw new Error(`Gagal mengambil produk: ${response.status}`);
            const products = await response.json();
            const product = products[0];

            if (!product) {
                showSuccessNotification("Produk tidak ditemukan.", false);
                return;
            }

            const item = cart.find(p => p.id == productId && (p.variant || '') === productVariant);
            if (!item) return;

            const maxStock = product.variants && productVariant
                ? product.variants.find(v => v.variant_name === productVariant)?.stock ?? product.stock
                : product.stock;

            if (typeof maxStock === 'undefined' || maxStock === null) {
                showSuccessNotification("Informasi stok tidak tersedia.", false);
                return;
            }

            if (event.target.classList.contains('plus-btn')) {
                if (item.quantity < maxStock) {
                    item.quantity++;
                } else {
                    showSuccessNotification(`Maaf, stok produk hanya tersisa ${maxStock} item.`, false);
                }
            } else if (event.target.classList.contains('minus-btn')) {
                item.quantity--;
            }

            if (item.quantity === 0) {
                cart = cart.filter(p => p.id != productId || (p.variant || '') !== productVariant);
                showSuccessNotification("Produk dihapus dari keranjang.");
            }

            saveCart();
            renderCart();
        } catch (error) {
            console.error('Error updating quantity:', error);
            showSuccessNotification(`Gagal memperbarui kuantitas: ${error.message}`, false);
        }
    };

    const addToCart = async (product, qty, variant = null) => {
        if (!product || qty <= 0 || isNaN(qty)) {
            showSuccessNotification("Data produk atau kuantitas tidak valid.", false);
            return;
        }

        const maxStock = variant && product.variants
            ? product.variants.find(v => v.variant_name === variant)?.stock ?? product.stock
            : product.stock;

        if (typeof maxStock === 'undefined' || maxStock === null) {
            showSuccessNotification("Informasi stok tidak tersedia.", false);
            return;
        }

        const existingItem = cart.find(item => item.id == product.id && item.variant === variant);

        if (existingItem) {
            const newQuantity = existingItem.quantity + qty;
            if (newQuantity > maxStock) {
                showSuccessNotification(`Maaf, stok produk hanya tersisa ${maxStock} item.`, false);
                return;
            }
            existingItem.quantity = newQuantity;
        } else {
            if (qty > maxStock) {
                showSuccessNotification(`Maaf, stok produk hanya tersisa ${maxStock} item.`, false);
                return;
            }
            cart.push({
                id: product.id,
                name: product.name,
                price: product.price,
                discount_price: product.discount_price,
                image_url: product.image_url,
                quantity: qty,
                variant: variant
            });
        }

        saveCart();
        renderCart();
        showSuccessNotification("Produk ditambahkan ke keranjang!");
    };

    // --- Fungsi Modal ---
    const openModalAndLoadProduct = async (productId) => {
        try {
            const response = await fetch(`get_products.php?id=${productId}`);
            if (!response.ok) throw new Error(`Gagal mengambil produk: ${response.status}`);
            const products = await response.json();
            const product = products[0];

            if (product && modal) {
                currentProductData = product;
                modalProductImage.src = product.image_url;
                modalProductTitle.textContent = product.name;

                const displayPrice = product.discount_price ? product.discount_price : product.price;
                modalProductPrice.textContent = `Rp. ${parseFloat(displayPrice).toLocaleString('id-ID')}`;

                modalProductDesc.textContent = product.description;

                const variantsSection = document.querySelector('.product-variants');
                const variantsContainer = document.querySelector('.variants-wrapper');

                if (variantsContainer && product.variants && product.variants.length > 0) {
                    variantsSection.style.display = 'block';
                    variantsContainer.innerHTML = '';
                    product.variants.forEach(variant => {
                        const variantHtml = `
                            <div class="variant-item" data-variant-name="${variant.variant_name}">
                                <p>${variant.variant_name}</p>
                            </div>
                        `;
                        variantsContainer.innerHTML += variantHtml;
                    });
                    selectedVariant = null;
                } else {
                    variantsSection.style.display = 'none';
                    selectedVariant = 'default';
                }

                quantity = 1;
                quantityValue.textContent = quantity;
                modal.style.display = 'flex';
            }
        } catch (error) {
            console.error('Error loading product:', error);
            showSuccessNotification(`Gagal memuat produk: ${error.message}`, false);
        }
    };

    const closeModal = () => {
        if (modal) {
            modal.style.display = 'none';
        }
    };

    // --- Fungsi Wishlist ---
    const openWishlist = () => {
        console.log('Membuka wishlist... isLoggedIn:', typeof isLoggedIn, isLoggedIn);
        if (typeof isLoggedIn === 'undefined' || !isLoggedIn) {
            showSuccessNotification("Anda harus login untuk melihat wishlist!", false);
            window.location.href = "verifikasi/Login.php";
            return;
        }
        if (wishlistSidebar) wishlistSidebar.classList.add('active');
        if (wishlistOverlay) wishlistOverlay.style.display = 'block';
        renderWishlist();
    };

    const closeWishlist = () => {
        if (wishlistSidebar) wishlistSidebar.classList.remove('active');
        if (wishlistOverlay) wishlistOverlay.style.display = 'none';
    };

    const renderWishlist = async () => {
        if (!wishlistContent) {
            console.error('Elemen wishlist-content tidak ditemukan.');
            showSuccessNotification("Elemen wishlist-content tidak ditemukan.", false);
            return;
        }
        
        try {
            console.log('Mengambil data wishlist dari wishlists.php...');
            const response = await fetch('wishlists.php');
            if (!response.ok) {
                const errorText = await response.text();
                console.error('Respons server:', errorText);
                throw new Error(`Gagal mengambil data wishlist: ${response.status} - ${errorText}`);
            }
            const products = await response.json();
            console.log('Data wishlist:', products);

            if (products.length === 0) {
                wishlistContent.innerHTML = `<p class="empty-wishlist-text">Wishlist Anda kosong.</p>`;
                return;
            }

            let wishlistHtml = '';
            products.forEach(product => {
                const displayPrice = product.discount_price ? product.discount_price : product.price;
                wishlistHtml += `
                    <div class="wishlist-item">
                        <img src="${product.image_url}" alt="${product.name}">
                        <div class="wishlist-item-details">
                            <p class="item-name">${product.name}</p>
                            <p class="item-price">Rp. ${parseFloat(displayPrice).toLocaleString('id-ID')}</p>
                        </div>
                        <button class="remove-wishlist-btn" data-product-id="${product.id}">&times;</button>
                    </div>
                `;
            });
            wishlistContent.innerHTML = wishlistHtml;

            document.querySelectorAll('.remove-wishlist-btn').forEach(btn => {
                btn.removeEventListener('click', handleRemoveWishlist);
                btn.addEventListener('click', handleRemoveWishlist);
            });
        } catch (error) {
            console.error('Failed to fetch wishlist:', error);
            showSuccessNotification(`Gagal memuat wishlist: ${error.message}`, false);
        }
    };

    const handleRemoveWishlist = async (e) => {
        e.preventDefault();
        const productId = e.target.getAttribute('data-product-id');
        console.log('Menghapus wishlist untuk productId:', productId);
        if (!productId || isNaN(productId)) {
            showSuccessNotification("ID produk tidak valid.", false);
            return;
        }
        try {
            const response = await fetch('wishlists.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${encodeURIComponent(productId)}`
            });
            if (!response.ok) {
                const errorText = await response.text();
                console.error('Respons server:', errorText);
                throw new Error(`Gagal menghapus produk: ${response.status} - ${errorText}`);
            }
            const result = await response.json();
            console.log('Respons hapus wishlist:', result);

            if (result.status === 'removed') {
                showSuccessNotification("Produk dihapus dari wishlist.");
                renderWishlist();
                const mainWishlistBtn = document.querySelector(`.wishlist-btn[data-product-id="${productId}"]`);
                if (mainWishlistBtn) {
                    mainWishlistBtn.classList.remove('active-wishlist');
                }
            } else {
                showSuccessNotification("Respons server tidak valid.", false);
            }
        } catch (error) {
            console.error('Error:', error);
            showSuccessNotification(`Gagal menghapus produk: ${error.message}`, false);
        }
    };

    // === Event Listener ===
    if (wishlistNav) {
        wishlistNav.addEventListener('click', (event) => {
            event.preventDefault();
            console.log('Mengklik wishlist-nav');
            openWishlist();
        });
    }

    if (closeWishlistBtn) {
        closeWishlistBtn.addEventListener('click', closeWishlist);
    }

    if (wishlistOverlay) {
        wishlistOverlay.addEventListener('click', closeWishlist);
    }

    document.addEventListener('click', async (event) => {
        const target = event.target.closest('.add-to-cart, .add-to-cart-regular, .wishlist-btn');
        if (target) {
            if (target.classList.contains('wishlist-btn')) {
                event.preventDefault();
                if (typeof isLoggedIn === 'undefined' || !isLoggedIn) {
                    showSuccessNotification("Anda harus login untuk memproses wishlist!", false);
                    window.location.href = "verifikasi/Login.php";
                    return;
                }
                const productId = target.getAttribute('data-product-id');
                console.log('Mengklik wishlist untuk productId:', productId);
                if (!productId || isNaN(productId)) {
                    showSuccessNotification("ID produk tidak valid.", false);
                    return;
                }
                try {
                    console.log('Mengirim POST ke wishlists.php dengan product_id:', productId);
                    const response = await fetch('wishlists.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `product_id=${encodeURIComponent(productId)}`
                    });
                    if (!response.ok) {
                        const errorText = await response.text();
                        console.error('Respons server:', errorText);
                        throw new Error(`Gagal memproses wishlist: ${response.status} - ${errorText}`);
                    }
                    const result = await response.json();
                    console.log('Respons wishlist:', result);

                    if (result.status === 'added') {
                        showSuccessNotification("Produk ditambahkan ke wishlist!");
                        target.classList.add('active-wishlist');
                    } else if (result.status === 'removed') {
                        showSuccessNotification("Produk dihapus dari wishlist.");
                        target.classList.remove('active-wishlist');
                    } else {
                        showSuccessNotification("Respons server tidak valid.", false);
                    }
                    renderWishlist();
                } catch (error) {
                    console.error('Error:', error);
                    showSuccessNotification(`Gagal memproses wishlist: ${error.message}`, false);
                }
            } else {
                const productId = target.getAttribute('data-product-id');
                if (productId) {
                    openModalAndLoadProduct(productId);
                }
            }
        }
    });

    if (addToCartModalBtn) {
        addToCartModalBtn.addEventListener('click', () => {
            if (currentProductData) {
                if (currentProductData.variants && currentProductData.variants.length > 0 && !selectedVariant) {
                    showSuccessNotification('Silakan pilih varian produk terlebih dahulu.', false);
                    return;
                }

                const variantToAdd = selectedVariant === 'default' ? null : selectedVariant;
                addToCart(currentProductData, quantity, variantToAdd);
                closeModal();
            }
        });
    }

    if (closeBtn) closeBtn.addEventListener('click', closeModal);

    if (plusBtn) {
        plusBtn.addEventListener('click', () => {
            let maxStock;
            if (currentProductData.variants && currentProductData.variants.length > 0 && selectedVariant) {
                const selectedVariantData = currentProductData.variants.find(v => v.variant_name === selectedVariant);
                maxStock = selectedVariantData?.stock;
            } else {
                maxStock = currentProductData.stock;
            }
            
            if (typeof maxStock !== 'undefined' && maxStock !== null) {
                if (quantity < maxStock) {
                    quantity++;
                    quantityValue.textContent = quantity;
                } else {
                    showSuccessNotification(`Maaf, stok produk hanya tersisa ${maxStock} item.`, false);
                }
            } else {
                showSuccessNotification("Informasi stok tidak tersedia.", false);
            }
        });
    }

    if (minusBtn) {
        minusBtn.addEventListener('click', () => {
            if (quantity > 1) {
                quantity--;
                quantityValue.textContent = quantity;
            }
        });
    }

    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    // === Bagian Produk & Fetch Data ===
    function fetchAndDisplayProducts(apiEndpoint, containerSelector, isPromo = false) {
        const container = document.querySelector(containerSelector);
        if (!container) return;

        fetch(apiEndpoint)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(products => {
                container.innerHTML = '';
                products.forEach(product => {
                    let productCardHtml = '';
                    const wishlistHtml = `<button class="wishlist-btn" data-product-id="${product.id}"><img src="https://i.ibb.co.com/7xzGJksY/7245139.png" alt="Wishlist"></button>`;

                    if (isPromo) {
                        const isOutOfStock = product.stock <= 0;
                        const stockStatusClass = isOutOfStock ? 'stock-status-sold-out' : 'stock-status-available';
                        const stockStatusText = isOutOfStock ? 'Habis' : 'Tersedia';
                        const buyActionHtml = isOutOfStock
                            ? `<div class="sold-out-text">Habis</div>`
                            : `<button class="add-to-cart" data-product-id="${product.id}"><img src="https://i.ibb.co.com/fV5QS0rh/image-13.png" alt="Tambah ke Keranjang"></button>`;

                        productCardHtml = `
                            <div class="product-card-promo">
                                <div class="product-image-wrapper-promo">
                                    <img src="${product.image_url}" alt="${product.name}" class="product-image">
                                    ${wishlistHtml}
                                </div>
                                <div class="promo-details">
                                    <h3 class="product-title">${product.name}</h3>
                                    <div class="price-stock-wrapper">
                                        <div class="price-info">
                                            <p class="product-price-new">Rp. ${parseFloat(product.discount_price).toLocaleString('id-ID')}</p>
                                            <p class="product-price-old">Rp. ${parseFloat(product.price).toLocaleString('id-ID')}</p>
                                        </div>
                                        <div class="stock-info">
                                            <span class="stock-label">Stok :</span>
                                            <span class="stock-status ${stockStatusClass}">${stockStatusText}</span>
                                        </div>
                                    </div>
                                    <div class="discount-timer-wrapper" data-end-date="${product.end_date}">
                                        <div class="discount-text">DISKON BERLANGSUNG SAMPAI</div>
                                        <div class="timer-countdown">
                                            <div class="timer-item"><span class="timer-value days">00</span><span class="timer-label">HARI</span></div>
                                            <div class="timer-item"><span class="timer-value hours">00</span><span class="timer-label">JAM</span></div>
                                            <div class="timer-item"><span class="timer-value minutes">00</span><span class="timer-label">MENIT</span></div>
                                            <div class="timer-item"><span class="timer-value seconds">00</span><span class="timer-label">DETIK</span></div>
                                        </div>
                                    </div>
                                    <div class="promo-action-buttons">
                                        ${buyActionHtml}
                                    </div>
                                </div>
                            </div>
                        `;
                    } else {
                        const isOutOfStock = product.stock <= 0;
                        const buyActionHtml = isOutOfStock
                            ? `<div class="sold-out-text-small">Habis</div>`
                            : `<button class="add-to-cart-regular" data-product-id="${product.id}"><img src="https://i.ibb.co.com/fV5QS0rh/image-13.png" alt="Tambah ke Keranjang"></button>`;

                        const categoryName = product.category ? product.category : 'Umum';
                        const starsHtml = `
                            <div class="product-rating-and-wishlist">
                                <div class="product-rating">
                                    <span class="star filled">&#9733;</span>
                                    <span class="star filled">&#9733;</span>
                                    <span class="star filled">&#9733;</span>
                                    <span class="star filled">&#9733;</span>
                                    <span class="star empty">&#9734;</span>
                                </div>
                                ${wishlistHtml}
                            </div>
                        `;

                        productCardHtml = `
                            <div class="product-card-regular">
                                <div class="product-image-wrapper-regular">
                                    <img src="${product.image_url}" alt="${product.name}" class="product-image-regular">
                                </div>
                                <div class="product-details-regular">
                                    <p class="product-category-regular">${categoryName}</p>
                                    <h3 class="product-title-regular">${product.name}</h3>
                                    ${starsHtml}
                                    <div class="price-action-wrapper-regular">
                                        <p class="product-price-regular">Rp. ${parseFloat(product.price).toLocaleString('id-ID')}</p>
                                        ${buyActionHtml}
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                    container.innerHTML += productCardHtml;
                });
                if (isPromo) initializeTimers();
            })
            .catch(() => {
                container.innerHTML = `<p>Gagal memuat produk. Silakan coba lagi nanti.</p>`;
            });
    }

    fetchAndDisplayProducts('get_products.php?category=promo', '.promo-section .product-carousel', true);
    fetchAndDisplayProducts('get_products.php?category=terbaru', '.latest-section .product-grid', false);
    fetchAndDisplayProducts('get_products.php?category=terlaris', '.bestseller-section .product-grid', false);

    // === Timer Promo ===
    function initializeTimers() {
        document.querySelectorAll('.discount-timer-wrapper').forEach(timerWrapper => {
            const endDate = new Date(timerWrapper.getAttribute('data-end-date') + ' UTC').getTime();

            const updateTimer = () => {
                const now = new Date().getTime();
                const distance = endDate - now;

                if (distance < 0) {
                    timerWrapper.innerHTML = `<div class="discount-text">PROMO TELAH BERAKHIR</div>`;
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                timerWrapper.querySelector('.days').textContent = String(days).padStart(2, '0');
                timerWrapper.querySelector('.hours').textContent = String(hours).padStart(2, '0');
                timerWrapper.querySelector('.minutes').textContent = String(minutes).padStart(2, '0');
                timerWrapper.querySelector('.seconds').textContent = String(seconds).padStart(2, '0');
            };

            updateTimer();
            setInterval(updateTimer, 1000);
        });
    }

    // === Slider Banner ===
    function initBannerSlider(container) {
        const slider = container.querySelector('.banner-slider');
        const prevBtn = container.querySelector('.prev-btn');
        const nextBtn = container.querySelector('.next-btn');
        const slides = container.querySelectorAll('.slide');
        const dotsContainer = container.querySelector('.slider-dots');
        let currentIndex = 0;

        if (dotsContainer) {
            dotsContainer.innerHTML = '';
            slides.forEach(() => {
                const dot = document.createElement('span');
                dot.classList.add('dot');
                dotsContainer.appendChild(dot);
            });
        }
        const dots = dotsContainer ? dotsContainer.querySelectorAll('.dot') : [];

        const updateSlider = () => {
            slider.style.transform = `translateX(${-currentIndex * 100}%)`;
            dots.forEach((dot, index) => {
                dot.classList.toggle('active-dot', index === currentIndex);
            });
        };

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % slides.length;
                updateSlider();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                updateSlider();
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentIndex = index;
                updateSlider();
            });
        });

        setInterval(() => {
            currentIndex = (currentIndex + 1) % slides.length;
            updateSlider();
        }, 5000);

        updateSlider();
    }

    document.querySelectorAll('.banner-slider-container').forEach(container => {
        initBannerSlider(container);
    });

    // === Pilih Varian Produk ===
    document.addEventListener('click', (e) => {
        const item = e.target.closest('.variant-item');
        if (item) {
            document.querySelectorAll('.variant-item').forEach(v => v.classList.remove('active-variant'));
            item.classList.add('active-variant');
            selectedVariant = item.querySelector('p').textContent;
            quantity = 1;
            quantityValue.textContent = quantity;
        }
    });

    renderCart();

// Bagian Event Listener untuk Keranjang Belanja
if (cartIcon) {
    cartIcon.addEventListener('click', (event) => {
        event.preventDefault();
        // Membuka sidebar dan overlay
        if (cartSidebar) {
            cartSidebar.classList.add('active');
            cartOverlay.style.display = 'block';
        }
        if (whatsappIcon) {
            whatsappIcon.classList.add('hide-icon');
        }
        renderCart();
    });
}

if (closeCartBtn) {
    closeCartBtn.addEventListener('click', () => {
        // Menutup sidebar dan overlay
        if (cartSidebar) {
            cartSidebar.classList.remove('active');
            cartOverlay.style.display = 'none';
        }
        if (whatsappIcon) {
            whatsappIcon.classList.remove('hide-icon');
        }
    });
}

if (cartOverlay) {
    cartOverlay.addEventListener('click', () => {
        // Menutup sidebar jika overlay diklik
        if (cartSidebar) {
            cartSidebar.classList.remove('active');
            cartOverlay.style.display = 'none';
        }
        if (whatsappIcon) {
            whatsappIcon.classList.remove('hide-icon');
        }
    });
}
});