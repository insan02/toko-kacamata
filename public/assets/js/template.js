// DROPDOWN PROFIL
function toggleDropdown() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.classList.toggle('active');
}

document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('profileDropdown');
    if (!dropdown.contains(event.target)) {
        dropdown.classList.remove('active');
    }
});

// UNIVERSAL MODAL SYSTEM 
const UniversalModal = {
    modal: null,
    modalTitle: null,
    modalMessage: null,
    modalWarning: null,
    modalWarningText: null,
    modalConfirmBtn: null,
    modalCancelBtn: null,
    currentForm: null,
    currentCallback: null,

    init() {
        this.modal = document.getElementById('universalModal');
        this.modalTitle = document.getElementById('modalTitle');
        this.modalMessage = document.getElementById('modalMessage');
        this.modalWarning = document.getElementById('modalWarning');
        this.modalWarningText = document.getElementById('modalWarningText');
        this.modalConfirmBtn = document.getElementById('modalConfirmBtn');
        this.modalCancelBtn = document.getElementById('modalCancelBtn');

        // Event listener untuk tombol
        this.modalConfirmBtn.addEventListener('click', () => this.confirm());
        this.modalCancelBtn.addEventListener('click', () => this.close());
        
        // Klik di luar modal
        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal) this.close();
        });

        // Initialize form confirmations
        this.initFormConfirmations();
        this.initDeleteButtons();
    },

    show(options) {
        const {
            title = 'Konfirmasi',
            message = 'Apakah Anda yakin?',
            confirmText = 'Konfirmasi',
            warning = null,
            onConfirm = null,
            form = null,
            canDelete = true
        } = options;

        this.modalTitle.textContent = title;
        this.modalMessage.innerHTML = message;
        this.modalConfirmBtn.textContent = confirmText;
        this.currentForm = form;
        this.currentCallback = onConfirm;

        // Handle warning
        if (warning) {
            this.modalWarning.style.display = 'block';
            this.modalWarningText.innerHTML = warning;
        } else {
            this.modalWarning.style.display = 'none';
        }

        // PERBAIKAN: Sembunyikan tombol konfirmasi jika tidak bisa dihapus
        if (canDelete) {
            this.modalConfirmBtn.style.display = 'inline-block';
        } else {
            this.modalConfirmBtn.style.display = 'none';
        }

        // Ubah text tombol cancel jika tidak bisa delete
        if (!canDelete) {
            this.modalCancelBtn.textContent = 'Tutup';
        } else {
            this.modalCancelBtn.textContent = 'Batal';
        }

        this.modal.style.display = 'flex';
    },

    close() {
        this.modal.style.display = 'none';
        this.currentForm = null;
        this.currentCallback = null;
        // Reset tombol
        this.modalConfirmBtn.style.display = 'inline-block';
        this.modalCancelBtn.textContent = 'Batal';
    },

    confirm() {
        if (this.currentForm) {
            this.currentForm.submit();
        } else if (this.currentCallback) {
            this.currentCallback();
        }
        this.close();
    },

    // Initialize form dengan class 'confirm-form'
    initFormConfirmations() {
        document.addEventListener('submit', (e) => {
            const form = e.target;
            
            // Cek apakah form memiliki class 'confirm-form'
            if (form.classList.contains('confirm-form')) {
                e.preventDefault();
                
                const title = form.dataset.confirmTitle || 'Konfirmasi Perubahan';
                const message = form.dataset.confirmMessage || 'Apakah Anda yakin ingin menyimpan perubahan ini?';
                const confirmText = form.dataset.confirmText || 'Ya, Simpan';
                
                this.show({
                    title,
                    message,
                    confirmText,
                    form
                });
            }
        });
    },

    // Initialize tombol delete dengan class 'delete-btn'
    initDeleteButtons() {
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.delete-btn');
            if (!btn) return;

            e.preventDefault();
            
            const itemName = btn.dataset.itemName || 'item ini';
            const itemType = btn.dataset.itemType || 'data';
            const relatedCount = btn.dataset.relatedCount || 0;
            const relatedType = btn.dataset.relatedType || 'item';
            const formId = btn.dataset.formId;
            
            const form = document.getElementById(formId);
            if (!form) {
                console.error('Form tidak ditemukan:', formId);
                return;
            }

            let warning = null;
            let canDelete = true;

            if (parseInt(relatedCount) > 0) {
                warning = `${itemType} ini masih digunakan oleh <strong>${relatedCount} ${relatedType}</strong>. Anda tidak dapat menghapusnya sampai data terkait dihapus terlebih dahulu.`;
                canDelete = false;
            }

            this.show({
                title: `Hapus ${itemType}`,
                message: `Apakah Anda yakin ingin menghapus ${itemType} <strong>"${itemName}"</strong>?`,
                confirmText: 'Ya, Hapus',
                warning,
                form,
                canDelete  // PERBAIKAN: Pass canDelete ke show()
            });
        });
    }
};

// Initialize saat DOM ready
document.addEventListener('DOMContentLoaded', () => {
    UniversalModal.init();
});

// PRODUCT.JS - Gabungan Create & Edit
// Konstanta
const MAX_GALLERY_IMAGES = 3;
let galleryIndex = 0;
let deletedGalleryIds = [];

function previewMainImage(event) {
    const reader = new FileReader();
    const preview = document.getElementById('main_image_preview');
    
    reader.onload = function() {
        preview.src = reader.result;
        preview.style.display = 'block';
    };
    
    if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
}

function getTotalGalleryCount() {
    // Cek apakah ada existing gallery (untuk edit mode)
    const existingGallery = document.getElementById('existing-gallery');
    const existingCount = existingGallery 
        ? document.querySelectorAll('#existing-gallery .gallery-item:not(.pending-delete)').length 
        : 0;
    
    // Hitung gambar baru yang dipilih
    const newCount = document.getElementById('gallery_preview_container').children.length;
    
    return existingCount + newCount;
}

function addGalleryImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    // Cek total jumlah gambar
    const totalCount = getTotalGalleryCount();
    
    if (totalCount >= MAX_GALLERY_IMAGES) {
        alert(`Maksimal ${MAX_GALLERY_IMAGES} foto galeri total!`);
        event.target.value = '';
        return;
    }
    
    const reader = new FileReader();
    const container = document.getElementById('gallery_preview_container');
    const filesContainer = document.getElementById('gallery_files_container');
    const currentIndex = galleryIndex++;
    
    reader.onload = function(e) {
        // Create preview
        const div = document.createElement('div');
        div.className = 'gallery-preview-item';
        div.id = `gallery_preview_${currentIndex}`;
        div.innerHTML = `
            <img src="${e.target.result}" alt="Gallery ${currentIndex + 1}">
            <button type="button" class="gallery-remove-btn" onclick="removeNewGalleryImage(${currentIndex})">
                <i class="fas fa-times"></i>
                <span>Hapus</span>
            </button>
        `;
        container.appendChild(div);
        
        // Create hidden file input
        const fileInput = document.createElement('input');
        fileInput.type = 'file';
        fileInput.name = 'gallery_images[]';
        fileInput.id = `gallery_file_${currentIndex}`;
        fileInput.style.display = 'none';
        
        // Transfer file to new input
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        fileInput.files = dataTransfer.files;
        
        filesContainer.appendChild(fileInput);
        
        updateGalleryCount();
        checkGalleryLimit();
    };
    
    reader.readAsDataURL(file);
    
    // Reset input untuk bisa pilih file yang sama lagi
    event.target.value = '';
}


function removeNewGalleryImage(index) {
    // Remove preview
    const preview = document.getElementById(`gallery_preview_${index}`);
    if (preview) {
        preview.style.transition = 'all 0.3s';
        preview.style.opacity = '0';
        preview.style.transform = 'scale(0.8)';
        
        setTimeout(() => {
            preview.remove();
            updateGalleryCount();
            checkGalleryLimit();
        }, 300);
    }
    
    // Remove file input
    const fileInput = document.getElementById(`gallery_file_${index}`);
    if (fileInput) {
        fileInput.remove();
    }
}

function updateGalleryCount() {
    const container = document.getElementById('gallery_preview_container');
    const newCount = container.children.length;
    
    // Cek apakah sedang di mode edit atau create
    const isEditMode = document.getElementById('existing-gallery') !== null;
    
    if (isEditMode) {
        // Mode Edit - tampilkan info gambar baru dan total
        const countDiv = document.getElementById('new_gallery_count');
        const countText = document.getElementById('new_count_text');
        
        if (countDiv && countText) {
            if (newCount > 0) {
                countDiv.style.display = 'block';
                const totalCount = getTotalGalleryCount();
                countText.textContent = `${newCount} gambar baru (total: ${totalCount}/${MAX_GALLERY_IMAGES})`;
            } else {
                countDiv.style.display = 'none';
            }
        }
    } else {
        // Mode Create - tampilkan info gambar yang dipilih
        const countDiv = document.getElementById('gallery_count');
        const countText = document.getElementById('count_text');
        
        if (countDiv && countText) {
            if (newCount > 0) {
                countDiv.style.display = 'block';
                countText.textContent = `${newCount} gambar dipilih (maks. ${MAX_GALLERY_IMAGES})`;
            } else {
                countDiv.style.display = 'none';
            }
        }
    }
}

function markGalleryForDeletion(id) {
    const item = document.getElementById(`gallery-${id}`);
    if (!item) return;
    
    if (item.classList.contains('pending-delete')) {
        // Batalkan penghapusan
        item.classList.remove('pending-delete');
        const index = deletedGalleryIds.indexOf(id);
        if (index > -1) {
            deletedGalleryIds.splice(index, 1);
        }
        
        // Ubah tombol kembali ke "Hapus"
        const btn = item.querySelector('.gallery-delete-btn');
        btn.innerHTML = '<i class="fas fa-trash"></i><span>Hapus</span>';
        btn.style.backgroundColor = '#dc3545';
    } else {
        // Tandai untuk dihapus
        item.classList.add('pending-delete');
        deletedGalleryIds.push(id);
        
        // Ubah tombol menjadi "Batal"
        const btn = item.querySelector('.gallery-delete-btn');
        btn.innerHTML = '<i class="fas fa-undo"></i><span>Batal</span>';
        btn.style.backgroundColor = '#6c757d';
    }
    
    // Update hidden input
    const deletedInput = document.getElementById('deleted_galleries');
    if (deletedInput) {
        deletedInput.value = deletedGalleryIds.join(',');
    }
    
    checkGalleryLimit();
    updateGalleryCount();
}

function checkGalleryLimit() {
    const totalCount = getTotalGalleryCount();
    const galleryBtn = document.getElementById('gallery_btn');
    
    if (!galleryBtn) return;
    
    if (totalCount >= MAX_GALLERY_IMAGES) {
        galleryBtn.disabled = true;
        galleryBtn.style.opacity = '0.5';
        galleryBtn.style.cursor = 'not-allowed';
    } else {
        galleryBtn.disabled = false;
        galleryBtn.style.opacity = '1';
        galleryBtn.style.cursor = 'pointer';
    }
}


document.addEventListener('DOMContentLoaded', function() {
    checkGalleryLimit();
    
    // Reset variabel untuk mode edit
    const isEditMode = document.getElementById('existing-gallery') !== null;
    if (isEditMode) {
        deletedGalleryIds = [];
        galleryIndex = 0;
    }
});

// Toogle Sidebar
const sidebar = document.querySelector('.sidebar');
const mainContent = document.querySelector('.main-content');
const sidebarToggle = document.getElementById('sidebarToggle');

sidebarToggle.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    mainContent.classList.toggle('sidebar-collapsed');
});

// LOGOUT
const logoutBtn = document.querySelector('.dropdown-item.logout');
const modal = document.getElementById('universalModal');
const modalTitle = document.getElementById('modalTitle');
const modalMessage = document.getElementById('modalMessage');
const modalCancelBtn = document.getElementById('modalCancelBtn');
const modalConfirmBtn = document.getElementById('modalConfirmBtn');

let logoutForm = null;

logoutBtn.addEventListener('click', function(e) {
    e.preventDefault(); // cegah submit langsung
    logoutForm = this.closest('form'); // simpan form logout
    modalTitle.textContent = 'Konfirmasi Logout';
    modalMessage.textContent = 'Apakah Anda yakin ingin logout?';
    modal.style.display = 'flex'; // tampilkan modal
});

// Tombol batal modal
modalCancelBtn.addEventListener('click', function() {
    modal.style.display = 'none';
});

// Tombol konfirmasi modal
modalConfirmBtn.addEventListener('click', function() {
    if(logoutForm) {
        logoutForm.submit(); // submit form logout
    }
});

// Klik di luar modal untuk menutup
window.addEventListener('click', function(e) {
    if (e.target === modal) {
        modal.style.display = 'none';
    }
});