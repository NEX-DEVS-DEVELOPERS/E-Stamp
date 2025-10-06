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
    <div class="reports-main-container">
        <!-- View Reports Header -->
        <div class="reports-main-header">
            <i class="fas fa-file-alt"></i>
            <h3>View Reports</h3>
        </div>
        
        <div class="reports-container">
            <!-- Report Type Selection -->
            <div class="radio-selection-container">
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

            <div class="report-title-container">
                <h2 class="report-main-title">Stamp Issuance Report</h2>
            </div>

                    <!-- Report Details -->
                    <div class="stamp-form-container">
                        <div class="stamp-form-header">
                            <i class="fas fa-file-alt"></i>
                            <h3>Stamp Issuance Report</h3>
                        </div>
                        <div class="stamp-form-body">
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
                                            <input type="text" id="start_date" name="start_date" class="date-input" placeholder="Select start date" readonly>
                                            <i class="fas fa-calendar-alt date-icon" onclick="openCalendar('start_date')"></i>
                                        </div>
                                    </div>
                                    <div class="date-group">
                                        <label for="end_date">To Date</label>
                                        <div class="date-input-container">
                                            <input type="text" id="end_date" name="end_date" class="date-input" placeholder="Select end date" readonly>
                                            <i class="fas fa-calendar-alt date-icon" onclick="openCalendar('end_date')"></i>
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

// Calendar functionality
let currentCalendar = null;

function openCalendar(inputId) {
    // Close any existing calendar
    closeCalendar();
    
    const input = document.getElementById(inputId);
    const rect = input.getBoundingClientRect();
    
    // Create calendar container
    const calendar = document.createElement('div');
    calendar.id = 'custom-calendar';
    calendar.className = 'custom-calendar';
    
    // Get current date
    const today = new Date();
    const currentMonth = today.getMonth();
    const currentYear = today.getFullYear();
    
    // Generate calendar HTML
    calendar.innerHTML = generateCalendarHTML(currentMonth, currentYear, inputId);
    
    // Position calendar
    calendar.style.position = 'absolute';
    calendar.style.top = (rect.bottom + 5) + 'px';
    calendar.style.left = rect.left + 'px';
    calendar.style.zIndex = '1000';
    
    // Add to page
    document.body.appendChild(calendar);
    currentCalendar = { element: calendar, inputId: inputId };
    
    // Add event listeners
    addCalendarEventListeners(calendar, inputId);
}

function generateCalendarHTML(month, year, inputId) {
    const monthNames = ["January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"];
    
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    
    let html = `
        <div class="calendar-header">
            <button class="calendar-nav" onclick="changeMonth(-1)">‹</button>
            <span class="calendar-month-year">${monthNames[month]} ${year}</span>
            <button class="calendar-nav" onclick="changeMonth(1)">›</button>
        </div>
        <div class="calendar-body">
            <div class="calendar-weekdays">
                <div class="calendar-weekday">Su</div>
                <div class="calendar-weekday">Mo</div>
                <div class="calendar-weekday">Tu</div>
                <div class="calendar-weekday">We</div>
                <div class="calendar-weekday">Th</div>
                <div class="calendar-weekday">Fr</div>
                <div class="calendar-weekday">Sa</div>
            </div>
            <div class="calendar-days">
    `;
    
    // Add empty cells for days before the first day of the month
    for (let i = 0; i < firstDay; i++) {
        html += '<div class="calendar-day empty"></div>';
    }
    
    // Add days of the month
    for (let day = 1; day <= daysInMonth; day++) {
        const isToday = today.getDate() === day && today.getMonth() === month && today.getFullYear() === year;
        const dayClass = isToday ? 'calendar-day today' : 'calendar-day';
        html += `<div class="${dayClass}" onclick="selectDate(${day}, ${month}, ${year}, '${inputId}')">${day}</div>`;
    }
    
    html += `
            </div>
        </div>
        <div class="calendar-footer">
            <button class="calendar-today" onclick="selectToday('${inputId}')">TODAY</button>
        </div>
    `;
    
    return html;
}

function addCalendarEventListeners(calendar, inputId) {
    // Close calendar when clicking outside
    document.addEventListener('click', function(e) {
        if (!calendar.contains(e.target) && !document.getElementById(inputId).contains(e.target)) {
            closeCalendar();
        }
    });
}

function changeMonth(direction) {
    if (!currentCalendar) return;
    
    const monthYear = currentCalendar.element.querySelector('.calendar-month-year').textContent;
    const [monthName, year] = monthYear.split(' ');
    const monthIndex = new Date(monthName + ' 1, ' + year).getMonth();
    const newDate = new Date(year, monthIndex + direction, 1);
    
    currentCalendar.element.innerHTML = generateCalendarHTML(newDate.getMonth(), newDate.getFullYear(), currentCalendar.inputId);
    addCalendarEventListeners(currentCalendar.element, currentCalendar.inputId);
}

function selectDate(day, month, year, inputId) {
    const date = new Date(year, month, day);
    const formattedDate = date.toLocaleDateString('en-GB', { 
        day: '2-digit', 
        month: 'long', 
        year: 'numeric' 
    });
    
    document.getElementById(inputId).value = formattedDate;
    closeCalendar();
}

function selectToday(inputId) {
    const today = new Date();
    const formattedDate = today.toLocaleDateString('en-GB', { 
        day: '2-digit', 
        month: 'long', 
        year: 'numeric' 
    });
    
    document.getElementById(inputId).value = formattedDate;
    closeCalendar();
}

function closeCalendar() {
    if (currentCalendar) {
        document.body.removeChild(currentCalendar.element);
        currentCalendar = null;
    }
}
</script>

<!-- Add Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Add custom calendar CSS -->
<style>
.custom-calendar {
    background: white;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    padding: 16px;
    width: 280px;
    font-family: 'Lato', sans-serif;
}

.calendar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.calendar-nav {
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 4px;
    color: #666;
}

.calendar-nav:hover {
    background: #f0f0f0;
    color: #333;
}

.calendar-month-year {
    font-weight: 600;
    font-size: 16px;
    color: #333;
}

.calendar-weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
    margin-bottom: 8px;
}

.calendar-weekday {
    text-align: center;
    font-size: 12px;
    font-weight: 500;
    color: #666;
    padding: 8px 0;
}

.calendar-days {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
}

.calendar-day {
    text-align: center;
    padding: 8px;
    cursor: pointer;
    border-radius: 4px;
    font-size: 14px;
    color: #333;
    transition: all 0.2s ease;
}

.calendar-day:hover {
    background: #f0f0f0;
}

.calendar-day.today {
    background: #81C784;
    color: white;
    font-weight: 600;
}

.calendar-day.empty {
    cursor: default;
    color: transparent;
}

.calendar-day.empty:hover {
    background: none;
}

.calendar-footer {
    margin-top: 16px;
    text-align: center;
}

.calendar-today {
    background: #81C784;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 500;
    transition: background 0.2s ease;
}

.calendar-today:hover {
    background: #66bb6a;
}

.date-icon {
    cursor: pointer;
    transition: color 0.2s ease;
}

.date-icon:hover {
    color: #81C784;
}
</style>