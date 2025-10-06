<?php
// Stamp Confirmation Page
$page_title = $page_title ?? 'Confirm Issue Stamps to Citizen';
?>

<div class="stamp-confirmation-page">
    <!-- Progress Indicator -->
    <div class="progress-indicator">
        <div class="progress-step-container step1">
            <img src="/images/stepTitle-basicInfo.png" alt="Basic Information" class="progress-step-label">
            <img src="/images/steps-completed.png" alt="Step 1 Completed" class="progress-marker">
        </div>
        <img src="/images/steps-bgArrow.png" alt="Progress Arrow" class="progress-line">
        <div class="progress-step-container step2">
            <img src="/images/stepTitle-confirmation.png" alt="Confirmation" class="progress-step-label">
            <img src="/images/steps-current.png" alt="Step 2 Current" class="progress-marker">
        </div>
    </div>

    <!-- Total Payable Amount Section -->
    <div class="form-section">
        <div class="section-header">
            <i class="fa fa-users fa-panel-heading"></i>
            <h3 class="section-title">Total Payable Amount</h3>
        </div>
        
        <div class="section-content">
            <div class="total-amount-display">
                <p class="total-amount-text">Total Payable Amount (Rs.): <span id="total-amount">0</span></p>
            </div>
            
            <div class="table-card">
             <div class="table-title">Selected Denomination</div>
             
             <div class="table-wrap">
                 <table class="stamp-table" id="confirmation-table">
                     <thead>
                         <tr>
                             <th class="col-sr">Sr.#</th>
                             <th class="col-serial">Serial Number</th>
                             <th class="col-denom">Denomination</th>
                             <th class="col-purpose">Purpose</th>
                             <th class="col-reason">Reason</th>
                         </tr>
                     </thead>
                     <tbody id="confirmation-table-body">
                         <!-- Data will be populated from the form -->
                     </tbody>
                 </table>
             </div>
         </div>
        </div>
    </div>

    <!-- Applicant Information Section -->
    <div class="form-section">
        <div class="section-header">
            <i class="fa fa-user fa-panel-heading"></i>
            <h3 class="section-title">Applicant Information</h3>
        </div>
        
        <div class="section-content">
            <div class="table-card">
                <div class="table-wrap">
                    <table class="stamp-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>CNIC</th>
                                <th class="col-actions"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td id="applicant-name">-</td>
                                <td id="applicant-cnic">-</td>
                                <td class="col-actions">
                                    <button class="icon-btn" id="view-cnic-btn">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="confirmation-actions">
        <button type="button" class="btn-back" onclick="goBack()">BACK</button>
        <button type="button" class="btn-save" onclick="saveStamps()">SAVE</button>
    </div>
</div>

<script>
// Store form data in session storage for confirmation page
function storeFormData() {
    const formData = {
        applicantThrough: document.querySelector('input[name="applicant_through"]:checked')?.value || '',
        applicantName: document.getElementById('applicant_name')?.value || '',
        applicantContact: document.getElementById('contact')?.value || '',
        applicantCnic: document.getElementById('cnic')?.value || '',
        applicantEmail: document.getElementById('email')?.value || '',
        applicantAddress: document.getElementById('address')?.value || '',
        agentName: document.getElementById('agent_name')?.value || '',
        agentContact: document.getElementById('agent_contact')?.value || '',
        agentCnic: document.getElementById('agent_cnic')?.value || '',
        agentEmail: document.getElementById('agent_email')?.value || '',
        stamps: getStampsData()
    };
    
    sessionStorage.setItem('stampFormData', JSON.stringify(formData));
}

function getStampsData() {
    const tableBody = document.getElementById('denominations-table-body');
    const stamps = [];
    
    if (tableBody) {
        const rows = tableBody.querySelectorAll('tr');
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 5) {
                stamps.push({
                    sr: cells[0].textContent,
                    serialNumber: cells[1].textContent,
                    denomination: cells[2].textContent,
                    purpose: cells[3].textContent,
                    reason: cells[4].textContent
                });
            }
        });
    }
    
    return stamps;
}

function goBack() {
    window.history.back();
}

function saveStamps() {
    const formData = JSON.parse(sessionStorage.getItem('stampFormData') || '{}');
    
    if (!formData.stamps || formData.stamps.length === 0) {
        alert('No stamps to save');
        return;
    }

    // Show loading state
    const saveButton = document.querySelector('.btn-save');
    const originalText = saveButton.textContent;
    saveButton.textContent = 'Saving...';
    saveButton.disabled = true;

    // Send data to server
    fetch('/stamp/save', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Clear session storage
            sessionStorage.removeItem('stampFormData');
            
            // Show success message
            alert(`Stamps saved successfully! Reference ID: ${data.stamp_issuance_id}`);
            
            // Redirect to dashboard
            window.location.href = '/dashboard';
        } else {
            alert('Error: ' + data.message);
            // Restore button state
            saveButton.textContent = originalText;
            saveButton.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while saving the stamps');
        // Restore button state
        saveButton.textContent = originalText;
        saveButton.disabled = false;
    });
}

// Initialize confirmation page
function initializeConfirmationPage() {
    const formData = JSON.parse(sessionStorage.getItem('stampFormData') || '{}');
    
    if (formData.stamps && formData.stamps.length > 0) {
        // Populate stamps table
        const tableBody = document.getElementById('confirmation-table-body');
        tableBody.innerHTML = '';
        
        let totalAmount = 0;
        
        formData.stamps.forEach(stamp => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${stamp.sr}</td>
                <td>${stamp.serialNumber}</td>
                <td>${stamp.denomination}</td>
                <td>${stamp.purpose}</td>
                <td>${stamp.reason}</td>
            `;
            tableBody.appendChild(row);
            totalAmount += parseFloat(stamp.denomination);
        });
        
        // Update total amount
        document.getElementById('total-amount').textContent = totalAmount;
        
        // Populate applicant information
        const applicantName = formData.applicantThrough === 'agent' 
            ? `${formData.agentName} (Agent for ${formData.applicantName})`
            : formData.applicantName;
            
        document.getElementById('applicant-name').textContent = applicantName;
        document.getElementById('applicant-cnic').textContent = formData.applicantCnic || '-';
    }
    
    // CNIC view button functionality
    document.getElementById('view-cnic-btn').addEventListener('click', function() {
        const cnic = document.getElementById('applicant-cnic').textContent;
        if (cnic && cnic !== '-') {
            alert(`CNIC Details:\n${cnic}`);
        }
    });
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', initializeConfirmationPage);
</script>
