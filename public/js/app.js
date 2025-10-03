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

// Export functions for global use
window.EStamp = {
  showNotification,
  formatCurrency,
  formatDate,
  formatDateTime,
  confirmAction,
  showLoading,
  hideLoading,
};
