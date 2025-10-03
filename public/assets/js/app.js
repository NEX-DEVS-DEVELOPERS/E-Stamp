/**
 * E-Stamp Online - Main JavaScript File
 */

// Initialize when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
  initializeApp();
});

function initializeApp() {
  // Initialize tooltips
  initializeTooltips();

  // Initialize form validation
  initializeFormValidation();

  // Initialize file uploads
  initializeFileUploads();

  // Initialize AJAX forms
  initializeAjaxForms();

  // Initialize notifications
  initializeNotifications();
}

// Tooltip initialization
function initializeTooltips() {
  const tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
}

// Form validation
function initializeFormValidation() {
  const forms = document.querySelectorAll(".needs-validation");

  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener(
      "submit",
      function (event) {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }

        form.classList.add("was-validated");
      },
      false
    );
  });
}

// File upload handling
function initializeFileUploads() {
  const fileInputs = document.querySelectorAll('input[type="file"]');

  fileInputs.forEach(function (input) {
    input.addEventListener("change", handleFileSelect);
  });

  // Drag and drop functionality
  const dropAreas = document.querySelectorAll(".file-upload-area");

  dropAreas.forEach(function (area) {
    area.addEventListener("dragover", handleDragOver);
    area.addEventListener("dragleave", handleDragLeave);
    area.addEventListener("drop", handleDrop);
  });
}

function handleFileSelect(event) {
  const file = event.target.files[0];
  const fileName = document.getElementById("file-name");

  if (fileName) {
    fileName.textContent = file ? file.name : "No file selected";
  }

  // Validate file size and type
  if (file) {
    validateFile(file);
  }
}

function handleDragOver(event) {
  event.preventDefault();
  event.currentTarget.classList.add("dragover");
}

function handleDragLeave(event) {
  event.preventDefault();
  event.currentTarget.classList.remove("dragover");
}

function handleDrop(event) {
  event.preventDefault();
  event.currentTarget.classList.remove("dragover");

  const files = event.dataTransfer.files;
  if (files.length > 0) {
    const fileInput = event.currentTarget.querySelector('input[type="file"]');
    if (fileInput) {
      fileInput.files = files;
      handleFileSelect({ target: fileInput });
    }
  }
}

function validateFile(file) {
  const maxSize = 5 * 1024 * 1024; // 5MB
  const allowedTypes = [
    "image/jpeg",
    "image/png",
    "application/pdf",
    "application/msword",
    "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
  ];

  if (file.size > maxSize) {
    showNotification("File size must be less than 5MB", "error");
    return false;
  }

  if (!allowedTypes.includes(file.type)) {
    showNotification(
      "File type not allowed. Please upload JPG, PNG, PDF, DOC, or DOCX files.",
      "error"
    );
    return false;
  }

  return true;
}

// AJAX form handling
function initializeAjaxForms() {
  const ajaxForms = document.querySelectorAll(".ajax-form");

  ajaxForms.forEach(function (form) {
    form.addEventListener("submit", handleAjaxSubmit);
  });
}

function handleAjaxSubmit(event) {
  event.preventDefault();

  const form = event.target;
  const formData = new FormData(form);
  const submitBtn = form.querySelector('button[type="submit"]');
  const originalText = submitBtn.innerHTML;

  // Show loading state
  submitBtn.innerHTML = '<span class="spinner"></span> Processing...';
  submitBtn.disabled = true;

  fetch(form.action, {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        showNotification(
          data.message || "Operation completed successfully",
          "success"
        );
        if (data.redirect) {
          setTimeout(() => {
            window.location.href = data.redirect;
          }, 1500);
        }
      } else {
        showNotification(data.message || "Operation failed", "error");
      }
    })
    .catch((error) => {
      console.error("Error:", error);
      showNotification("An error occurred. Please try again.", "error");
    })
    .finally(() => {
      // Reset button state
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
    });
}

// Notification system
function initializeNotifications() {
  // Create notification container if it doesn't exist
  if (!document.getElementById("notification-container")) {
    const container = document.createElement("div");
    container.id = "notification-container";
    container.className = "position-fixed top-0 end-0 p-3";
    container.style.zIndex = "9999";
    document.body.appendChild(container);
  }
}

function showNotification(message, type = "info", duration = 5000) {
  const container = document.getElementById("notification-container");
  const notification = document.createElement("div");
  notification.className = `alert alert-${type} alert-dismissible fade show`;
  notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

  container.appendChild(notification);

  // Auto remove after duration
  setTimeout(() => {
    if (notification.parentNode) {
      notification.remove();
    }
  }, duration);
}

// Utility functions
function formatCurrency(amount, currency = "USD") {
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: currency,
  }).format(amount);
}

function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
}

function formatDateTime(dateString) {
  const date = new Date(dateString);
  return date.toLocaleString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}

// Confirmation dialogs
function confirmAction(message, callback) {
  if (confirm(message)) {
    callback();
  }
}

// Loading overlay
function showLoading() {
  const overlay = document.createElement("div");
  overlay.id = "loading-overlay";
  overlay.className =
    "position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center";
  overlay.style.backgroundColor = "rgba(0,0,0,0.5)";
  overlay.style.zIndex = "9999";
  overlay.innerHTML = `
        <div class="spinner-border text-light" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    `;
  document.body.appendChild(overlay);
}

function hideLoading() {
  const overlay = document.getElementById("loading-overlay");
  if (overlay) {
    overlay.remove();
  }
}

// Dashboard functionality
function initializeDashboard() {
  const dashboardCards = document.querySelectorAll(".dashboard-card");

  dashboardCards.forEach((card) => {
    card.addEventListener("click", function () {
      const feature = this.getAttribute("data-feature");
      handleDashboardCardClick(feature);
    });

    // Add hover effect
  });
}

function handleDashboardCardClick(feature) {
  switch (feature) {
    case "stamp-issuance":
      window.location.href = "/stamp/issuance";
      break;
    case "verify-stamp":
      window.location.href = "/stamp/verify";
      break;
    case "view-reports":
      window.location.href = "/reports";
      break;
    default:
      showNotification("Feature not implemented yet!", "warning");
  }
}

// Initialize dashboard if on dashboard page
if (document.querySelector(".dashboard-container")) {
  initializeDashboard();
}

// Initialize stamp form if on stamp issuance page
if (document.querySelector(".stamp-issuance-container")) {
  initializeStampForm();
}

// Initialize settings page if on settings page
if (document.querySelector(".settings-container")) {
  initializeSettingsPage();
}

function initializeStampForm() {
  // Radio button functionality for Agent/Self
  const applicantThroughRadios = document.querySelectorAll(
    'input[name="applicant_through"]'
  );
  const agentFields = document.querySelector(".agent-fields");

  applicantThroughRadios.forEach((radio) => {
    radio.addEventListener("change", function () {
      if (this.value === "agent") {
        agentFields.style.display = "block";
        agentFields.classList.add("show");

        // Make agent fields required
        document.getElementById("agent_name").required = true;
        document.getElementById("agent_contact").required = true;
      } else {
        agentFields.style.display = "none";
        agentFields.classList.remove("show");

        // Remove required from agent fields
        document.getElementById("agent_name").required = false;
        document.getElementById("agent_contact").required = false;

        // Clear agent fields
        document.getElementById("agent_name").value = "";
        document.getElementById("agent_contact").value = "";
        document.getElementById("agent_cnic").value = "";
        document.getElementById("agent_email").value = "";
      }
    });
  });

  // CNIC formatting
  const cnicInput = document.getElementById("cnic");
  if (cnicInput) {
    cnicInput.addEventListener("input", function (e) {
      let value = e.target.value.replace(/\D/g, ""); // Remove non-digits
      if (value.length > 5) {
        value = value.slice(0, 5) + "-" + value.slice(5);
      }
      if (value.length > 13) {
        value = value.slice(0, 13) + "-" + value.slice(13);
      }
      e.target.value = value;
    });
  }

  // Contact number formatting
  const contactInput = document.getElementById("contact");
  if (contactInput) {
    contactInput.addEventListener("input", function (e) {
      let value = e.target.value.replace(/\D/g, ""); // Remove non-digits
      if (value.length > 3) {
        value = value.slice(0, 3) + "-" + value.slice(3);
      }
      e.target.value = value;
    });
  }

  // Agent CNIC formatting
  const agentCnicInput = document.getElementById("agent_cnic");
  if (agentCnicInput) {
    agentCnicInput.addEventListener("input", function (e) {
      let value = e.target.value.replace(/\D/g, ""); // Remove non-digits
      if (value.length > 5) {
        value = value.slice(0, 5) + "-" + value.slice(5);
      }
      if (value.length > 13) {
        value = value.slice(0, 13) + "-" + value.slice(13);
      }
      e.target.value = value;
    });
  }

  // Agent Contact number formatting
  const agentContactInput = document.getElementById("agent_contact");
  if (agentContactInput) {
    agentContactInput.addEventListener("input", function (e) {
      let value = e.target.value.replace(/\D/g, ""); // Remove non-digits
      if (value.length > 3) {
        value = value.slice(0, 3) + "-" + value.slice(3);
      }
      e.target.value = value;
    });
  }

  // Purpose selection functionality
  const purposeSelect = document.getElementById("purpose");
  const denominationInput = document.getElementById("denomination_value");
  const denominationNumberInput = document.getElementById("denomination_type");
  const othersCheckbox = document.getElementById("others");
  const serialNumberGroup = document.getElementById("serial_number_group");
  const serialNumberSelect = document.getElementById("serial_number");

  if (purposeSelect && denominationInput) {
    purposeSelect.addEventListener("change", function () {
      const selectedOption = this.options[this.selectedIndex];
      const denomination = selectedOption.getAttribute("data-denomination");

      // Show/hide serial number dropdown based on purpose selection
      if (this.value && this.value !== "") {
        // Show serial number dropdown when purpose is selected
        serialNumberGroup.style.display = "block";
        serialNumberSelect.required = true;

        // Add smooth animation
        setTimeout(() => {
          serialNumberGroup.style.opacity = "1";
        }, 10);
      } else {
        // Hide serial number dropdown when no purpose is selected
        serialNumberGroup.style.display = "none";
        serialNumberSelect.required = false;
        serialNumberSelect.value = ""; // Clear selection
      }

      if (denomination && !othersCheckbox.checked) {
        denominationInput.value = denomination;
        denominationInput.style.borderBottomColor = "#4caf50";
      } else if (!othersCheckbox.checked) {
        denominationInput.value = "";
        denominationInput.style.borderBottomColor = "#e9ecef";
      }
    });
  }

  // Others checkbox functionality
  if (othersCheckbox && denominationNumberInput) {
    othersCheckbox.addEventListener("change", function () {
      if (this.checked) {
        // Enable the denomination number input
        denominationNumberInput.disabled = false;
        denominationNumberInput.placeholder = "Enter custom denomination";
        denominationNumberInput.style.backgroundColor = "#ffffff";
        denominationNumberInput.style.cursor = "text";
        denominationNumberInput.style.color = "#333";

        // Clear and disable auto-filled denomination
        denominationInput.value = "";
        denominationInput.style.backgroundColor = "#f8f9fa";
        denominationInput.style.cursor = "not-allowed";

        // Focus on the denomination input
        setTimeout(() => {
          denominationNumberInput.focus();
        }, 300);
      } else {
        // Disable the denomination number input
        denominationNumberInput.disabled = true;
        denominationNumberInput.value = "";
        denominationNumberInput.placeholder = "Select denomination";
        denominationNumberInput.style.backgroundColor = "#f8f9fa";
        denominationNumberInput.style.cursor = "not-allowed";
        denominationNumberInput.style.color = "#999";

        // Re-enable auto-filled denomination
        denominationInput.style.backgroundColor = "#ffffff";
        denominationInput.style.cursor = "text";

        // Re-populate denomination from purpose if selected
        if (purposeSelect && purposeSelect.value) {
          const selectedOption =
            purposeSelect.options[purposeSelect.selectedIndex];
          const denomination = selectedOption.getAttribute("data-denomination");
          if (denomination) {
            denominationInput.value = denomination;
            denominationInput.style.borderBottomColor = "#4caf50";
          }
        }
      }
    });
  }

  // ADD button functionality
  const addButton = document.querySelector(".btn-add");
  const selectedDenominationsSection = document.getElementById(
    "selected-denominations-section"
  );
  const denominationsTableBody = document.getElementById(
    "denominations-table-body"
  );
  let rowCounter = 0;

  if (addButton) {
    addButton.addEventListener("click", function () {
      // Get form values
      const purposeSelect = document.getElementById("purpose");
      const serialSelect = document.getElementById("serial_number");
      const denominationInput = document.getElementById("denomination_value");
      const denominationNumberInput =
        document.getElementById("denomination_type");
      const othersCheckbox = document.getElementById("others");
      const reasonTextarea = document.getElementById("reason");
      const noOfStampsInput = document.getElementById("no_of_stamps");

      // Validate required fields
      if (!purposeSelect.value) {
        showNotification("Please select a purpose", "error");
        return;
      }

      if (!serialSelect.value) {
        showNotification("Please select a serial number", "error");
        return;
      }

      // Determine denomination value
      let denominationValue;
      if (othersCheckbox.checked && denominationNumberInput.value) {
        denominationValue = denominationNumberInput.value;
      } else if (denominationInput.value) {
        denominationValue = denominationInput.value;
      } else {
        showNotification("Please enter or select a denomination", "error");
        return;
      }

      if (!denominationValue) {
        showNotification("Please enter a denomination", "error");
        return;
      }

      // Get purpose name
      const purposeName =
        purposeSelect.options[purposeSelect.selectedIndex].textContent;
      const serialNumber = serialSelect.value;
      const reason = reasonTextarea.value || "No reason provided";

      // Add single row (1 stamp = 1 serial number)
      rowCounter++;
      const row = document.createElement("tr");
      row.innerHTML = `
        <td>${rowCounter}</td>
        <td>${serialNumber}</td>
        <td>${denominationValue}</td>
        <td>${purposeName}</td>
        <td>${reason}</td>
        <td>
          <button class="delete-btn" onclick="deleteRow(this)">
            <i class="fas fa-trash"></i>
          </button>
        </td>
      `;
      denominationsTableBody.appendChild(row);

      // Show the table section
      selectedDenominationsSection.style.display = "block";

      // Clear form fields
      clearFormFields();

      showNotification("Stamp added to the list!", "success");
    });
  }

  // NEXT button functionality
  window.proceedToConfirmation = function () {
    // Validate all required fields
    const validationResult = validateForm();
    if (!validationResult.isValid) {
      showNotification(validationResult.message, "error");

      // Highlight invalid fields
      const invalidFieldIds = getInvalidFieldIds(validationResult);
      highlightInvalidFields(invalidFieldIds);
      return;
    }

    const tableBody = document.getElementById("denominations-table-body");
    const rows = tableBody ? tableBody.querySelectorAll("tr") : [];

    if (rows.length === 0) {
      showNotification(
        "Please add at least one stamp before proceeding",
        "error"
      );
      return;
    }

    // Store form data in session storage
    storeFormData();

    // Navigate to confirmation page
    window.location.href = "/stamp/confirmation";
  };

  // Comprehensive form validation
  function validateForm() {
    // Check applicant through selection
    const applicantThrough = document.querySelector(
      'input[name="applicant_through"]:checked'
    );
    if (!applicantThrough) {
      return {
        isValid: false,
        message: "Please select whether you are applying as Self or Agent",
      };
    }

    // Get form values
    const applicantName = document.getElementById("name")?.value?.trim();
    const applicantContact = document.getElementById("contact")?.value?.trim();
    const applicantCnic = document.getElementById("cnic")?.value?.trim();
    const applicantEmail = document.getElementById("email")?.value?.trim();
    const applicantAddress = document.getElementById("address")?.value?.trim();

    // Validate applicant information
    if (!applicantName) {
      return {
        isValid: false,
        message: "Please enter your full name",
      };
    }

    if (!applicantContact) {
      return {
        isValid: false,
        message: "Please enter your contact number",
      };
    }

    // Validate contact number format (should be 11 digits, dashes allowed)
    const cleanContact = applicantContact.replace(/-/g, "");
    if (!/^\d{11}$/.test(cleanContact)) {
      return {
        isValid: false,
        message: "Please enter contact number with 11 digits",
      };
    }

    if (!applicantCnic) {
      return {
        isValid: false,
        message: "Please enter your CNIC number",
      };
    }

    // Validate CNIC format (should be like 12345-1234567-1)
    if (!/^\d{5}-\d{7}-\d{1}$/.test(applicantCnic)) {
      return {
        isValid: false,
        message: "Please enter CNIC in correct format (12345-1234567-1)",
      };
    }

    if (!applicantEmail) {
      return {
        isValid: false,
        message: "Please enter your email address",
      };
    }

    // Validate email format
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(applicantEmail)) {
      return {
        isValid: false,
        message: "Please enter a valid email address",
      };
    }

    if (!applicantAddress) {
      return {
        isValid: false,
        message: "Please enter your address",
      };
    }

    // If agent is selected, validate agent information
    if (applicantThrough.value === "agent") {
      const agentName = document.getElementById("agent_name")?.value?.trim();
      const agentContact = document
        .getElementById("agent_contact")
        ?.value?.trim();
      const agentCnic = document.getElementById("agent_cnic")?.value?.trim();
      const agentEmail = document.getElementById("agent_email")?.value?.trim();

      if (!agentName) {
        return {
          isValid: false,
          message: "Please enter agent name",
        };
      }

      if (!agentContact) {
        return {
          isValid: false,
          message: "Please enter agent contact number",
        };
      }

      // Validate agent contact number format (should be 11 digits, dashes allowed)
      const cleanAgentContact = agentContact.replace(/-/g, "");
      if (!/^\d{11}$/.test(cleanAgentContact)) {
        return {
          isValid: false,
          message: "Please enter agent contact number with 11 digits",
        };
      }

      // Agent CNIC and email are optional, but if provided, validate format
      if (agentCnic && !/^\d{5}-\d{7}-\d{1}$/.test(agentCnic)) {
        return {
          isValid: false,
          message:
            "Please enter agent CNIC in correct format (12345-1234567-1) or leave it empty",
        };
      }

      if (agentEmail && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(agentEmail)) {
        return {
          isValid: false,
          message: "Please enter a valid agent email address or leave it empty",
        };
      }
    }

    return {
      isValid: true,
      message: "All fields are valid",
    };
  }

  // Add visual validation feedback
  function highlightInvalidFields(fieldIds) {
    // Clear previous highlights
    const allFields = document.querySelectorAll(
      ".form-input, .form-select, .form-textarea"
    );
    allFields.forEach((field) => {
      field.style.borderBottomColor = "#e9ecef";
    });

    // Highlight invalid fields
    fieldIds.forEach((fieldId) => {
      const field = document.getElementById(fieldId);
      if (field) {
        field.style.borderBottomColor = "#e74c3c";
        field.focus();
      }
    });
  }

  // Get invalid field IDs based on validation error
  function getInvalidFieldIds(validationResult) {
    const message = validationResult.message.toLowerCase();

    if (message.includes("self or agent")) {
      return ["applicant_through_self", "applicant_through_agent"];
    }
    if (message.includes("full name")) {
      return ["name"];
    }
    if (message.includes("contact number") && !message.includes("agent")) {
      return ["contact"];
    }
    if (message.includes("cnic") && !message.includes("agent")) {
      return ["cnic"];
    }
    if (message.includes("email") && !message.includes("agent")) {
      return ["email"];
    }
    if (message.includes("address")) {
      return ["address"];
    }
    if (message.includes("agent name")) {
      return ["agent_name"];
    }
    if (message.includes("agent contact")) {
      return ["agent_contact"];
    }
    if (message.includes("agent cnic")) {
      return ["agent_cnic"];
    }
    if (message.includes("agent email")) {
      return ["agent_email"];
    }

    return [];
  }

  // Store form data for confirmation page
  function storeFormData() {
    const formData = {
      applicantThrough:
        document.querySelector('input[name="applicant_through"]:checked')
          ?.value || "",
      applicantName: document.getElementById("name")?.value || "",
      applicantContact: document.getElementById("contact")?.value || "",
      applicantCnic: document.getElementById("cnic")?.value || "",
      applicantEmail: document.getElementById("email")?.value || "",
      applicantAddress: document.getElementById("address")?.value || "",
      applicantRelation: document.getElementById("relation")?.value || "",
      applicantRelationName:
        document.getElementById("relation_name")?.value || "",
      agentName: document.getElementById("agent_name")?.value || "",
      agentContact: document.getElementById("agent_contact")?.value || "",
      agentCnic: document.getElementById("agent_cnic")?.value || "",
      agentEmail: document.getElementById("agent_email")?.value || "",
      stamps: getStampsData(),
    };

    sessionStorage.setItem("stampFormData", JSON.stringify(formData));
  }

  function getStampsData() {
    const tableBody = document.getElementById("denominations-table-body");
    const stamps = [];

    if (tableBody) {
      const rows = tableBody.querySelectorAll("tr");
      rows.forEach((row) => {
        const cells = row.querySelectorAll("td");
        if (cells.length >= 5) {
          stamps.push({
            sr: cells[0].textContent,
            serialNumber: cells[1].textContent,
            denomination: cells[2].textContent,
            purpose: cells[3].textContent,
            reason: cells[4].textContent,
          });
        }
      });
    }

    return stamps;
  }

  // Function to clear form fields after adding
  function clearFormFields() {
    document.getElementById("purpose").value = "";
    document.getElementById("serial_number").value = "";
    document.getElementById("serial_number_group").style.display = "none";
    document.getElementById("denomination_value").value = "";
    document.getElementById("denomination_type").value = "";
    document.getElementById("denomination_type").disabled = true;
    document.getElementById("others").checked = false;
    document.getElementById("reason").value = "";
    document.getElementById("no_of_stamps").value = "";
  }

  // Function to delete a row
  window.deleteRow = function (button) {
    const row = button.closest("tr");
    row.remove();

    // Update row numbers
    const rows = denominationsTableBody.querySelectorAll("tr");
    rows.forEach((row, index) => {
      row.querySelector("td:first-child").textContent = index + 1;
    });

    rowCounter = rows.length;

    // Hide table if no rows left
    if (rows.length === 0) {
      selectedDenominationsSection.style.display = "none";
      rowCounter = 0;
    }

    showNotification("Stamp removed from list", "success");
  };

  // Real-time field validation
  function setupFieldValidation() {
    const fields = [
      { id: "name", type: "text", required: true },
      { id: "contact", type: "contact", required: true },
      { id: "cnic", type: "cnic", required: true },
      { id: "email", type: "email", required: true },
      { id: "address", type: "text", required: true },
      { id: "agent_name", type: "text", required: false },
      { id: "agent_contact", type: "contact", required: false },
      { id: "agent_cnic", type: "cnic", required: false },
      { id: "agent_email", type: "email", required: false },
    ];

    fields.forEach((fieldConfig) => {
      const field = document.getElementById(fieldConfig.id);
      if (field) {
        field.addEventListener("blur", function () {
          validateField(field, fieldConfig);
        });

        field.addEventListener("input", function () {
          // Clear error styling when user starts typing
          if (field.style.borderBottomColor === "rgb(231, 76, 60)") {
            field.style.borderBottomColor = "#e9ecef";
          }
        });
      }
    });
  }

  function validateField(field, config) {
    const value = field.value.trim();

    if (config.required && !value) {
      field.style.borderBottomColor = "#e74c3c";
      return false;
    }

    if (value) {
      let isValid = true;

      switch (config.type) {
        case "email":
          isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
          break;
        case "contact":
          const cleanValue = value.replace(/-/g, "");
          isValid = /^\d{11}$/.test(cleanValue);
          break;
        case "cnic":
          isValid = /^\d{5}-\d{7}-\d{1}$/.test(value);
          break;
        default:
          isValid = true;
      }

      field.style.borderBottomColor = isValid ? "#4caf50" : "#e74c3c";
      return isValid;
    }

    field.style.borderBottomColor = "#e9ecef";
    return true;
  }

  // Initialize field validation
  setupFieldValidation();

  // Form validation
  const form = document.querySelector(".stamp-form");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      // Basic validation
      const requiredFields = form.querySelectorAll("[required]");
      let isValid = true;

      requiredFields.forEach((field) => {
        if (!field.value.trim()) {
          field.style.borderBottomColor = "#e74c3c";
          isValid = false;
        } else {
          field.style.borderBottomColor = "#4caf50";
        }
      });

      if (isValid) {
        showNotification("Form submitted successfully!", "success");
        // Here you would normally submit the form data
      } else {
        showNotification("Please fill in all required fields", "error");
      }
    });
  }
}

// ========================================
// SETTINGS PAGE FUNCTIONALITY
// ========================================

// Tab switching functionality
function initializeSettingsTabs() {
  const tabButtons = document.querySelectorAll(".tab-btn");
  const tabContents = document.querySelectorAll(".tab-content");

  tabButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const targetTab = button.getAttribute("data-tab");

      // Remove active class from all buttons and contents
      tabButtons.forEach((btn) => btn.classList.remove("active"));
      tabContents.forEach((content) => content.classList.remove("active"));

      // Add active class to clicked button and corresponding content
      button.classList.add("active");
      document.getElementById(`${targetTab}-tab`).classList.add("active");
    });
  });
}

// User management functions
function openAddUserModal() {
  const modal = new bootstrap.Modal(document.getElementById("addUserModal"));
  modal.show();
}

function editUser(userId) {
  // Show loading
  showLoading();

  // Fetch user data from the server
  fetch(`/settings/get-user?id=${userId}`)
    .then((response) => response.json())
    .then((data) => {
      hideLoading();
      if (data.success) {
        const userData = data.user;

        // Populate the edit form
        document.getElementById("edit_user_id").value = userData.id;
        document.getElementById("edit_username").value = userData.username;
        document.getElementById("edit_email").value = userData.email;
        document.getElementById("edit_fullname").value = userData.fullname;
        document.getElementById("edit_status").value = userData.status;

        // Clear password field
        document.getElementById("edit_password").value = "";

        // Show the modal
        const modal = new bootstrap.Modal(
          document.getElementById("editUserModal")
        );
        modal.show();
      } else {
        showNotification(data.message || "Error fetching user data", "error");
      }
    })
    .catch((error) => {
      hideLoading();
      showNotification("Error fetching user data: " + error.message, "error");
    });
}

function deleteUser(userId) {
  confirmAction(
    "Delete User",
    "Are you sure you want to delete this user? This action cannot be undone.",
    () => {
      // Show loading
      showLoading();

      // Make API call to delete user
      const formData = new FormData();
      formData.append("user_id", userId);

      fetch("/settings/delete-user", {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((data) => {
          hideLoading();
          if (data.success) {
            showNotification("User deleted successfully", "success");
            // Refresh the users table
            loadUsers();
          } else {
            showNotification(data.message || "Error deleting user", "error");
          }
        })
        .catch((error) => {
          hideLoading();
          showNotification("Error deleting user: " + error.message, "error");
        });
    }
  );
}

function saveNewUser() {
  const form = document.getElementById("addUserForm");
  const formData = new FormData(form);

  // Basic validation
  const requiredFields = ["username", "email", "password", "fullname"];
  let isValid = true;

  requiredFields.forEach((field) => {
    const input = form.querySelector(`[name="${field}"]`);
    if (!input.value.trim()) {
      input.classList.add("is-invalid");
      isValid = false;
    } else {
      input.classList.remove("is-invalid");
    }
  });

  if (!isValid) {
    showNotification("Please fill in all required fields", "error");
    return;
  }

  // Show loading
  showLoading();

  // Make API call to create user
  fetch("/settings/create-user", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      hideLoading();
      if (data.success) {
        showNotification("User created successfully", "success");
        // Close modal and reset form
        const modal = bootstrap.Modal.getInstance(
          document.getElementById("addUserModal")
        );
        modal.hide();
        form.reset();
        // Refresh the users table
        loadUsers();
      } else {
        showNotification(data.message || "Error creating user", "error");
      }
    })
    .catch((error) => {
      hideLoading();
      showNotification("Error creating user: " + error.message, "error");
    });
}

function updateUser() {
  const form = document.getElementById("editUserForm");
  const formData = new FormData(form);

  // Basic validation
  const requiredFields = ["username", "email", "fullname"];
  let isValid = true;

  requiredFields.forEach((field) => {
    const input = form.querySelector(`[name="${field}"]`);
    if (!input.value.trim()) {
      input.classList.add("is-invalid");
      isValid = false;
    } else {
      input.classList.remove("is-invalid");
    }
  });

  if (!isValid) {
    showNotification("Please fill in all required fields", "error");
    return;
  }

  // Show loading
  showLoading();

  // Make API call to update user
  fetch("/settings/update-user", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      hideLoading();
      if (data.success) {
        showNotification("User updated successfully", "success");
        // Close modal
        const modal = bootstrap.Modal.getInstance(
          document.getElementById("editUserModal")
        );
        modal.hide();
        // Refresh the users table
        loadUsers();
      } else {
        showNotification(data.message || "Error updating user", "error");
      }
    })
    .catch((error) => {
      hideLoading();
      showNotification("Error updating user: " + error.message, "error");
    });
}

function searchUsers() {
  const searchTerm = document.getElementById("user-search").value.toLowerCase();
  const tableBody = document.getElementById("users-table-body");
  const rows = tableBody.querySelectorAll("tr");

  rows.forEach((row) => {
    const text = row.textContent.toLowerCase();
    if (text.includes(searchTerm)) {
      row.style.display = "";
    } else {
      row.style.display = "none";
    }
  });
}

function filterUsers() {
  const statusFilter = document.getElementById("status-filter").value;
  const tableBody = document.getElementById("users-table-body");
  const rows = tableBody.querySelectorAll("tr");

  rows.forEach((row) => {
    let showRow = true;

    if (statusFilter) {
      const statusBadge = row.querySelector(".status-badge");
      if (
        !statusBadge ||
        !statusBadge.classList.contains(`status-${statusFilter}`)
      ) {
        showRow = false;
      }
    }

    row.style.display = showRow ? "" : "none";
  });
}

function loadUsers() {
  // Show loading
  showLoading();

  // Make API call to fetch users
  fetch("/settings/get-users")
    .then((response) => response.json())
    .then((data) => {
      hideLoading();
      if (data.success) {
        // Update the users table with real data
        updateUsersTable(data.users);
      } else {
        showNotification(data.message || "Error loading users", "error");
      }
    })
    .catch((error) => {
      hideLoading();
      showNotification("Error loading users: " + error.message, "error");
    });
}

function updateUsersTable(users) {
  const tableBody = document.getElementById("users-table-body");
  if (!tableBody) return;

  tableBody.innerHTML = "";

  users.forEach((user) => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${user.id}</td>
      <td>${user.username}</td>
      <td>${user.fullname}</td>
      <td>${user.email}</td>
      <td><span class="status-badge status-${user.status}">${
      user.status.charAt(0).toUpperCase() + user.status.slice(1)
    }</span></td>
      <td>${user.last_login || "Never"}</td>
      <td>${user.created_at}</td>
      <td>
        <div class="action-buttons">
          <button class="btn-action btn-edit" onclick="editUser(${
            user.id
          })" title="Edit User">
            <i class="fas fa-edit"></i>
          </button>
          <button class="btn-action btn-delete" onclick="deleteUser(${
            user.id
          })" title="Delete User">
            <i class="fas fa-trash"></i>
          </button>
        </div>
      </td>
    `;
    tableBody.appendChild(row);
  });
}

function saveSystemSettings() {
  // In a real application, you would make an API call to save system settings
  showNotification("System settings saved successfully", "success");
}

function saveSecuritySettings() {
  // In a real application, you would make an API call to save security settings
  showNotification("Security settings saved successfully", "success");
}

// Initialize settings page when DOM is loaded
function initializeSettingsPage() {
  if (document.querySelector(".settings-container")) {
    initializeSettingsTabs();

    // Add event listeners for search and filter
    const searchInput = document.getElementById("user-search");
    if (searchInput) {
      searchInput.addEventListener("input", searchUsers);
    }

    const statusFilter = document.getElementById("status-filter");
    if (statusFilter) {
      statusFilter.addEventListener("change", filterUsers);
    }

    // Add event listeners for save buttons
    const saveSystemBtn = document.querySelector(
      "#system-tab .btn-save-settings"
    );
    if (saveSystemBtn) {
      saveSystemBtn.addEventListener("click", saveSystemSettings);
    }

    const saveSecurityBtn = document.querySelector(
      "#security-tab .btn-save-settings"
    );
    if (saveSecurityBtn) {
      saveSecurityBtn.addEventListener("click", saveSecuritySettings);
    }
  }
}

// Export functions for global use
window.EStamp = {
  showNotification,
  formatCurrency,
  formatDate,
  formatDateTime,
  confirmAction,
  showLoading,
  hideLoading,
  initializeDashboard,
  initializeSettingsPage,
  openAddUserModal,
  editUser,
  deleteUser,
  saveNewUser,
  updateUser,
  searchUsers,
  filterUsers,
  loadUsers,
  saveSystemSettings,
  saveSecuritySettings,
};
