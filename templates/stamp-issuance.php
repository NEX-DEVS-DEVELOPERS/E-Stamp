<div class="stamp-issuance-container">
    <div class="page-header">
        <h1 class="page-title">Issue Stamps to Citizen</h1>
    </div>

    <!-- Progress Indicator -->
    <div class="progress-indicator">
        <div class="progress-step-container step1">
            <img src="/images/stepTitle-basicInfo.png" alt="Basic Information" class="progress-step-label">
            <img src="/images/steps-pending.png" alt="Step 1 Marker" class="progress-marker">
        </div>
        <img src="/images/steps-bgArrow.png" alt="Progress Arrow" class="progress-line">
        <div class="progress-step-container step2">
            <img src="/images/stepTitle-confirmation.png" alt="Confirmation" class="progress-step-label">
            <img src="/images/steps-pending.png" alt="Step 2 Marker" class="progress-marker">
        </div>
    </div>


    <form class="stamp-form" method="POST" action="/stamp/issuance">
        <!-- Applicant Through Section -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fa fa-user fa-panel-heading"></i>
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
                        <div class="form-group floating-label">
                            <input type="text" id="agent_name" name="agent_name" class="form-input" placeholder=" ">
                            <label for="agent_name" class="form-label required">Agent Name</label>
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
                        
                        <div class="form-group floating-label">
                            <input type="email" id="agent_email" name="agent_email" class="form-input" placeholder=" ">
                            <label for="agent_email" class="form-label">Agent Email</label>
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
                    <div class="form-group floating-label">
                        <input type="text" id="name" name="name" class="form-input" placeholder=" " required>
                        <label for="name" class="form-label">Name</label>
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
                    
                    <div class="form-group floating-label">
                        <input type="text" id="address" name="address" class="form-input" placeholder=" " required>
                        <label for="address" class="form-label">Address</label>
                    </div>
                </div>
                
                <div class="form-column">
                    <div class="form-group">
                        <label for="cnic" class="form-label">CNIC</label>
                        <input type="text" id="cnic" name="cnic" class="form-input" placeholder="_____-_______-____" required>
                    </div>
                    
                    <div class="form-group floating-label">
                        <input type="text" id="relation_name" name="relation_name" class="form-input" placeholder=" ">
                        <label for="relation_name" class="form-label">Relation Name</label>
                    </div>
                    
                    <div class="form-group floating-label">
                        <input type="email" id="email" name="email" class="form-input" placeholder=" ">
                        <label for="email" class="form-label">Email</label>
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
                <form class="stamp-form" autocomplete="off">
                    <div class="form-grid">
                        <!-- Left column -->
                        <div class="col">
                            <!-- Purpose -->
                            <div class="floating-label">
                                <select id="purpose" name="purpose" required>
                                    <option value="" disabled selected></option>
                                    <?php foreach ($purposes as $purpose): ?>
                                        <option value="<?php echo $purpose['id']; ?>" 
                                                data-denomination="<?php echo $purpose['denomination']; ?>">
                                            <?php echo htmlspecialchars($purpose['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="purpose">Purpose</label>
                            </div>

                            <!-- Others checkbox -->
                            <label class="check">
                                <input type="checkbox" id="others" name="others" />
                                <span>Others</span>
                            </label>

                            <!-- Serial Number -->
                            <div class="floating-label">
                                <select id="serial_number" name="serial_number" required>
                                    <option value="" disabled selected></option>
                                    <?php foreach ($serialNumbers as $index => $serial): ?>
                                        <option value="<?php echo htmlspecialchars($serial); ?>">
                                            <?php echo htmlspecialchars($serial); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="serial_number">Serial Number</label>
                            </div>
                            <p class="help danger">Only top 4 serial number will be displayed from the stock.</p>
                        </div>

                        <!-- Right column -->
                        <div class="col">
                            <!-- Denomination (value) -->
                            <div class="floating-label">
                                <input type="number" id="denomination_value" name="denomination_value" value="100" required />
                                <label for="denomination_value">Denomination</label>
                            </div>

                            <!-- Denomination (select) -->
                            <div class="floating-label">
                                <select id="denomination_type" name="denomination_type" required>
                                    <option value="" disabled selected></option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="200">200</option>
                                    <option value="500">500</option>
                                    <option value="1000">1000</option>
                                </select>
                                <label for="denomination_type">Denomination</label>
                            </div>

                            <!-- No. Of Stamps -->
                            <div class="floating-label">
                                <input type="number" id="no_of_stamps" name="no_of_stamps" value="1" min="1" required />
                                <label for="no_of_stamps">No. Of Stamps</label>
                            </div>
                        </div>
                    </div>

                    <!-- Reason (full width) -->
                    <div class="reason-field">
                        <textarea id="reason" name="reason" rows="4" placeholder="Reason"></textarea>
                    </div>

                    <!-- Add button -->
                    <div class="actions">
                        <button type="button" class="btn-green btn-add">ADD</button>
                    </div>
                </form>
                
                <!-- Selected Denominations Table -->
                <div class="table-card" id="selected-denominations-section" style="display: none;">
                    <div class="table-title">Selected Denominations</div>
                    
                    <div class="table-wrap">
                        <table class="stamp-table" id="denominations-table">
                            <thead>
                                <tr>
                                    <th class="col-sr">Sr.#</th>
                                    <th class="col-serial">Serial Number</th>
                                    <th class="col-denom">Denomination</th>
                                    <th class="col-purpose">Purpose</th>
                                    <th class="col-reason">Reason</th>
                                    <th class="col-actions"></th>
                                </tr>
                            </thead>
                            <tbody id="denominations-table-body">
                                <!-- Rows will be added dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <button type="button" class="btn-next" id="next-btn" onclick="proceedToConfirmation()">NEXT</button>
        </div>
    </form>
</div>
