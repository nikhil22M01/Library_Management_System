/**
 * Library Management System - JavaScript
 * Handles form validation and interactivity
 */

// === MOBILE MENU TOGGLE ===
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });
    }
});

// === FORM VALIDATION FUNCTIONS ===

/**
 * Validate email format
 * @param {string} email - Email address to validate
 * @returns {boolean} - True if valid, false otherwise
 */
function validateEmail(email) {
    // Regular expression for email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Validate phone number (10 digits)
 * @param {string} phone - Phone number to validate
 * @returns {boolean} - True if valid, false otherwise
 */
function validatePhone(phone) {
    // Regular expression for 10-digit phone number
    const phoneRegex = /^[0-9]{10}$/;
    return phoneRegex.test(phone);
}

/**
 * Validate password strength
 * @param {string} password - Password to validate
 * @returns {boolean} - True if valid, false otherwise
 */
function validatePassword(password) {
    // Password must be at least 6 characters
    return password.length >= 6;
}

/**
 * Show error message for a form field
 * @param {string} fieldId - ID of the input field
 * @param {string} message - Error message to display
 */
function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorDiv = field.nextElementSibling;
    
    field.classList.add('error');
    if (errorDiv && errorDiv.classList.contains('error-message')) {
        errorDiv.textContent = message;
        errorDiv.classList.add('show');
    }
}

/**
 * Clear error message for a form field
 * @param {string} fieldId - ID of the input field
 */
function clearError(fieldId) {
    const field = document.getElementById(fieldId);
    const errorDiv = field.nextElementSibling;
    
    field.classList.remove('error');
    if (errorDiv && errorDiv.classList.contains('error-message')) {
        errorDiv.classList.remove('show');
    }
}

/**
 * Clear all errors in a form
 */
function clearAllErrors() {
    const errorFields = document.querySelectorAll('.error');
    errorFields.forEach(field => {
        field.classList.remove('error');
    });
    
    const errorMessages = document.querySelectorAll('.error-message');
    errorMessages.forEach(msg => {
        msg.classList.remove('show');
    });
}

// === REGISTRATION FORM VALIDATION ===
function validateRegistrationForm() {
    // Clear previous errors
    clearAllErrors();
    
    let isValid = true;
    
    // Get form values
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    // Validate name
    if (name === '') {
        showError('name', 'Name is required');
        isValid = false;
    } else if (name.length < 3) {
        showError('name', 'Name must be at least 3 characters');
        isValid = false;
    }
    
    // Validate email
    if (email === '') {
        showError('email', 'Email is required');
        isValid = false;
    } else if (!validateEmail(email)) {
        showError('email', 'Please enter a valid email address');
        isValid = false;
    }
    
    // Validate phone
    if (phone === '') {
        showError('phone', 'Phone number is required');
        isValid = false;
    } else if (!validatePhone(phone)) {
        showError('phone', 'Please enter a valid 10-digit phone number');
        isValid = false;
    }
    
    // Validate password
    if (password === '') {
        showError('password', 'Password is required');
        isValid = false;
    } else if (!validatePassword(password)) {
        showError('password', 'Password must be at least 6 characters');
        isValid = false;
    }
    
    // Validate confirm password
    if (confirmPassword === '') {
        showError('confirm_password', 'Please confirm your password');
        isValid = false;
    } else if (password !== confirmPassword) {
        showError('confirm_password', 'Passwords do not match');
        isValid = false;
    }
    
    return isValid;
}

// === LOGIN FORM VALIDATION ===
function validateLoginForm() {
    // Clear previous errors
    clearAllErrors();
    
    let isValid = true;
    
    // Get form values
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    
    // Validate email
    if (email === '') {
        showError('email', 'Email is required');
        isValid = false;
    } else if (!validateEmail(email)) {
        showError('email', 'Please enter a valid email address');
        isValid = false;
    }
    
    // Validate password
    if (password === '') {
        showError('password', 'Password is required');
        isValid = false;
    }
    
    return isValid;
}

// === ADD BOOK FORM VALIDATION ===
function validateBookForm() {
    // Clear previous errors
    clearAllErrors();
    
    let isValid = true;
    
    // Get form values
    const title = document.getElementById('title').value.trim();
    const author = document.getElementById('author').value.trim();
    const isbn = document.getElementById('isbn').value.trim();
    const quantity = document.getElementById('quantity').value;
    
    // Validate title
    if (title === '') {
        showError('title', 'Book title is required');
        isValid = false;
    }
    
    // Validate author
    if (author === '') {
        showError('author', 'Author name is required');
        isValid = false;
    }
    
    // Validate ISBN
    if (isbn === '') {
        showError('isbn', 'ISBN is required');
        isValid = false;
    } else if (isbn.length < 10) {
        showError('isbn', 'ISBN must be at least 10 characters');
        isValid = false;
    }
    
    // Validate quantity
    if (quantity === '' || quantity < 1) {
        showError('quantity', 'Quantity must be at least 1');
        isValid = false;
    }
    
    return isValid;
}

// === ISSUE BOOK FORM VALIDATION ===
function validateIssueForm() {
    // Clear previous errors
    clearAllErrors();
    
    let isValid = true;
    
    // Get form values
    const bookId = document.getElementById('book_id').value;
    const userId = document.getElementById('user_id').value;
    const issueDate = document.getElementById('issue_date').value;
    const dueDate = document.getElementById('due_date').value;
    
    // Validate book selection
    if (bookId === '') {
        showError('book_id', 'Please select a book');
        isValid = false;
    }
    
    // Validate user selection
    if (userId === '') {
        showError('user_id', 'Please select a user');
        isValid = false;
    }
    
    // Validate issue date
    if (issueDate === '') {
        showError('issue_date', 'Issue date is required');
        isValid = false;
    }
    
    // Validate due date
    if (dueDate === '') {
        showError('due_date', 'Due date is required');
        isValid = false;
    } else if (new Date(dueDate) <= new Date(issueDate)) {
        showError('due_date', 'Due date must be after issue date');
        isValid = false;
    }
    
    return isValid;
}

// === CONFIRMATION DIALOG ===
function confirmDelete(itemName) {
    return confirm(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`);
}

function confirmReturn(bookTitle) {
    return confirm(`Confirm return of "${bookTitle}"?`);
}

// === AUTO-HIDE ALERTS ===
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide success/error messages after 5 seconds
    const alerts = document.querySelectorAll('.success-message, .error-alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 500);
        }, 5000);
    });
});

// === REAL-TIME INPUT VALIDATION ===
document.addEventListener('DOMContentLoaded', function() {
    // Clear error when user starts typing
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            clearError(this.id);
        });
    });
});

// === SEARCH FUNCTIONALITY (for tables) ===
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const filter = input.value.toLowerCase();
    const table = document.getElementById(tableId);
    const rows = table.getElementsByTagName('tr');
    
    // Loop through all table rows (except header)
    for (let i = 1; i < rows.length; i++) {
        const row = rows[i];
        const cells = row.getElementsByTagName('td');
        let found = false;
        
        // Search in all cells
        for (let j = 0; j < cells.length; j++) {
            const cell = cells[j];
            if (cell.textContent.toLowerCase().indexOf(filter) > -1) {
                found = true;
                break;
            }
        }
        
        // Show/hide row based on search
        if (found) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}

// === PRINT FUNCTIONALITY ===
function printTable() {
    window.print();
}

// === DATE PICKER DEFAULT VALUES ===
document.addEventListener('DOMContentLoaded', function() {
    // Set today's date as default for issue date
    const issueDateInput = document.getElementById('issue_date');
    if (issueDateInput) {
        const today = new Date().toISOString().split('T')[0];
        issueDateInput.value = today;
        issueDateInput.min = today;
    }
    
    // Set due date minimum to today
    const dueDateInput = document.getElementById('due_date');
    if (dueDateInput) {
        const today = new Date().toISOString().split('T')[0];
        dueDateInput.min = today;
        
        // Set default due date to 14 days from today
        const dueDate = new Date();
        dueDate.setDate(dueDate.getDate() + 14);
        dueDateInput.value = dueDate.toISOString().split('T')[0];
    }
});

// === FORM SUBMIT HANDLERS ===
// These will be attached to forms in individual pages
// Example: <form onsubmit="return validateLoginForm()">
