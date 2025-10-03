<?php
$title = 'Profile - E-Stamp Online';
$page_title = 'Profile';
$description = 'User profile management';
?>

<div class="profile-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-user me-3"></i>Profile
        </h1>
        <p class="page-subtitle">Manage your account information and preferences</p>
    </div>

    <!-- Profile content -->
    <div class="profile-content">
        <!-- Personal Information Section -->
        <div class="profile-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-user me-2"></i>Personal Information
                </h3>
            </div>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-item">
                        <label class="info-label">Username</label>
                        <div class="info-value"><?php echo htmlspecialchars($user['username'] ?? 'N/A'); ?></div>
                    </div>
                    <div class="info-item">
                        <label class="info-label">Full Name</label>
                        <div class="info-value"><?php echo htmlspecialchars($user['fullname'] ?? 'N/A'); ?></div>
                    </div>
                    <div class="info-item">
                        <label class="info-label">Email</label>
                        <div class="info-value"><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></div>
                    </div>
                    <div class="info-item">
                        <label class="info-label">Status</label>
                        <div class="info-value">
                            <span class="status-badge status-<?php echo htmlspecialchars($user['status'] ?? 'inactive'); ?>">
                                <?php echo ucfirst(htmlspecialchars($user['status'] ?? 'inactive')); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vendor Information Section -->
        <div class="profile-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-building me-2"></i>Vendor Information
                </h3>
                <p class="section-subtitle">This information will appear on your printed stamps</p>
            </div>
            <div class="section-content">
                <form id="vendorInfoForm" class="vendor-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="vendor_name" class="form-label">Vendor Name</label>
                            <input type="text" id="vendor_name" name="vendor_name" class="form-input" 
                                   value="<?php echo htmlspecialchars($user['vendor_name'] ?? ''); ?>" 
                                   placeholder="Enter vendor name">
                        </div>
                        
                        <div class="form-group">
                            <label for="vendor_code" class="form-label">Vendor Code</label>
                            <input type="text" id="vendor_code" name="vendor_code" class="form-input" 
                                   value="<?php echo htmlspecialchars($user['vendor_code'] ?? ''); ?>" 
                                   placeholder="e.g., PB-LHR-438">
                        </div>
                        
                        <div class="form-group">
                            <label for="vendor_location" class="form-label">Vendor Location</label>
                            <input type="text" id="vendor_location" name="vendor_location" class="form-input" 
                                   value="<?php echo htmlspecialchars($user['vendor_location'] ?? ''); ?>" 
                                   placeholder="e.g., Wapda Town Lahore">
                        </div>
                        
                        <div class="form-group">
                            <label for="vendor_phone" class="form-label">Vendor Phone</label>
                            <input type="tel" id="vendor_phone" name="vendor_phone" class="form-input" 
                                   value="<?php echo htmlspecialchars($user['vendor_phone'] ?? ''); ?>" 
                                   placeholder="Enter phone number">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="resetVendorForm()">Reset</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Vendor Information
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.profile-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.page-header {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e0e0e0;
}

.page-title {
    color: #2c3e50;
    font-size: 2.5rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
}

.page-title i {
    color: #4caf50;
}

.page-subtitle {
    color: #7f8c8d;
    font-size: 1.1rem;
    margin: 10px 0 0 0;
}

.profile-content {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.profile-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.section-header {
    background: #f8f9fa;
    padding: 20px 30px;
    border-bottom: 1px solid #e0e0e0;
}

.section-title {
    color: #2c3e50;
    font-size: 1.3rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
}

.section-title i {
    color: #4caf50;
}

.section-subtitle {
    color: #7f8c8d;
    font-size: 0.9rem;
    margin: 5px 0 0 0;
}

.section-content {
    padding: 30px;
}

/* Personal Information Styles */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-label {
    color: #7f8c8d;
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    color: #2c3e50;
    font-size: 1rem;
    font-weight: 500;
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-inactive {
    background: #f8d7da;
    color: #721c24;
}

/* Vendor Form Styles */
.vendor-form {
    max-width: 800px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-label {
    color: #2c3e50;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-input {
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    font-size: 1rem;
    color: #2c3e50;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.form-input:focus {
    outline: none;
    border-color: #4caf50;
    box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
}

.form-input::placeholder {
    color: #bdc3c7;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    text-decoration: none;
}

.btn-primary {
    background: #4caf50;
    color: white;
}

.btn-primary:hover {
    background: #45a049;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-1px);
}

/* Responsive design */
@media (max-width: 768px) {
    .profile-container {
        padding: 15px;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .section-header {
        padding: 15px 20px;
    }
    
    .section-content {
        padding: 20px;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
// Vendor form functionality
document.addEventListener('DOMContentLoaded', function() {
    const vendorForm = document.getElementById('vendorInfoForm');
    
    if (vendorForm) {
        vendorForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveVendorInfo();
        });
    }
});

function saveVendorInfo() {
    const form = document.getElementById('vendorInfoForm');
    const formData = new FormData(form);
    
    // Show loading
    showLoading();
    
    // Make API call to save vendor information
    fetch('/profile/update-vendor', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification('Vendor information saved successfully!', 'success');
        } else {
            showNotification(data.message || 'Error saving vendor information', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error saving vendor information: ' + error.message, 'error');
    });
}

function resetVendorForm() {
    const form = document.getElementById('vendorInfoForm');
    form.reset();
    showNotification('Form reset to original values', 'info');
}

// Utility functions (if not already defined)
function showLoading() {
    // Add loading indicator
    const loadingDiv = document.createElement('div');
    loadingDiv.id = 'loading-indicator';
    loadingDiv.innerHTML = '<div class="loading-spinner">Saving...</div>';
    loadingDiv.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    `;
    document.body.appendChild(loadingDiv);
}

function hideLoading() {
    const loadingDiv = document.getElementById('loading-indicator');
    if (loadingDiv) {
        loadingDiv.remove();
    }
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 6px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;
    
    // Set background color based on type
    switch(type) {
        case 'success':
            notification.style.background = '#4caf50';
            break;
        case 'error':
            notification.style.background = '#f44336';
            break;
        case 'info':
            notification.style.background = '#2196f3';
            break;
        default:
            notification.style.background = '#6c757d';
    }
    
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
