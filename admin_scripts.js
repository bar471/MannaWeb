// =======================================================
// FUNGSI KHUSUS: TOAST NOTIFICATION
// =======================================================
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;

    container.appendChild(toast);

    // Tampilkan toast
    setTimeout(() => {
        toast.classList.add('show');
    }, 10);

    // Hilangkan toast setelah 4 detik
    setTimeout(() => {
        toast.classList.remove('show');
        // Hapus elemen setelah transisi selesai
        setTimeout(() => {
            container.removeChild(toast);
        }, 300); 
    }, 4000);
}


// =======================================================
// FUNGSI UMUM UNTUK MENGIRIM DATA FORM PRODUK VIA AJAX/FETCH
// =======================================================
function setupProductFormSubmission(formId, isEdit) {
    const form = document.getElementById(formId);
    if (!form) return;

    form.addEventListener('submit', function(event) {
        event.preventDefault();

        const formData = new FormData(form);

        if (isEdit) {
            const productId = document.getElementById('product-id').value;
            formData.append('id', productId);
            
            // Hapus input text image_url yang lama
            formData.delete('image_url'); 
        }

        fetch('process_product.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(error => { 
                    throw new Error(error.message || 'Error server tidak diketahui.'); 
                });
            }
            return response.json();
        })
        .then(data => {
            showToast(data.message, 'success'); 
            
            // Tutup modal
            if (formId === 'addProductForm') {
                document.getElementById('addProductModal').style.display = 'none';
            } else if (formId === 'editProductForm') {
                document.getElementById('editProductModal').style.display = 'none';
            }
            
            window.location.reload(); 
        })
        .catch(error => {
            console.error('Error saat menyimpan produk:', error);
            showToast('Gagal menyimpan data: ' + error.message, 'error');
        });
    });
}


// =======================================================
// FUNGSI UMUM UNTUK MENGIRIM DATA FORM CUSTOMER/USER
// =======================================================
function setupCustomerFormSubmission() {
    const form = document.getElementById('customerForm');
    if (!form) return;

    form.addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(form);
        
        fetch('process_user.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(error => { throw new Error(error.message || 'Error server tidak diketahui.'); });
            }
            return response.json();
        })
        .then(data => {
            showToast(data.message, 'success'); 
            document.getElementById('customerModal').style.display = 'none';
            window.location.reload(); 
        })
        .catch(error => {
            console.error('Error saat menyimpan user:', error);
            showToast('Gagal menyimpan user: ' + error.message, 'error');
        });
    });
}


document.addEventListener('DOMContentLoaded', function() {
    // --- 1. ELEMEN MODAL & PREVIEW ---
    const editProductModal = document.getElementById('editProductModal');
    const customerModal = document.getElementById('customerModal'); 
    const addProductModal = document.getElementById('addProductModal'); 
    const imagePreview = document.getElementById('image-preview');
    const newPasswordField = document.getElementById('new_password'); 


    // --- FUNGSI PREVIEW GAMBAR (Modal Edit) ---
    const imageFileInput = document.getElementById('image_file'); 
    if(imageFileInput) {
        imageFileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // --- FUNGSI PREVIEW GAMBAR (Modal Add) ---
    const imageFileInputAdd = document.getElementById('image_file_add');
    const imagePreviewAdd = document.getElementById('image-preview-add');
    if(imageFileInputAdd) {
        imageFileInputAdd.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreviewAdd.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Panggil fungsi setup untuk semua form
    setupProductFormSubmission('addProductForm', false);
    setupProductFormSubmission('editProductForm', true);
    setupCustomerFormSubmission(); 


    // --- 2. FUNGSI NAVIGASI SIDEBAR ---
    const navItems = document.querySelectorAll('.nav-item');
    const pages = document.querySelectorAll('.page-content');

    navItems.forEach(item => {
        item.addEventListener('click', function() {
            navItems.forEach(nav => nav.classList.remove('active'));
            pages.forEach(page => {
                page.style.display = 'none';
                page.classList.remove('active-page');
            });

            this.classList.add('active');
            const targetPageId = this.getAttribute('data-page') + '-page';
            const targetPage = document.getElementById(targetPageId);
            
            if (targetPage) {
                targetPage.style.display = 'block';
                targetPage.classList.add('active-page');
            }
        });
    });


    /* ================================================= */
    /* 3. DELEGASI EVENT UNTUK AKSI CRUD BARIS (FIX)     */
    /* ================================================= */
    
    document.body.addEventListener('click', function(event) {
        let clickedElement = event.target;
        
        const productRow = clickedElement.closest('#products-page tr[data-id]');
        const customerRow = clickedElement.closest('#customers-page tr[data-id]');

        // --- A. TOMBOL ADD NEW (CREATE) ---
        // Tombol Products (+ Add New)
        if (clickedElement.matches('#products-page .btn-primary')) {
            document.getElementById('addProductForm').reset(); 
            addProductModal.style.display = 'flex'; 
            return; 
        }
        // Tombol Customers (+ Add New Customer)
        if (clickedElement.matches('#customers-page .btn-primary')) {
            // SET UP MODE ADD NEW USER
            document.getElementById('customer-form-title').textContent = 'Add New User';
            document.getElementById('customerForm').reset(); 
            document.getElementById('customer-submit-btn').textContent = 'Add User';
            
            // Jadikan password wajib diisi untuk CREATE
            if (newPasswordField) {
                newPasswordField.required = true; 
            }
            customerModal.style.display = 'flex';
            return; 
        }

        // --- B. AKSI BARIS PRODUK (DELETE/EDIT/DETAIL) ---
        if (productRow) {
            const productId = productRow.getAttribute('data-id');
            const productName = productRow.querySelector('td:nth-child(2)').textContent;

            // 1. DELETE PRODUCT
            if (clickedElement.matches('.action-icon.delete')) {
                if (confirm(`Yakin ingin menghapus produk "${productName}" (ID: ${productId})?`)) {
                    
                    const formData = new FormData();
                    formData.append('id', productId);
                    
                    fetch('delete_product.php', { method: 'POST', body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            productRow.remove(); 
                            showToast(data.message, 'success');
                        } else {
                            showToast('Gagal menghapus: ' + (data.message || 'Error server.'), 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error Hapus Produk:', error);
                        showToast('Terjadi kesalahan saat menghapus produk.', 'error');
                    });
                }
            } 
            
            // 2. DETAIL PRODUCT (Tombol Detail)
            else if (clickedElement.matches('.btn-login')) {
                showToast(`Membuka halaman detail untuk Produk: ${productName}.`, 'info');
            }
            
            // 3. EDIT PRODUCT (Pensil) - INTEGRASI FETCH DATA
            else if (clickedElement.matches('.action-icon.edit')) {
                
                const formData = new FormData();
                formData.append('id', productId); 

                fetch('admin_get_product.php', { method: 'POST', body: formData })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(error => { throw new Error(error.message || 'Gagal mengambil data dari server.'); });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const product = data.data;

                        // Isi Formulir Modal
                        document.getElementById('product-id').value = product.id;
                        document.getElementById('product-name-display').textContent = product.name;
                        document.getElementById('name').value = product.name;
                        document.getElementById('price').value = product.price;
                        document.getElementById('stock').value = product.stock;
                        document.getElementById('description').value = product.description || '';
                        
                        // Logic untuk Choose File/Image Preview
                        document.getElementById('current_image_url').value = product.image_url || ''; 
                        imagePreview.src = product.image_url || 'https://picsum.photos/40/40';
                        document.getElementById('image_file').value = ''; // Bersihkan input file
                        
                        // Set kategori Dropdown
                        const categorySelect = document.getElementById('category');
                        for (let i = 0; i < categorySelect.options.length; i++) {
                            if (categorySelect.options[i].value === product.category) {
                                categorySelect.selectedIndex = i;
                                break;
                            }
                        }

                        editProductModal.style.display = 'flex'; 

                    } else {
                        showToast('Gagal memuat data produk: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error Memuat Data:', error);
                    showToast('Terjadi kesalahan saat memuat data: ' + error.message, 'error');
                });
            }
        } 
        
        // --- C. AKSI BARIS CUSTOMER (USERS) ---
        else if (customerRow) {
            const customerId = customerRow.getAttribute('data-id');
            const customerUsername = customerRow.getAttribute('data-username');
            const customerEmail = customerRow.getAttribute('data-email');
            
            // 1. DELETE CUSTOMER
            if (clickedElement.matches('.action-icon.delete-customer')) {
                if (confirm(`Yakin ingin menghapus User "${customerUsername}" (ID: ${customerId})?`)) {
                    
                    const formData = new FormData();
                    formData.append('id', customerId);

                    fetch('delete_user.php', { method: 'POST', body: formData }) 
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            customerRow.remove(); 
                            showToast(data.message, 'success');
                        } else {
                            showToast('Gagal menghapus: ' + (data.message || 'Error server.'), 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error Hapus User:', error);
                        showToast('Terjadi kesalahan saat menghapus user.', 'error');
                    });
                }
            }
            
            // 2. EDIT CUSTOMER (Pensil) - LOGIKA PENGISIAN FORM
            const editIcon = clickedElement.closest('.action-icon.edit-customer'); 

            if (editIcon) { 
                
                // PENGISIAN FORM
                document.getElementById('customer-id').value = customerId;
                document.getElementById('customer_username').value = customerUsername;
                document.getElementById('customer_email').value = customerEmail; 
                
                // Password tidak wajib diisi untuk EDIT
                if (newPasswordField) {
                    newPasswordField.required = false; 
                    document.getElementById('new_password').value = '';
                }
                
                document.getElementById('customer-form-title').textContent = `Edit User: ${customerUsername}`;
                document.getElementById('customer-submit-btn').textContent = 'Save Changes';
                
                customerModal.style.display = 'flex'; 
            }
            
            // 3. VIEW PROFILE
            else if (clickedElement.matches('.btn-login.view-customer')) {
                showToast(`Membuka profil untuk User: ${customerUsername}.`, 'info');
            }
        }
    });

    // Menutup modal jika user mengklik di luar area modal
    window.onclick = function(event) {
        if (event.target == editProductModal) {
            editProductModal.style.display = "none";
        }
        if (event.target == addProductModal) {
             addProductModal.style.display = "none";
        }
        if (event.target == customerModal) {
            customerModal.style.display = "none";
        }
    }
});