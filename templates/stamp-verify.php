<?php
// Verify/Re-print Issued Stamp Page
$page_title = $page_title ?? 'Verify/Re-print Issued Stamp';
?>

<!-- Main Heading -->
<h1 class="main-page-heading">Verify/Re-print Issued Low Denomination Stamp</h1>

<!-- Centered Container -->
<div class="centered-container">
    <!-- Header -->
    <div class="search-header">
        <i class="fas fa-search"></i>
        <span>Search Stamp Serial</span>
    </div>
    
    <!-- Inner Container -->
    <div class="inner-form-container">
        <div class="search-input-container">
            <div class="floating-label">
                <input type="text" id="search_input" name="search_input" 
                       class="search-input" placeholder=" " 
                       value="<?php echo htmlspecialchars($searchSerial ?? ''); ?>">
                <label for="search_input">Enter Stamp Serial Number</label>
            </div>
            <button type="button" class="btn-search" onclick="searchStamp()">
                <i class="fas fa-search"></i>
                <span>SEARCH</span>
            </button>
        </div>

        <div id="search-message" class="search-message" style="display: none;">
            <!-- Search result message will appear here -->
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
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showSearchMessage('An error occurred while searching', 'error');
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
    
    // Show success message with basic info
    const message = `Stamp found! Total Amount: Rs. ${stampIssuance.total_amount}, Issue Date: ${formatDate(new Date(stampIssuance.created_at))}`;
    showSearchMessage(message, 'success');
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
    document.getElementById('search_input').focus();
    
    // Handle Enter key in search input
    document.getElementById('search_input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchStamp();
        }
    });
});
</script>
