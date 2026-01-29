# Dynamic Website - User Roles & Dashboards

This document explains the dynamic role-based website structure implemented for Agro Farm.

## User Roles

The system has 3 main user types, each with their own dedicated dashboard and features:

### 1. **ADMIN** 👨‍💼
**Dashboard**: `admin-dashboard.html`

**Features:**
- Full system management and overview
- User management (Customers, Shareholders)
- Product inventory management
- Invoice management
- Financial reports and balance sheets
- System statistics and analytics

**Navigation:**
- Dashboard
- Customers Management
- Products Management
- Invoices
- Financial Reports

**Default Credentials:**
- Email: `mohiuddinsarker204@gmail.com`
- Password: `admin123`

---

### 2. **SHAREHOLDER** 📊
**Dashboard**: `shareholder-dashboard.html`

**Features:**
- Investment tracking
- Share percentage monitoring
- Business performance metrics
- Profit/Loss analysis
- Financial reports
- Revenue tracking

**Navigation:**
- Dashboard
- My Investment Details
- Financial Reports
- Account Information

**Default Credentials:**
- Email: `john@agrofarm.com`
- Password: `shareholder123`

---

### 3. **CUSTOMER** 👤
**Dashboard**: `customer-dashboard.html`

**Features:**
- Browse product catalog
- View and manage invoices
- Purchase history
- Account management
- Customer support access

**Navigation:**
- Dashboard
- Browse Products
- My Invoices
- Account Information

**Default Credentials:**
- Email: `jane@customer.com`
- Password: `customer123`

---

## How It Works

### Login Flow
1. User visits login page (`pages/login.html`)
2. Enters email and selects user type
3. System authenticates credentials via `api/login.php`
4. Creates session and stores user data in localStorage
5. **Redirects to appropriate dashboard based on user type:**
   - Admin → `admin-dashboard.html`
   - Shareholder → `shareholder-dashboard.html`
   - Customer → `customer-dashboard.html`

### Session Management
- Sessions are stored in browser's localStorage
- PHP sessions maintained on server side
- Automatic session verification prevents unauthorized access
- 30-minute timeout for inactive sessions

### Page Protection
- All pages check user authentication
- Unauthorized users redirected to login
- Role-based navigation prevents access to restricted areas
- Dynamic navigation links based on user role

---

## File Structure

```
pages/
├── login.html                    # Login page for all users
├── admin-dashboard.html         # Admin dashboard
├── customer-dashboard.html      # Customer dashboard
├── shareholder-dashboard.html   # Shareholder dashboard
├── products.html               # Product catalog
├── customers.html              # Customer management (Admin)
├── invoices.html               # Invoice management
├── balance-sheet.html          # Financial reports
└── shareholders.html           # Shareholder management (Admin)

api/
├── login.php                   # Authentication
├── logout.php                  # Logout
├── session_check.php           # Session verification
├── customers.php               # Customer API
├── products.php                # Product API
├── invoices.php                # Invoice API
├── shareholders.php            # Shareholder API
└── financial.php               # Financial API

assets/
├── script.js                   # Main JavaScript
├── page-protection.js          # Role-based access control
└── styles.css                  # Styling
```

---

## Features Implemented

### 1. **Role-Based Access Control**
- Each role has restricted access to specific pages
- Unauthorized access redirects to appropriate dashboard
- Navigation updates based on user role

### 2. **Dynamic Dashboards**
- **Admin**: Overview of all metrics (customers, products, invoices, shareholders)
- **Shareholder**: Investment tracking and financial metrics
- **Customer**: Product browsing and invoice management

### 3. **Session Management**
- Persistent login across page navigation
- Automatic session expiration after inactivity
- Secure logout functionality

### 4. **User Information Display**
- Personalized greeting with user name
- User type indication
- Account status and details

---

## Usage Instructions

### To Login as Admin:
1. Visit `http://localhost/Project/Agru-Farm-Website/pages/login.html`
2. Enter: `mohiuddinsarker204@gmail.com`
3. Password: `admin123`
4. Select: "Administrator"
5. Click Login → Redirects to Admin Dashboard

### To Login as Shareholder:
1. Visit login page
2. Enter: `john@agrofarm.com`
3. Password: `shareholder123`
4. Select: "Shareholder"
5. Click Login → Redirects to Shareholder Dashboard

### To Login as Customer:
1. Visit login page
2. Enter: `jane@customer.com`
3. Password: `customer123`
4. Select: "Customer"
5. Click Login → Redirects to Customer Dashboard

---

## Navigation Control

The system automatically shows/hides navigation items based on user role:

### Admin Navigation:
- Dashboard, Customers, Products, Invoices, Financial Reports

### Shareholder Navigation:
- Dashboard, My Investment, Financial Reports

### Customer Navigation:
- Dashboard, Browse Products, My Invoices

---

## API Endpoints Used

Each dashboard fetches real-time data from these endpoints:

- `GET /api/login.php` - Session verification
- `GET /api/customers.php/all` - All customers (Admin)
- `GET /api/products.php/all` - All products
- `GET /api/invoices.php/all` - All invoices
- `GET /api/invoices.php/customer/{id}` - Customer invoices
- `GET /api/shareholders.php/all` - All shareholders
- `GET /api/shareholders.php/{id}` - Shareholder details
- `GET /api/financial.php` - Financial metrics

---

## Security Features

1. **Session Protection**: Sessions checked on protected pages
2. **Role Verification**: User type verified before accessing pages
3. **Secure Logout**: Clears both server and client-side sessions
4. **Password Hashing**: All passwords hashed with bcrypt
5. **Input Sanitization**: All user inputs sanitized

---

## Next Steps / Future Enhancements

1. ✓ Create role-based dashboards
2. ✓ Implement dynamic navigation
3. ✓ Add session protection
4. ⬜ Add profile edit functionality
5. ⬜ Implement real-time notifications
6. ⬜ Add activity logging
7. ⬜ Create audit trails
8. ⬜ Implement two-factor authentication

---

## Support

For issues or questions about the dynamic user roles:
- Contact: `info@agrofarm.com`
- Phone: `+1 (555) 123-4567`
- Admin Email: `mohiuddinsarker204@gmail.com`
