/**
 * CRTS - Complaint Registration & Tracking System
 * Main JavaScript
 */

// Initialize on document ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    initTooltips();
    
    // Initialize toasts
    initToasts();
    
    // Initialize dark mode
    initDarkMode();
    
    // Initialize mobile menu
    initMobileMenu();
    
    // Initialize datatables
    initDataTables();
    
    // Initialize file upload preview
    initFileUpload();
    
    // Initialize confirm dialogs
    initConfirmDialogs();
});

// Tooltip Initialization
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function(tooltipTriggerEl) {
        // Bootstrap tooltips would be initialized here if using Bootstrap JS
    });
}

// Toast Notifications
function initToasts() {
    // Check for toast in session and display
    const toastData = document.getElementById('toast-data');
    if (toastData) {
        const toast = JSON.parse(toastData.textContent);
        showToast(toast.message, toast.type);
    }
}

function showToast(message, type = 'info') {
    const toastContainer = document.querySelector('.toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icons = {
        success: 'bi-check-circle-fill',
        error: 'bi-x-circle-fill',
        warning: 'bi-exclamation-triangle-fill',
        info: 'bi-info-circle-fill'
    };
    
    toast.innerHTML = `
        <i class="bi toast-icon ${icons[type] || icons.info}"></i>
        <div class="toast-content">
            <div class="toast-message">${message}</div>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        toast.style.animation = 'slideIn 0.3s ease reverse';
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

function createToastContainer() {
    const container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
    return container;
}

// Dark Mode Toggle
function initDarkMode() {
    const darkModeToggle = document.getElementById('darkModeToggle');
    const savedTheme = localStorage.getItem('theme');
    
    if (savedTheme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
    
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', function() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            if (newTheme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
            } else {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
            }
        });
    }
}

// Mobile Menu
function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
        
        // Close sidebar when clicking outside
        document.addEventListener('click', function(e) {
            if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });
    }
}

// DataTables Initialization
function initDataTables() {
    const dataTables = document.querySelectorAll('.data-table');
    dataTables.forEach(function(table) {
        // Basic functionality - in production, use DataTables.js
        table.style.display = 'table';
    });
}

// File Upload Preview
function initFileUpload() {
    const fileInputs = document.querySelectorAll('.file-upload-input');
    
    fileInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.querySelector(this.dataset.preview);
            
            if (file && preview) {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            }
            
            // Update file name display
            const fileNameDisplay = document.querySelector(`[data-file-name="${this.id}"]`);
            if (fileNameDisplay) {
                fileNameDisplay.textContent = file.name || 'No file chosen';
            }
        });
    });
}

// Confirm Dialogs
function initConfirmDialogs() {
    const confirmButtons = document.querySelectorAll('[data-confirm]');
    
    confirmButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            const message = this.dataset.confirm || 'Are you sure?';
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });
}

// AJAX Form Submit
function ajaxSubmit(formId, callback) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const url = form.action || window.location.href;
        
        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (callback) callback(data);
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred. Please try again.', 'error');
        });
    });
}

// Global Search Functionality - Auto-init all .search-input
function initGlobalSearch() {
    document.querySelectorAll('.search-input').forEach(function(input) {
        const table = input.closest('.card')?.querySelector('table') || document.querySelector('table');
        if (!table) return;
        
        input.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr');
            
            let visibleCount = 0;
            
            rows.forEach(function(row) {
                const text = row.textContent.toLowerCase();
                const matches = text.includes(filter);
                row.style.display = matches ? '' : 'none';
                if (matches) visibleCount++;
            });
            
            // Show/hide no results
            const noResults = table.parentElement.querySelector('.no-results');
            if (noResults) {
                noResults.style.display = visibleCount === 0 && filter ? 'block' : 'none';
            }
        });
        
        // Debounce for performance
        let timeout;
        input.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {}, 300);
        });
    });
}

// Initialize global search
document.addEventListener('DOMContentLoaded', initGlobalSearch);

// Filter Functionality
function applyFilters(formId) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    form.addEventListener('change', function() {
        // Submit form on filter change
        const url = new URL(window.location.href);
        const formData = new FormData(form);
        
        formData.forEach((value, key) => {
            if (value) {
                url.searchParams.set(key, value);
            } else {
                url.searchParams.delete(key);
            }
        });
        
        window.location.href = url.toString();
    });
}

// Complaint Status Progress
function updateStatusProgress(statusId) {
    const statusSteps = document.querySelectorAll('.status-step');
    const statusOrder = ['STS001', 'STS002', 'STS003', 'STS004', 'STS005', 'STS006', 'STS007'];
    const currentIndex = statusOrder.indexOf(statusId);
    
    statusSteps.forEach(function(step, index) {
        if (index <= currentIndex) {
            step.classList.add('active');
            if (index < currentIndex) {
                step.classList.add('completed');
            }
        } else {
            step.classList.remove('active', 'completed');
        }
    });
}

// Rating Stars
function initRatingStars() {
    const ratingInputs = document.querySelectorAll('.rating-input');
    
    ratingInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            const rating = this.value;
            const stars = this.closest('.rating-container').querySelectorAll('.star');
            
            stars.forEach(function(star, index) {
                if (index < rating) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
        });
    });
    
    // Star hover effect
    const stars = document.querySelectorAll('.star');
    stars.forEach(function(star) {
        star.addEventListener('mouseover', function() {
            const rating = parseInt(this.dataset.rating);
            stars.forEach(function(s, index) {
                if (index < rating) {
                    s.classList.add('hover');
                } else {
                    s.classList.remove('hover');
                }
            });
        });
        
        star.addEventListener('mouseout', function() {
            stars.forEach(function(s) {
                s.classList.remove('hover');
            });
        });
    });
}

// Export to CSV
function exportToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(function(row) {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        
        cols.forEach(function(col) {
            // Remove action buttons and get text content
            const text = col.textContent.trim().replace(/"/g, '""');
            rowData.push(`"${text}"`);
        });
        
        csv.push(rowData.join(','));
    });
    
    const csvFile = new Blob([csv.join('\n')], { type: 'text/csv' });
    const downloadLink = document.createElement('a');
    downloadLink.download = filename || 'export.csv';
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

// Pagination
function goToPage(page) {
    const url = new URL(window.location.href);
    url.searchParams.set('page_num', page);
    window.location.href = url.toString();
}

// Notification Mark as Read
function markAsRead(notificationId) {
    fetch(`?page=api/notifications&action=mark_read&id=${notificationId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const notification = document.querySelector(`[data-notification-id="${notificationId}"]`);
                if (notification) {
                    notification.classList.remove('unread');
                }
            }
        });
}

// Auto-refresh (for admin dashboards)
function autoRefresh(interval = 30000) {
    setInterval(function() {
        const currentPage = window.location.href;
        if (currentPage.includes('admin/dashboard') || currentPage.includes('staff/dashboard')) {
            window.location.reload();
        }
    }, interval);
}

// Complaint Tracking
function trackComplaint(complaintId) {
    window.location.href = `?page=user/complaint-details&id=${complaintId}`;
}

// Utility: Format Date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Utility: Format DateTime
function formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Utility: Time Ago
function timeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = (now - date) / 1000;
    
    const intervals = {
        year: 31536000,
        month: 2592000,
        week: 604800,
        day: 86400,
        hour: 3600,
        minute: 60
    };
    
    for (const [unit, seconds] of Object.entries(intervals)) {
        const interval = Math.floor(diff / seconds);
        if (interval >= 1) {
            return `${interval} ${unit}${interval > 1 ? 's' : ''} ago`;
        }
    }
    
    return 'Just now';
}

let complaintDeleteModalInstance = null;

function getComplaintDeleteModal() {
    if (typeof bootstrap === 'undefined' || !bootstrap.Modal) {
        return null;
    }

    let modalElement = document.getElementById('complaintDeleteConfirmModal');
    if (!modalElement) {
        const modalHtml = `
            <div class="modal fade" id="complaintDeleteConfirmModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-danger">
                                <i class="bi bi-trash me-2"></i>Confirm Delete
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete this complaint?</p>
                            <div class="alert alert-warning mb-3">
                                <strong id="complaintDeleteModalId"></strong><br>
                                <small id="complaintDeleteModalDetails"></small>
                            </div>
                            <p class="text-danger mb-0"><small>This action cannot be undone.</small></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-danger" id="complaintDeleteConfirmBtn">Delete Complaint</button>
                        </div>
                    </div>
                </div>
            </div>`;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        modalElement = document.getElementById('complaintDeleteConfirmModal');
    }

    if (!complaintDeleteModalInstance) {
        complaintDeleteModalInstance = new bootstrap.Modal(modalElement);
    }

    return {
        element: modalElement,
        instance: complaintDeleteModalInstance
    };
}

function showComplaintDeleteModal(options) {
    const config = options || {};
    const modal = getComplaintDeleteModal();
    if (!modal) {
        const complaintIdText = config.complaintId ? `Complaint #${config.complaintId}` : 'this complaint';
        const complaintDetailsText = config.complaintDetails ? `\n\n${config.complaintDetails}` : '';
        const confirmed = window.confirm(`Are you sure you want to delete ${complaintIdText}?${complaintDetailsText}\n\nThis action cannot be undone.`);
        if (confirmed && typeof config.onConfirm === 'function') {
            config.onConfirm();
        }
        return;
    }

    const modalElement = modal.element;
    const confirmButton = modalElement.querySelector('#complaintDeleteConfirmBtn');
    const complaintIdText = config.complaintId ? `Complaint #${config.complaintId}` : 'Selected complaint';
    const complaintDetailsText = config.complaintDetails || 'This complaint will be permanently deleted.';

    modalElement.querySelector('#complaintDeleteModalId').textContent = complaintIdText;
    modalElement.querySelector('#complaintDeleteModalDetails').textContent = complaintDetailsText;

    const replacementButton = confirmButton.cloneNode(true);
    replacementButton.textContent = config.confirmLabel || 'Delete Complaint';
    confirmButton.parentNode.replaceChild(replacementButton, confirmButton);

    replacementButton.addEventListener('click', function() {
        if (typeof config.onConfirm === 'function') {
            config.onConfirm();
        }
        modal.instance.hide();
    }, { once: true });

    modal.instance.show();
}

function deleteComplaintRequest(action, complaintId, handlers = {}) {
    const nonce = Date.now().toString();
    const formData = new FormData();
    formData.append('action', action);
    formData.append('complaint_id', complaintId);
    formData.append('nonce', nonce);

    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            if (typeof handlers.onSuccess === 'function') {
                handlers.onSuccess(data);
            }
        } else {
            showToast(data.message || 'Delete failed', 'error');
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
        showToast('An error occurred while deleting. Please try again.', 'error');
    });
}

// User Delete Complaint - Universal function for dashboard and my-complaints
function userDeleteComplaintConfirm(complaintId, callback = null, row = null) {
    const deleteButton = document.querySelector(`.user-delete-btn[data-complaint-id="${complaintId}"]`);
    const targetRow = row || (deleteButton ? deleteButton.closest('tr') : null);

    deleteComplaintRequest('delete_user_complaint', complaintId, {
        onSuccess: function() {
            if (targetRow) {
                targetRow.style.transition = 'opacity 0.3s ease';
                targetRow.style.opacity = '0';
                setTimeout(() => {
                    targetRow.remove();
                    if (typeof callback === 'function') {
                        callback();
                    }
                }, 300);
            } else if (typeof callback === 'function') {
                callback();
            }
        }
    });
}

// Delete Complaint Confirmation (Admin All Complaints page)
function deleteComplaintConfirm(complaintId) {
    deleteComplaintRequest('delete', complaintId, {
        onSuccess: function() {
            window.location.reload();
        }
    });
}

// Staff Delete Complaint - Assigned complaints
function staffDeleteComplaintConfirm(complaintId, row = null) {
    const deleteButton = document.querySelector(`.staff-delete-btn[data-complaint-id="${complaintId}"]`);
    const targetRow = row || (deleteButton ? deleteButton.closest('tr') : null);

    deleteComplaintRequest('delete_staff_complaint', complaintId, {
        onSuccess: function() {
            if (targetRow) {
                targetRow.style.transition = 'opacity 0.3s ease';
                targetRow.style.opacity = '0';
                setTimeout(() => targetRow.remove(), 300);
            }
        }
    });
}

function openComplaintDeletePopup(button) {
    if (!button) {
        return false;
    }

    const complaintId = button.getAttribute('data-complaint-id') || '';
    const complaintTitle = button.getAttribute('data-complaint-title') || 'No complaint details available';
    const details = complaintTitle.trim() || 'No complaint details available';
    const row = button.closest('tr');

    let onConfirm = null;
    if (button.classList.contains('user-delete-btn')) {
        onConfirm = function() {
            userDeleteComplaintConfirm(complaintId, null, row);
        };
    } else if (button.classList.contains('admin-delete-btn')) {
        onConfirm = function() {
            deleteComplaintConfirm(complaintId);
        };
    } else if (button.classList.contains('staff-delete-btn')) {
        onConfirm = function() {
            staffDeleteComplaintConfirm(complaintId, row);
        };
    }

    showComplaintDeleteModal({
        complaintId: complaintId,
        complaintDetails: details,
        confirmLabel: 'Delete Complaint',
        onConfirm: onConfirm
    });

    return false;
}

// Initialize rating stars on load
document.addEventListener('DOMContentLoaded', initRatingStars);
