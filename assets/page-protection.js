/**
 * Page Protection & Role-Based Access Control
 * Include this script in pages that require authentication
 */

// Protect a page by requiring a specific user type
function protectPage(requiredUserType) {
    const user = JSON.parse(localStorage.getItem('agro_farm_user') || '{}');
    
    // If no user logged in, redirect to login
    if (!user.user_id) {
        window.location.href = 'login.html';
        return false;
    }
    
    // If user type doesn't match, redirect to their dashboard
    if (requiredUserType && user.user_type !== requiredUserType) {
        let redirectUrl;
        switch(user.user_type) {
            case 'admin':
                redirectUrl = 'admin-dashboard.html';
                break;
            case 'shareholder':
                redirectUrl = 'shareholder-dashboard.html';
                break;
            case 'customer':
                redirectUrl = 'customer-dashboard.html';
                break;
            default:
                redirectUrl = 'login.html';
        }
        window.location.href = redirectUrl;
        return false;
    }
    
    return true;
}

// Get current user info
function getCurrentUser() {
    const user = JSON.parse(localStorage.getItem('agro_farm_user') || 'null');
    if (!user) {
        window.location.href = 'login.html';
    }
    return user;
}

// Check if user is admin
function isAdmin() {
    const user = JSON.parse(localStorage.getItem('agro_farm_user') || '{}');
    return user.user_type === 'admin';
}

// Check if user is shareholder
function isShareholder() {
    const user = JSON.parse(localStorage.getItem('agro_farm_user') || '{}');
    return user.user_type === 'shareholder';
}

// Check if user is customer
function isCustomer() {
    const user = JSON.parse(localStorage.getItem('agro_farm_user') || '{}');
    return user.user_type === 'customer';
}

// Update navigation based on user role
function updateNavigation() {
    const user = JSON.parse(localStorage.getItem('agro_farm_user') || '{}');
    
    if (!user.user_id) {
        return; // No user logged in
    }

    const navLinks = document.querySelectorAll('.nav-links');
    navLinks.forEach(nav => {
        const userType = user.user_type;
        
        // Hide/show nav items based on role
        if (userType === 'admin') {
            // Admin sees all items
        } else if (userType === 'shareholder') {
            // Shareholders see limited items
            const customerLink = nav.querySelector('a[href="customers.html"]');
            if (customerLink) customerLink.style.display = 'none';
        } else if (userType === 'customer') {
            // Customers see limited items
            const adminLink = nav.querySelector('a[href="admin-dashboard.html"]');
            const shareholderLink = nav.querySelector('a[href="shareholders.html"]');
            if (adminLink) adminLink.style.display = 'none';
            if (shareholderLink) shareholderLink.style.display = 'none';
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateNavigation();
});
