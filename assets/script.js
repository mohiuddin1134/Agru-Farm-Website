// Main JavaScript for Agro Farm Website

// API Configuration - Detect if we're in pages folder
const API_BASE_URL = window.location.pathname.includes('/pages/') ? '../api/' : 'api/';

// Global State
let currentUser = null;
let isLoggedIn = false;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    checkUserSession();
    attachEventListeners();
    // Only verify session with server if not on home/index page
    if (!window.location.pathname.includes('index.html') && !window.location.pathname.endsWith('/') && !window.location.pathname.endsWith('Project/Agru-Farm-Website/')) {
        verifySessionWithServer();
    }
}

// Session Management
function checkUserSession() {
    const user = localStorage.getItem('agro_farm_user');
    if (user) {
        try {
            currentUser = JSON.parse(user);
            isLoggedIn = true;
            updateUIForLoggedInUser();
        } catch (e) {
            console.error('Invalid user data in localStorage:', e);
            localStorage.removeItem('agro_farm_user');
        }
    }
}

// Verify session with server
function verifySessionWithServer() {
    if (!isLoggedIn) return;
    
    fetch(API_BASE_URL + 'login.php', {
        method: 'GET',
        credentials: 'include'
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Session is still valid on server
            console.log('Session verified');
        } else if (data.status === 'error') {
            // Session expired on server
            console.warn('Session expired on server');
            // Session expired, clear local storage
            localStorage.removeItem('agro_farm_user');
            isLoggedIn = false;
            currentUser = null;
        }
    })
    .catch(error => console.warn('Session verification failed:', error));
}

// Update UI for logged-in user
function updateUIForLoggedInUser() {
    const userName = currentUser.first_name + ' ' + currentUser.last_name;
    const userType = currentUser.user_type;
    
    // Update any elements that display user info
    const userElements = document.querySelectorAll('[data-user-name]');
    userElements.forEach(el => {
        el.textContent = userName;
    });
    
    const typeElements = document.querySelectorAll('[data-user-type]');
    typeElements.forEach(el => {
        el.textContent = userType.charAt(0).toUpperCase() + userType.slice(1);
    });
}

// Logout functionality
function logout() {
    // Call logout API
    fetch(API_BASE_URL + 'logout.php', {
        method: 'POST',
        credentials: 'include'
    })
    .then(response => response.json())
    .catch(error => console.error('Logout error:', error))
    .finally(() => {
        // Clear local storage regardless of API response
        localStorage.removeItem('agro_farm_user');
        currentUser = null;
        isLoggedIn = false;
        showSuccessNotification('Logged out successfully');
        // Redirect to home
        setTimeout(() => {
            window.location.href = '../index.html';
        }, 1000);
    });
}

// Attach logout buttons
function attachEventListeners() {
    const logoutButtons = document.querySelectorAll('.btn-logout');
    logoutButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to logout?')) {
                logout();
            }
        });
    });
}

// API Helper Functions
function apiCall(endpoint, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        }
    };

    if (data && (method === 'POST' || method === 'PUT')) {
        options.body = JSON.stringify(data);
    }

    return fetch(API_BASE_URL + endpoint, options)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .catch(error => {
            console.error('API Error:', error);
            showErrorNotification('An error occurred while communicating with the server');
            return { status: 'error', message: error.message };
        });
}

// Notification Functions
function showSuccessNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'success-message';
    notification.textContent = message;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '10000';
    notification.style.maxWidth = '400px';
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 4000);
}

function showErrorNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'error-message';
    notification.textContent = message;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '10000';
    notification.style.maxWidth = '400px';
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 4000);
}

// Format Currency
function formatCurrency(amount) {
    return '$' + parseFloat(amount || 0).toFixed(2);
}

// Format Date
function formatDate(date) {
    const d = new Date(date);
    return d.toLocaleDateString('en-US');
}

// Validation Functions
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validatePhone(phone) {
    const phoneRegex = /^[\d\s\-\+\(\)]+$/;
    return phoneRegex.test(phone) && phone.length >= 10;
}

// Form Validation
function validateLoginForm(formData) {
    if (!formData.email || !validateEmail(formData.email)) {
        showErrorNotification('Please enter a valid email address');
        return false;
    }
    
    if (!formData.password || formData.password.length < 6) {
        showErrorNotification('Password must be at least 6 characters');
        return false;
    }
    
    return true;
}

function validateRegisterForm(formData) {
    if (!formData.firstName || !formData.lastName) {
        showErrorNotification('First name and last name are required');
        return false;
    }
    
    if (!formData.email || !validateEmail(formData.email)) {
        showErrorNotification('Please enter a valid email address');
        return false;
    }
    
    if (formData.password !== formData.confirmPassword) {
        showErrorNotification('Passwords do not match');
        return false;
    }
    
    if (formData.password.length < 6) {
        showErrorNotification('Password must be at least 6 characters');
        return false;
    }
    
    return true;
}

// Login Functionality (to be implemented with backend)
function handleLogin(formData) {
    if (!validateLoginForm(formData)) {
        return;
    }
    
    // Placeholder for actual login logic
    console.log('Login attempt:', formData);
    showSuccessNotification('Login functionality to be fully integrated with backend authentication');
}

// Register Functionality (to be implemented with backend)
function handleRegister(formData) {
    if (!validateRegisterForm(formData)) {
        return;
    }
    
    // Placeholder for actual registration logic
    console.log('Register attempt:', formData);
    showSuccessNotification('Registration functionality to be fully integrated with backend');
}

// Data Display Helpers
function displayProducts(products, containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    container.innerHTML = '';
    
    if (!products || products.length === 0) {
        container.innerHTML = '<p>No products found</p>';
        return;
    }

    products.forEach(product => {
        const card = document.createElement('div');
        card.className = 'product-card';
        card.innerHTML = `
            <div class="product-image">🌾</div>
            <h3>${product.product_name}</h3>
            <p class="category">${product.category}</p>
            <p class="description">${product.description || 'No description'}</p>
            <p class="price">${formatCurrency(product.unit_price)}</p>
            <p class="stock">Stock: ${product.quantity_in_stock} units</p>
            <button class="btn btn-primary" onclick="buyProduct(${product.product_id})">Buy Now</button>
        `;
        container.appendChild(card);
    });
}

function displayInvoices(invoices, containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    container.innerHTML = '';
    
    if (!invoices || invoices.length === 0) {
        container.innerHTML = '<tr><td colspan="8" class="text-center">No invoices found</td></tr>';
        return;
    }

    invoices.forEach(invoice => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${invoice.invoice_number}</td>
            <td>${invoice.first_name} ${invoice.last_name}</td>
            <td>${invoice.product_name}</td>
            <td>${invoice.quantity}</td>
            <td>${formatCurrency(invoice.total_price)}</td>
            <td>${formatDate(invoice.sale_date)}</td>
            <td><span class="badge badge-${invoice.payment_status}">${invoice.payment_status.toUpperCase()}</span></td>
            <td><button class="btn btn-small" onclick="viewInvoice(${invoice.sales_id})">View</button></td>
        `;
        container.appendChild(row);
    });
}

function displayCustomers(customers, containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    container.innerHTML = '';
    
    if (!customers || customers.length === 0) {
        container.innerHTML = '<tr><td colspan="6" class="text-center">No customers found</td></tr>';
        return;
    }

    customers.forEach(customer => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${customer.first_name} ${customer.last_name}</td>
            <td>${customer.email}</td>
            <td>${customer.phone || 'N/A'}</td>
            <td>${customer.address || 'N/A'}</td>
            <td>${formatDate(customer.created_at)}</td>
            <td>
                <button class="btn btn-small" onclick="editCustomer(${customer.user_id})">Edit</button>
                <button class="btn btn-small btn-danger" onclick="deleteCustomer(${customer.user_id})">Delete</button>
            </td>
        `;
        container.appendChild(row);
    });
}

function displayShareholders(shareholders, containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    container.innerHTML = '';
    
    if (!shareholders || shareholders.length === 0) {
        container.innerHTML = '<tr><td colspan="6" class="text-center">No shareholders found</td></tr>';
        return;
    }

    shareholders.forEach(sh => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${sh.first_name} ${sh.last_name}</td>
            <td>${sh.email}</td>
            <td>${parseFloat(sh.share_percentage).toFixed(2)}%</td>
            <td>${formatCurrency(sh.investment_amount)}</td>
            <td>${formatDate(sh.investment_date)}</td>
            <td><span class="badge badge-success">${sh.status.toUpperCase()}</span></td>
        `;
        container.appendChild(row);
    });
}

// Utility Functions for Number Formatting
function formatNumber(num) {
    return parseFloat(num || 0).toFixed(2);
}

// Export functionality helper
function exportToCSV(data, filename) {
    const csv = convertToCSV(data);
    downloadCSV(csv, filename);
}

function convertToCSV(data) {
    if (!data || !data.length) return '';
    
    const headers = Object.keys(data[0]);
    const rows = data.map(row => headers.map(header => row[header]).join(','));
    
    return [headers.join(','), ...rows].join('\n');
}

function downloadCSV(csv, filename) {
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

// Print functionality
function printTable(tableId) {
    const printWindow = window.open('', '', 'height=400,width=800');
    const tableContent = document.getElementById(tableId).innerHTML;
    
    printWindow.document.write('<html><head><title>Print</title>');
    printWindow.document.write('<link rel="stylesheet" href="assets/styles.css">');
    printWindow.document.write('</head><body>');
    printWindow.document.write(tableContent);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

// Search functionality
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;
    
    input.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        
        for (let i = 0; i < rows.length; i++) {
            const text = rows[i].textContent.toLowerCase();
            rows[i].style.display = text.includes(filter) ? '' : 'none';
        }
    });
}

// Calculate totals
function calculateTotal(data, field) {
    return data.reduce((sum, item) => sum + parseFloat(item[field] || 0), 0);
}

// Date utilities
function getCurrentDate() {
    const today = new Date();
    return today.toISOString().split('T')[0];
}

function getMonthStartDate() {
    const today = new Date();
    return new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0];
}

function getYearStartDate() {
    const today = new Date();
    return new Date(today.getFullYear(), 0, 1).toISOString().split('T')[0];
}

// Status Color Helper
function getStatusColor(status) {
    switch(status.toLowerCase()) {
        case 'paid':
        case 'active':
        case 'success':
            return 'success';
        case 'pending':
            return 'warning';
        case 'failed':
        case 'inactive':
            return 'danger';
        default:
            return 'secondary';
    }
}

// Export to PDF helper (requires external library)
function exportToPDF(elementId, filename) {
    alert('PDF export functionality requires additional library integration');
}
