<?php
$title = 'Settings - E-Stamp Online';
$page_title = 'Settings';
$description = 'Admin settings and user management';

// Check if user is admin (only username 'admin' is admin)
$user = getCurrentUser();
$isAdmin = $user && $user['username'] === 'admin';
if (!$isAdmin) {
    header('Location: /dashboard');
    exit;
}
?>

<div class="settings-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-cog me-3"></i>Settings
        </h1>
        <p class="page-subtitle">Manage system settings and user accounts</p>
    </div>

    <!-- User Management Section -->
    <div class="user-management-section">
        <div class="section-header">
            <div class="section-icon">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="section-title">User Management</h3>
            <button class="btn-add-user" onclick="openAddUserModal()">
                <i class="fas fa-plus me-2"></i>Add New User
            </button>
        </div>

        <div class="section-content">
                <!-- User Search and Filters -->
                <div class="user-filters">
                    <div class="filter-row">
                        <div class="search-group">
                            <label for="user-search" class="filter-label">Search Users</label>
                            <div class="search-input-container">
                                <input type="text" id="user-search" class="search-input" placeholder="Search by name, email, or username...">
                                <button class="btn-search" onclick="searchUsers()">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        
                        
                        <div class="filter-group">
                            <label for="status-filter" class="filter-label">Filter by Status</label>
                            <select id="status-filter" class="filter-select" onchange="filterUsers()">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="table-container">
                    <table class="users-table" id="users-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="users-table-body">
                            <!-- Users will be loaded dynamically -->
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination-section">
                    <div class="pagination-info">
                        <span>Showing 1-10 of 25 users</span>
                    </div>
                    <div class="pagination-controls">
                        <button class="btn-pagination" disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <span class="page-indicator">1</span>
                        <button class="btn-pagination">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Settings Tab -->
    <div class="tab-content" id="system-tab">
        <div class="settings-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-server"></i>
                </div>
                <h3 class="section-title">System Settings</h3>
            </div>
            
            <div class="section-content">
                <div class="settings-grid">
                    <div class="setting-group">
                        <label class="setting-label">System Name</label>
                        <input type="text" class="setting-input" value="E-Stamp Online System">
                    </div>
                    
                    <div class="setting-group">
                        <label class="setting-label">Default Language</label>
                        <select class="setting-select">
                            <option value="en">English</option>
                            <option value="ur">Urdu</option>
                        </select>
                    </div>
                    
                    <div class="setting-group">
                        <label class="setting-label">Session Timeout (minutes)</label>
                        <input type="number" class="setting-input" value="30">
                    </div>
                    
                    <div class="setting-group">
                        <label class="setting-label">Max Login Attempts</label>
                        <input type="number" class="setting-input" value="5">
                    </div>
                </div>
                
                <div class="settings-actions">
                    <button class="btn-save-settings">
                        <i class="fas fa-save me-2"></i>Save Settings
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Security Tab -->
    <div class="tab-content" id="security-tab">
        <div class="settings-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="section-title">Security Settings</h3>
            </div>
            
            <div class="section-content">
                <div class="security-settings">
                    <div class="security-group">
                        <h4>Password Policy</h4>
                        <div class="setting-group">
                            <label class="setting-label">Minimum Password Length</label>
                            <input type="number" class="setting-input" value="8">
                        </div>
                        
                        <div class="setting-group">
                            <label class="setting-label">Require Special Characters</label>
                            <div class="checkbox-group">
                                <label class="checkbox-option">
                                    <input type="checkbox" checked>
                                    <span class="checkbox-custom"></span>
                                    <span class="checkbox-label">Enable</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="security-group">
                        <h4>Access Control</h4>
                        <div class="setting-group">
                            <label class="setting-label">IP Whitelist</label>
                            <textarea class="setting-textarea" placeholder="Enter IP addresses (one per line)"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="settings-actions">
                    <button class="btn-save-settings">
                        <i class="fas fa-save me-2"></i>Save Security Settings
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i>Add New User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addUserForm">
                    <div class="form-grid">
                        <div class="form-column">
                            <div class="form-group">
                                <label for="new_username" class="form-label required">Username</label>
                                <input type="text" id="new_username" name="username" class="form-input" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="new_email" class="form-label required">Email</label>
                                <input type="email" id="new_email" name="email" class="form-input" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="new_password" class="form-label required">Password</label>
                                <input type="password" id="new_password" name="password" class="form-input" required>
                            </div>
                        </div>
                        
                        <div class="form-column">
                            <div class="form-group">
                                <label for="new_fullname" class="form-label required">Full Name</label>
                                <input type="text" id="new_fullname" name="fullname" class="form-input" required>
                            </div>
                            
                            
                            <div class="form-group">
                                <label for="new_status" class="form-label">Status</label>
                                <select id="new_status" name="status" class="form-select">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveNewUser()">
                    <i class="fas fa-save me-2"></i>Create User
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit me-2"></i>Edit User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <input type="hidden" id="edit_user_id" name="user_id">
                    <div class="form-grid">
                        <div class="form-column">
                            <div class="form-group">
                                <label for="edit_username" class="form-label required">Username</label>
                                <input type="text" id="edit_username" name="username" class="form-input" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_email" class="form-label required">Email</label>
                                <input type="email" id="edit_email" name="email" class="form-input" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="edit_password" class="form-label">New Password (leave blank to keep current)</label>
                                <input type="password" id="edit_password" name="password" class="form-input">
                            </div>
                        </div>
                        
                        <div class="form-column">
                            <div class="form-group">
                                <label for="edit_fullname" class="form-label required">Full Name</label>
                                <input type="text" id="edit_fullname" name="fullname" class="form-input" required>
                            </div>
                            
                            
                            <div class="form-group">
                                <label for="edit_status" class="form-label">Status</label>
                                <select id="edit_status" name="status" class="form-select">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="updateUser()">
                    <i class="fas fa-save me-2"></i>Update User
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Load users when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadUsers();
});
</script>
