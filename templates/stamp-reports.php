<?php
// View Reports Page
$page_title = $page_title ?? 'View Reports';
?>

<div class="reports-page">
    <!-- Page Title -->
    <div class="page-title">
        <h1>View Reports</h1>
    </div>
    
    <!-- Main Content Container -->
    <div class="reports-container">
        <!-- Report Type Selection -->
        <div class="report-type-card">
            <div class="card-header">
                <i class="fas fa-file-alt"></i>
                <h3>View Reports</h3>
            </div>
            <div class="card-body">
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="report_type" value="stock_report">
                        <span class="radio-custom"></span>
                        <span class="radio-label">Stock Report</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="report_type" value="stamp_issuance" checked>
                        <span class="radio-custom"></span>
                        <span class="radio-label">Stamp Issuance Report</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Report Details -->
        <div class="report-details-section">
            <h2 class="report-main-title">Stamp Issuance Report</h2>
            <div class="report-details-card">
            <div class="card-header">
                <i class="fas fa-file-alt"></i>
                <h3>Stamp Issuance Report</h3>
            </div>
            <div class="card-body">
                <!-- Filter Type Selection -->
                <div class="filter-options">
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="filter_type" value="date_filter" checked>
                            <span class="radio-custom"></span>
                            <span class="radio-label">Apply Date Filters</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="filter_type" value="cnic_search">
                            <span class="radio-custom"></span>
                            <span class="radio-label">Search with CNIC</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="filter_type" value="serial_search">
                            <span class="radio-custom"></span>
                            <span class="radio-label">Search with Serial</span>
                        </label>
                    </div>
                </div>

                <!-- Date Filter Section -->
                <div class="filter-section" id="date-filter-section">
                    <div class="date-inputs">
                        <div class="date-group">
                            <label for="start_date">From Date</label>
                            <div class="date-input-container">
                                <input type="date" id="start_date" name="start_date" class="date-input">
                                <i class="fas fa-calendar-alt date-icon"></i>
                            </div>
                        </div>
                        <div class="date-group">
                            <label for="end_date">To Date</label>
                            <div class="date-input-container">
                                <input type="date" id="end_date" name="end_date" class="date-input">
                                <i class="fas fa-calendar-alt date-icon"></i>
                            </div>
                        </div>
                        <button type="button" class="btn-get-report" onclick="getReport()">
                            <span>GET REPORT</span>
                        </button>
                    </div>
                    <div id="date-error-message" class="error-message" style="display: none;"></div>
                </div>

                <!-- CNIC Search Section -->
                <div class="filter-section" id="cnic-search-section" style="display: none;">
                    <div class="search-inputs">
                        <div class="search-group">
                            <label for="cnic_search">CNIC Number</label>
                            <input type="text" id="cnic_search" name="cnic_search" 
                                   class="search-input" placeholder="1234512345671 or 12345-1234567-1">
                        </div>
                        <button type="button" class="btn-get-report" onclick="getReport()">
                            <span>GET REPORT</span>
                        </button>
                    </div>
                </div>

                <!-- Serial Search Section -->
                <div class="filter-section" id="serial-search-section" style="display: none;">
                    <div class="search-inputs">
                        <div class="search-group">
                            <label for="serial_search">Serial Number</label>
                            <input type="text" id="serial_search" name="serial_search" 
                                   class="search-input" placeholder="PB-LHR-XXXXXXXXXXXXXX">
                        </div>
                        <button type="button" class="btn-get-report" onclick="getReport()">
                            <span>GET REPORT</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- Results Section -->
    <div class="results-section" id="results-section" style="display: none;">
        <div class="card-header">
            <i class="fas fa-bars"></i>
            <h3>Selected Data</h3>
        </div>
        <div class="card-body">
            <!-- Export Button -->
            <div class="export-section">
                <button type="button" class="btn-export-pdf" onclick="exportToPDF()">
                    <i class="fas fa-file-pdf"></i>
                    <span>EXPORT TO PDF</span>
                </button>
            </div>

            <!-- Data Table -->
            <div class="table-container">
                <table class="reports-table">
                    <thead>
                        <tr>
                            <th>Denomination</th>
                            <th>Serial Number</th>
                            <th>Purpose</th>
                            <th>Person Name</th>
                            <th>Person CNIC</th>
                            <th>Contact</th>
                            <th>Date Time</th>
                        </tr>
                    </thead>
                    <tbody id="reports-table-body">
                        <!-- Data will be populated here -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-section">
                <div class="pagination-controls">
                    <button type="button" class="btn-pagination" id="prev-btn" onclick="changePage(-1)">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="page-indicator">
                        <span id="current-page">1</span>
                    </div>
                    <button type="button" class="btn-pagination" id="next-btn" onclick="changePage(1)">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="items-per-page">
                        <select id="items-per-page" onchange="changeItemsPerPage()">
                            <option value="5">5 items per page</option>
                            <option value="10">10 items per page</option>
                            <option value="25">25 items per page</option>
                            <option value="50">50 items per page</option>
                        </select>
                    </div>
                    <div class="pagination-info">
                        <span id="pagination-info">1 - 1 of 1 items</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables for pagination
let currentReportData = [];
let currentPage = 1;
let itemsPerPage = 5;

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Set default dates
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('start_date').value = today;
    document.getElementById('end_date').value = today;
    
    // Add event listeners for filter type changes
    const filterRadios = document.querySelectorAll('input[name="filter_type"]');
    filterRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            showFilterSection(this.value);
        });
    });
});

// Show appropriate filter section
function showFilterSection(filterType) {
    // Hide all sections
    document.getElementById('date-filter-section').style.display = 'none';
    document.getElementById('cnic-search-section').style.display = 'none';
    document.getElementById('serial-search-section').style.display = 'none';
    
    // Show selected section
    switch(filterType) {
        case 'date_filter':
            document.getElementById('date-filter-section').style.display = 'block';
            break;
        case 'cnic_search':
            document.getElementById('cnic-search-section').style.display = 'block';
            break;
        case 'serial_search':
            document.getElementById('serial-search-section').style.display = 'block';
            break;
    }
}

// Get report data
function getReport() {
    const filterType = document.querySelector('input[name="filter_type"]:checked').value;
    let url = '/stamp/reports/api';
    let data = {};
    
    switch(filterType) {
        case 'date_filter':
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            
            if (!startDate || !endDate) {
                showError('Please select both start and end dates');
                return;
            }
            
            if (new Date(startDate) > new Date(endDate)) {
                showError('Start date cannot be after end date');
                return;
            }
            
            data = { filter_type: 'date_filter', start_date: startDate, end_date: endDate };
            break;
            
        case 'cnic_search':
            const cnic = document.getElementById('cnic_search').value.trim();
            if (!cnic) {
                showError('Please enter a CNIC number');
                return;
            }
            data = { filter_type: 'cnic_search', cnic: cnic };
            break;
            
        case 'serial_search':
            const serial = document.getElementById('serial_search').value.trim();
            if (!serial) {
                showError('Please enter a serial number');
                return;
            }
            data = { filter_type: 'serial_search', serial: serial };
            break;
    }
    
    // Clear previous error
    hideError();
    
    // Show loading state
    showLoading();
    
    // Make API request
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        hideLoading();
        if (result.success) {
            currentReportData = result.reports || [];
            currentPage = 1;
            displayReportData();
            document.getElementById('results-section').style.display = 'block';
        } else {
            showError(result.message || 'Failed to fetch report data');
        }
    })
    .catch(error => {
        hideLoading();
        showError('An error occurred while fetching the report');
        console.error('Error:', error);
    });
}

// Display report data
function displayReportData() {
    const tbody = document.getElementById('reports-table-body');
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const pageData = currentReportData.slice(startIndex, endIndex);
    
    if (pageData.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">No data found</td></tr>';
    } else {
        tbody.innerHTML = pageData.map(item => `
            <tr>
                <td>${item.denomination || ''}</td>
                <td>${item.serial_number || ''}</td>
                <td>${item.purpose || ''}</td>
                <td>${item.person_name || ''}</td>
                <td>${item.person_cnic || ''}</td>
                <td>${item.contact || ''}</td>
                <td>${formatDateTime(item.date_time) || ''}</td>
            </tr>
        `).join('');
    }
    
    updatePagination();
}

// Update pagination controls
function updatePagination() {
    const totalPages = Math.ceil(currentReportData.length / itemsPerPage);
    const startItem = (currentPage - 1) * itemsPerPage + 1;
    const endItem = Math.min(currentPage * itemsPerPage, currentReportData.length);
    
    document.getElementById('current-page').textContent = currentPage;
    document.getElementById('pagination-info').textContent = `${startItem} - ${endItem} of ${currentReportData.length} items`;
    
    document.getElementById('prev-btn').disabled = currentPage === 1;
    document.getElementById('next-btn').disabled = currentPage === totalPages;
}

// Change page
function changePage(direction) {
    const totalPages = Math.ceil(currentReportData.length / itemsPerPage);
    const newPage = currentPage + direction;
    
    if (newPage >= 1 && newPage <= totalPages) {
        currentPage = newPage;
        displayReportData();
    }
}

// Change items per page
function changeItemsPerPage() {
    itemsPerPage = parseInt(document.getElementById('items-per-page').value);
    currentPage = 1;
    displayReportData();
}

// Export to PDF
function exportToPDF() {
    if (currentReportData.length === 0) {
        alert('No data to export');
        return;
    }
    
    // For now, just show an alert. In a real application, you would implement PDF generation
    alert('PDF export functionality will be implemented');
}

// Utility functions
function showError(message) {
    const errorDiv = document.getElementById('date-error-message');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}

function hideError() {
    document.getElementById('date-error-message').style.display = 'none';
}

function showLoading() {
    // You can add a loading spinner here
    console.log('Loading...');
}

function hideLoading() {
    // Hide loading spinner
    console.log('Loading complete');
}

function formatDateTime(dateTime) {
    if (!dateTime) return '';
    const date = new Date(dateTime);
    return date.toLocaleString();
}
</script>