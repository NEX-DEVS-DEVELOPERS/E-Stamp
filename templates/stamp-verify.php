<?php
// Verify/Re-print Issued Stamp Page
$page_title = $page_title ?? 'Verify/Re-print Issued Stamp';
?>

<div class="stamp-verify-page">
    <!-- Search Stamp Section -->
    <div class="search-section">
        <div class="section-header">
            <div class="section-icon">
                <i class="fas fa-search"></i>
            </div>
            <h3 class="section-title">Search Stamp</h3>
        </div>
        
        <div class="search-form">
            <div class="search-input-group">
                <label for="search_input" class="search-label">Enter Serial Number or CNIC</label>
                <div class="search-input-container">
                    <input type="text" id="search_input" name="search_input" 
                           class="search-input" placeholder="PB-LHR-XXXXXXXXXXXXXX or 1234512345671" 
                           value="<?php echo htmlspecialchars($searchSerial ?? ''); ?>">
                    <button type="button" class="btn-search" onclick="searchStamp()">
                        <i class="fas fa-search"></i>
                        <span>SEARCH</span>
                    </button>
                </div>
                <div class="search-help-text">
                    <small>Enter either a stamp serial number (PB-LHR-XXXXXXXXXXXXXX) or CNIC number (1234512345671 or 12345-1234567-1)</small>
                </div>
            </div>
            
            <div id="search-message" class="search-message" style="display: none;">
                <!-- Search result message will appear here -->
            </div>
        </div>
    </div>

    <!-- Results Section (initially hidden) -->
    <div id="results-section" class="results-section" style="display: none;">
        
        <!-- Total Payable Amount Section -->
        <div class="result-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="section-title">Total Payable Amount</h3>
            </div>
            
            <div class="amount-info">
                <div class="amount-details">
                    <div class="amount-row">
                        <span class="amount-label">Total Payable Amount (Rs.):</span>
                        <span class="amount-value" id="total-amount">0</span>
                    </div>
                    <div class="amount-row">
                        <span class="amount-label">Issue Date:</span>
                        <span class="amount-value" id="issue-date">-</span>
                    </div>
                </div>
                
                <div class="status-info">
                    <div class="status-row">
                        <span class="status-label">Stamp Status:</span>
                        <span class="status-value" id="stamp-status">-</span>
                    </div>
                    <div class="status-row">
                        <span class="status-label">Stamp Delisted On / Validity:</span>
                        <span class="status-value" id="stamp-validity">-</span>
                    </div>
                </div>
            </div>
            
            <!-- Stamps Table -->
            <div class="table-container">
                <table class="stamps-table" id="stamps-table">
                    <thead>
                        <tr>
                            <th>Sr.#</th>
                            <th>Stamp Serial Number</th>
                            <th>Denomination</th>
                            <th>Purpose</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody id="stamps-table-body">
                        <!-- Stamps will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Applicant Information Section -->
        <div class="result-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-user"></i>
                </div>
                <h3 class="section-title">Applicant Information</h3>
            </div>
            
            <div class="table-container">
                <table class="applicant-table" id="applicant-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>CNIC</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody id="applicant-table-body">
                        <!-- Applicant info will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Print Button -->
        <div class="print-section">
            <button type="button" class="btn-print" onclick="printApplication()">
                <i class="fas fa-print"></i>
                <span>PRINT APPLICATION</span>
            </button>
        </div>
    </div>
</div>

<script>
// Auto-detect search type based on input format
function detectSearchType(input) {
    // Check if it looks like a serial number (starts with PB-LHR-)
    if (input.startsWith('PB-LHR-') && input.length >= 10) {
        return 'serialNumber';
    }
    
    // Check if it looks like a CNIC (format: 12345-1234567-1 or 1234512345671)
    if (/^\d{5}-\d{7}-\d{1}$/.test(input) || /^\d{13}$/.test(input)) {
        return 'cnic';
    }
    
    // Default to serial number for any other format
    return 'serialNumber';
}

// Search stamp by auto-detected type
function searchStamp() {
    const searchValue = document.getElementById('search_input').value.trim();
    
    if (!searchValue) {
        showSearchMessage('Please enter a serial number or CNIC', 'error');
        return;
    }
    
    // Auto-detect search type
    const searchType = detectSearchType(searchValue);
    
    // Validate input based on detected type
    if (searchType === 'serialNumber') {
        if (!searchValue.startsWith('PB-LHR-') || searchValue.length < 10) {
            showSearchMessage('Please enter a valid serial number (PB-LHR-XXXXXXXXXXXXXX)', 'error');
            return;
        }
    } else if (searchType === 'cnic') {
        if (!(/^\d{5}-\d{7}-\d{1}$/.test(searchValue) || /^\d{13}$/.test(searchValue))) {
            showSearchMessage('Please enter CNIC in correct format (12345-1234567-1 or 1234512345671)', 'error');
            return;
        }
    }
    
    // Show loading state
    const searchButton = document.querySelector('.btn-search');
    const originalContent = searchButton.innerHTML;
    searchButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>SEARCHING...</span>';
    searchButton.disabled = true;
    
    // Send search request
    fetch('/stamp/search', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            searchType: searchType,
            searchValue: searchValue
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayStampDetails(data.stampIssuance);
            showSearchMessage(data.message, 'success');
        } else {
            showSearchMessage(data.message, 'error');
            hideResults();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showSearchMessage('An error occurred while searching', 'error');
        hideResults();
    })
    .finally(() => {
        // Restore button state
        searchButton.innerHTML = originalContent;
        searchButton.disabled = false;
    });
}

// Display stamp details
function displayStampDetails(stampIssuance) {
    // Store stamp issuance ID for printing
    window.currentStampIssuanceId = stampIssuance.id;
    
    // Show results section
    document.getElementById('results-section').style.display = 'block';
    
    // Update total amount
    document.getElementById('total-amount').textContent = stampIssuance.total_amount;
    
    // Update issue date
    const issueDate = new Date(stampIssuance.created_at);
    document.getElementById('issue-date').textContent = formatDate(issueDate);
    
    // Update status
    document.getElementById('stamp-status').textContent = 'Stamp Issued';
    
    // Update validity (7 days from issue date)
    const validityDate = new Date(issueDate);
    validityDate.setDate(validityDate.getDate() + 7);
    document.getElementById('stamp-validity').textContent = formatDate(validityDate);
    
    // Populate stamps table
    const stampsTableBody = document.getElementById('stamps-table-body');
    stampsTableBody.innerHTML = '';
    
    stampIssuance.stamps.forEach((stamp, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${index + 1}</td>
            <td>${stamp.serialNumber}</td>
            <td>${stamp.denomination}</td>
            <td>${stamp.purpose}</td>
            <td>${stamp.reason || 'No reason provided'}</td>
        `;
        stampsTableBody.appendChild(row);
    });
    
    // Populate applicant table
    const applicantTableBody = document.getElementById('applicant-table-body');
    applicantTableBody.innerHTML = '';
    
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${stampIssuance.applicant_name}</td>
        <td>${stampIssuance.applicant_cnic}</td>
        <td>${stampIssuance.applicant_address}</td>
    `;
    applicantTableBody.appendChild(row);
}

// Hide results section
function hideResults() {
    document.getElementById('results-section').style.display = 'none';
}

// Show search message
function showSearchMessage(message, type) {
    const messageDiv = document.getElementById('search-message');
    messageDiv.textContent = message;
    messageDiv.className = `search-message ${type}`;
    messageDiv.style.display = 'block';
    
    // Auto-hide success messages after 3 seconds
    if (type === 'success') {
        setTimeout(() => {
            messageDiv.style.display = 'none';
        }, 3000);
    }
}

// Format date for display
function formatDate(date) {
    const options = {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    };
    return date.toLocaleDateString('en-GB', options);
}

// Print application
function printApplication() {
    // Store current stamp data for printing
    const stampIssuanceId = window.currentStampIssuanceId;
    if (stampIssuanceId) {
        // Open print page in new window
        window.open(`/stamp/print?id=${stampIssuanceId}`, '_blank');
    } else {
        alert('No stamp data available for printing');
    }
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Focus on search input
    document.getElementById('serial_number_search').focus();
    
    // Handle Enter key in search input
    document.getElementById('serial_number_search').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchStamp();
        }
    });
});
</script>
