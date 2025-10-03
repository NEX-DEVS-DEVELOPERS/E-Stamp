<div class="dashboard-container">
    <div class="dashboard-header">
        <h1 class="dashboard-title">E-Stamp Management Portal</h1>
        <p class="dashboard-subtitle">Welcome back, <?php echo htmlspecialchars($user['fullname'] ?? $user['username'] ?? 'User'); ?></p>
    </div>
    
    <div class="dashboard-grid">
        <!-- Low Denomination Stamp Issuance -->
        <div class="dashboard-card" data-feature="stamp-issuance">
            <div class="card-icon">
                <img src="/images/icon_low-denomination-stamp-issuance.png" alt="Low Denomination Stamp Issuance" class="icon-image">
                <div class="click-indicator">
                    <div class="cursor-icon"></div>
                </div>
            </div>
            <div class="card-content">
                <h3 class="card-title">Low Denomination Stamp Issuance</h3>
                <p class="card-description">Issue Low Denomination Stamps to Citizen.</p>
            </div>
        </div>
        
        <!-- View Reports -->
        <div class="dashboard-card" data-feature="view-reports">
            <div class="card-icon">
                <img src="/images/icon_view-report.png" alt="View Reports" class="icon-image">
                <div class="click-indicator">
                    <div class="cursor-icon"></div>
                </div>
            </div>
            <div class="card-content">
                <h3 class="card-title">View Reports</h3>
                <p class="card-description">View Issued Stamps and Stock Report</p>
            </div>
        </div>
        
        <!-- Verify/Re-print Issued Stamp -->
        <div class="dashboard-card" data-feature="verify-stamp">
            <div class="card-icon">
                <img src="/images/icon_vendor-account-hover.png" alt="Verify/Re-print Issued Stamp" class="icon-image">
                <div class="click-indicator">
                    <div class="cursor-icon"></div>
                </div>
            </div>
            <div class="card-content">
                <h3 class="card-title">Verify/Re-print Issued Stamp</h3>
                <p class="card-description">Verify or Re-print existing Issued Low Denomination Stamp</p>
            </div>
        </div>
    </div>
</div>
