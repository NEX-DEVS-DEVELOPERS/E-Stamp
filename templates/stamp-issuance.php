<div class="stamp-issuance-container">
    <div class="page-header">
        <h1 class="page-title">Issue Stamps to Citizen</h1>
    </div>

    <!-- Progress Indicator -->
    <div class="progress-indicator">
        <div class="progress-step active">
            <div class="step-circle">1</div>
            <span class="step-label">Basic Information</span>
        </div>
        <div class="progress-line"></div>
        <div class="progress-step">
            <div class="step-circle">2</div>
            <span class="step-label">Confirmation</span>
        </div>
    </div>

    <!-- Note Section -->
    <div class="form-note">
        <strong>Note:</strong> Please provide a valid CNIC and associated contact number. The information you enter for the first time will be verified and validated by the system.
    </div>

    <form class="stamp-form" method="POST" action="/stamp/issuance">
        <!-- Applicant Through Section -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-user"></i>
                </div>
                <h3 class="section-title">Applicant Through</h3>
            </div>
            
            <div class="section-content">
                <div class="radio-group">
                <label class="radio-option">
                    <input type="radio" name="applicant_through" value="self" checked>
                    <span class="radio-custom"></span>
                    <span class="radio-label">Self</span>
                </label>
                <label class="radio-option">
                    <input type="radio" name="applicant_through" value="agent">
                    <span class="radio-custom"></span>
                    <span class="radio-label">Agent</span>
                </label>
            </div>
            
            <!-- Agent Fields (Hidden by default) -->
            <div class="agent-fields" style="display: none;">
                <div class="form-grid">
                    <div class="form-column">
                        <div class="form-group">
                            <label for="agent_name" class="form-label required">Agent Name</label>
                            <input type="text" id="agent_name" name="agent_name" class="form-input">
                        </div>
                        
                        <div class="form-group">
                            <label for="agent_contact" class="form-label required">Agent Contact</label>
                            <input type="tel" id="agent_contact" name="agent_contact" class="form-input" placeholder="___-_______">
                        </div>
                    </div>
                    
                    <div class="form-column">
                        <div class="form-group">
                            <label for="agent_cnic" class="form-label">Agent CNIC</label>
                            <input type="text" id="agent_cnic" name="agent_cnic" class="form-input" placeholder="_____-_______-____">
                        </div>
                        
                        <div class="form-group">
                            <label for="agent_email" class="form-label">Agent Email</label>
                            <input type="email" id="agent_email" name="agent_email" class="form-input">
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>

        <!-- Applicant Information Section -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h3 class="section-title">Applicant Information</h3>
            </div>
            
            <div class="section-content">
                <div class="form-grid">
                <div class="form-column">
                    <div class="form-group">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="relation" class="form-label required">Relation</label>
                        <select id="relation" name="relation" class="form-select" required>
                            <option value="">Select Relation</option>
                            <option value="father">Father</option>
                            <option value="mother">Mother</option>
                            <option value="son">Son</option>
                            <option value="daughter">Daughter</option>
                            <option value="brother">Brother</option>
                            <option value="sister">Sister</option>
                            <option value="spouse">Spouse</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact" class="form-label">Contact</label>
                        <input type="tel" id="contact" name="contact" class="form-input" placeholder="___-_______" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" id="address" name="address" class="form-input" required>
                    </div>
                </div>
                
                <div class="form-column">
                    <div class="form-group">
                        <label for="cnic" class="form-label">CNIC</label>
                        <input type="text" id="cnic" name="cnic" class="form-input" placeholder="_____-_______-____" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="relation_name" class="form-label">Relation Name</label>
                        <input type="text" id="relation_name" name="relation_name" class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-input">
                    </div>
                </div>
            </div>
            </div>
        </div>

        <!-- Stamp Details Section -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-stamp"></i>
                </div>
                <h3 class="section-title">Stamp Details</h3>
            </div>
            
            <div class="section-content">
                <div class="form-grid">
                <div class="form-column">
                    <div class="form-group">
                        <label for="purpose" class="form-label">Purpose</label>
                        <select id="purpose" name="purpose" class="form-select" required>
                            <option value="">Select Purpose</option>
                            <?php foreach ($purposes as $purpose): ?>
                                <option value="<?php echo $purpose['id']; ?>" 
                                        data-denomination="<?php echo $purpose['denomination']; ?>">
                                    <?php echo htmlspecialchars($purpose['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label class="checkbox-option">
                            <input type="checkbox" id="others" name="others">
                            <span class="checkbox-custom"></span>
                            <span class="checkbox-label">Others</span>
                        </label>
                    </div>
                    
                    <div class="form-group" id="serial_number_group" style="display: none;">
                        <label for="serial_number" class="form-label">Serial Number</label>
                        <select id="serial_number" name="serial_number" class="form-select">
                            <option value="">Select serial number</option>
                            <?php foreach ($serialNumbers as $index => $serial): ?>
                                <option value="<?php echo htmlspecialchars($serial); ?>">
                                    <?php echo htmlspecialchars($serial); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="reason" class="form-label">Reason</label>
                        <textarea id="reason" name="reason" class="form-textarea" rows="4" placeholder="Enter reason for stamp issuance..."></textarea>
                    </div>
                </div>
                
                <div class="form-column">
                    <div class="form-group">
                        <label for="denomination_value" class="form-label">Denomination</label>
                        <input type="number" id="denomination_value" name="denomination_value" class="form-input denomination-input" placeholder="Auto-filled from purpose" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="denomination_type" class="form-label">Denomination</label>
                        <input type="number" id="denomination_type" name="denomination_type" class="form-input denomination-number-input" placeholder="Select denomination" disabled required>
                    </div>
                    
                    <div class="form-group">
                        <label for="no_of_stamps" class="form-label">No. Of Stamps</label>
                        <input type="number" id="no_of_stamps" name="no_of_stamps" class="form-input" value="1" readonly>
                    </div>
                    
                    <div class="form-group">
                        <button type="button" class="btn-add">ADD</button>
                    </div>
                </div>
            </div>
            </div>
        </div>

        <!-- Selected Denominations Table -->
        <div class="selected-denominations-section" id="selected-denominations-section" style="display: none;">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-list"></i>
                </div>
                <h3 class="section-title">Selected Denominations</h3>
            </div>
            
            <div class="section-content">
                <div class="table-container">
                <table class="denominations-table" id="denominations-table">
                    <thead>
                        <tr>
                            <th>Sr.#</th>
                            <th>Serial Number</th>
                            <th>Denomination</th>
                            <th>Purpose</th>
                            <th>Reason</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="denominations-table-body">
                        <!-- Rows will be added dynamically -->
                    </tbody>
                </table>
            </div>
            
                <div class="table-note">
                    <p><strong>Note:</strong> Only top 1 serial number will be displayed from the stock.</p>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <button type="button" class="btn-next" id="next-btn" onclick="proceedToConfirmation()">NEXT</button>
        </div>
    </form>
</div>
