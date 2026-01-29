# 🌾 Agro Farm - Business Management System

A comprehensive web-based farm and business management system designed for agricultural businesses, investment groups, and farm operations. Built with PHP, MySQL, HTML5, CSS3, and JavaScript.

## Features

### 🏢 Business Management
- **Customer Portal**: Browse products, make purchases, track invoices
- **Shareholder Dashboard**: Monitor investments, track profits, view business metrics
- **Product Management**: Manage inventory of farm products (cows, milk, animals, goods)
- **Invoice System**: Professional purchase and sales invoice management
- **Financial Reporting**: Complete balance sheets and financial statements
- **Admin Panel**: System administration and user management

### 📊 Key Modules

1. **Customers Section**
   - Customer registration and profile management
   - Product browsing and purchasing
   - Invoice tracking and payment management
   - Purchase history

2. **Shareholders Section**
   - Investment tracking
   - Profit & loss monitoring
   - Share percentage tracking
   - Business performance analytics

3. **Products Management**
   - Categories: Cows, Milk, Animals, Farm Goods
   - Inventory tracking
   - Price management
   - Supplier information

4. **Invoicing System**
   - Purchase Invoices (supplier purchases)
   - Sales Invoices (customer sales)
   - Payment status tracking
   - Payment method recording

5. **Financial Reports**
   - Balance Sheet
   - Income Statement
   - Profit/Loss Analysis
   - Asset and Liability Tracking

## Requirements

- **Web Server**: Apache/PHP Server
- **PHP**: Version 7.4 or higher
- **Database**: MySQL 5.7+ or MariaDB
- **Browser**: Modern browser supporting HTML5, CSS3, ES6 JavaScript

## Installation Guide

### Step 1: Setup Web Server

1. **Install XAMPP** (if not already installed)
   - Download from https://www.apachefriends.org
   - Extract to your preferred location
   - Start Apache and MySQL services

2. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `agro_farm_db`
   - Leave it empty (tables will be created by installer)

### Step 2: Setup Project Files

1. **Extract Project**
   - Extract the Agro Farm files to `C:\xampp\htdocs\Agru-Farm-Website\`

2. **Configure Database Connection**
   - Open `config.php`
   - Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'agro_farm_db');
   ```

### Step 3: Initialize Database

1. **Run Installation Script**
   - Navigate to http://localhost/Agru-Farm-Website/install.php
   - Click "Install Database" to create all tables
   - Click "Insert Sample Data" to add test data

2. **Verify Installation**
   - Check if tables are created in phpMyAdmin
   - Sample users should be available for login

## Project Structure

```
Agru-Farm-Website/
├── index.html                 # Home page
├── config.php                 # Database configuration
├── install.php                # Setup/installation script
├── database.sql               # Database schema
├── assets/
│   ├── styles.css            # Main stylesheet
│   └── script.js             # Main JavaScript functionality
├── api/
│   ├── products.php          # Products API
│   ├── customers.php         # Customers API
│   ├── invoices.php          # Invoices API
│   ├── shareholders.php      # Shareholders API
│   └── financial.php         # Financial reports API
└── pages/
    ├── login.html            # Login page
    ├── register.html         # Registration page
    ├── products.html         # Products catalog
    ├── invoices.html         # Invoices management
    ├── customers.html        # Customers management
    ├── shareholders.html     # Shareholders information
    └── balance-sheet.html    # Financial reports
```

## Default Test Credentials

After running the installation script, use these credentials:

### Admin User
- **Email**: mohiuddinsarker204@gmail.com
- **Password**: admin123
- **Role**: Administrator (full system access)

### Shareholder User
- **Email**: john@agrofarm.com
- **Password**: shareholder123
- **Role**: Shareholder (investment tracking)
- **Share**: 30% | **Investment**: $50,000

### Customer User
- **Email**: jane@customer.com
- **Password**: customer123
- **Role**: Customer (shopping and invoices)

⚠️ **Change these credentials immediately in production!**

## Database Schema

### Users Table
- user_id (PK)
- first_name, last_name
- email, phone
- address
- user_type (customer, shareholder, admin)
- password_hash
- created_at, updated_at

### Shareholders Table
- shareholder_id (PK)
- user_id (FK)
- share_percentage
- investment_amount
- investment_date
- status (active, inactive)

### Products Table
- product_id (PK)
- product_name
- category (cow, milk, animal, goods)
- description
- unit_price
- quantity_in_stock
- supplier

### Sales Invoices Table
- sales_id (PK)
- invoice_number
- user_id (FK) - customer
- product_id (FK)
- quantity
- unit_price
- total_price
- sale_date
- payment_status (paid, pending, partial)
- payment_method
- notes

### Purchase Invoices Table
- purchase_id (PK)
- invoice_number
- product_id (FK)
- supplier_name
- quantity
- unit_price
- total_price
- purchase_date
- payment_status
- notes

### Balance Sheet Table
- sheet_id (PK)
- financial_period
- total_income
- total_expenses
- total_assets
- total_liabilities
- profit_loss

### Payments Table
- payment_id (PK)
- sales_id (FK) - optional
- purchase_id (FK) - optional
- amount
- payment_date
- payment_method
- reference_number
- notes

## API Endpoints

### Products API
- `GET /api/products.php/all` - Get all products
- `GET /api/products.php/{id}` - Get product by ID
- `POST /api/products.php` - Create new product
- `PUT /api/products.php/{id}` - Update product
- `DELETE /api/products.php/{id}` - Delete product

### Customers API
- `GET /api/customers.php/all` - Get all customers
- `GET /api/customers.php/{id}` - Get customer by ID
- `POST /api/customers.php` - Register new customer
- `PUT /api/customers.php/{id}` - Update customer

### Invoices API
- `GET /api/invoices.php/all` - Get all invoices
- `GET /api/invoices.php/{id}` - Get invoice by ID
- `POST /api/invoices.php` - Create new invoice
- `PUT /api/invoices.php/{id}` - Update invoice status

### Shareholders API
- `GET /api/shareholders.php/all` - Get all shareholders
- `GET /api/shareholders.php/{id}` - Get shareholder by ID
- `GET /api/shareholders.php/performance` - Get business performance
- `POST /api/shareholders.php` - Add new shareholder
- `PUT /api/shareholders.php/{id}` - Update shareholder

### Financial API
- `GET /api/financial.php/balance-sheet` - Get balance sheet
- `GET /api/financial.php/income-statement` - Get income statement
- `GET /api/financial.php/summary` - Get financial summary
- `POST /api/financial.php/update-sheet` - Update balance sheet

## Usage Guide

### For Customers
1. Register an account or login
2. Browse available products
3. Make purchases
4. View and track your invoices
5. Track payment status

### For Shareholders
1. Login with shareholder credentials
2. View your investment details
3. Monitor business performance
4. Track profit and loss
5. View financial summaries

### For Administrators
1. Manage all users (customers, shareholders, admins)
2. Manage products and inventory
3. Create and manage invoices
4. Generate financial reports
5. System configuration

## Security Recommendations

1. **Change Default Credentials**: Update all test user passwords
2. **Use HTTPS**: Enable SSL/TLS in production
3. **Database Backups**: Regular backups of the database
4. **Access Control**: Implement proper user role management
5. **Input Validation**: All forms have basic validation
6. **SQL Injection Prevention**: Uses parameterized queries
7. **Delete install.php**: Remove after setup for security

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running
- Check database credentials in config.php
- Verify database exists in MySQL

### 404 Not Found Errors
- Ensure files are in correct directories
- Check file paths in HTML/JavaScript
- Clear browser cache

### API Errors
- Check browser console for error messages
- Verify database tables are created
- Check PHP error logs

### Login Issues
- Verify credentials are correct (case-sensitive for email)
- Check user_type field in database
- Clear browser cookies/cache

## Performance Optimization

- Database indexes are created on frequently queried columns
- Implement caching for product lists
- Optimize image loading
- Minify CSS and JavaScript in production

## Future Enhancements

- Email notifications for invoices
- SMS notifications for payments
- Mobile app development
- Advanced reporting and analytics
- Automated invoice generation
- Payment gateway integration (Stripe, PayPal)
- Multi-language support
- User role customization
- Data import/export features
- Audit trail and logging

## Support and Maintenance

For issues, errors, or feature requests:
1. Check the troubleshooting section
2. Review error logs in browser console
3. Contact the development team

## License

This project is proprietary software for Agro Farm Business Management.

## Version

**Current Version**: 1.0.0
**Last Updated**: January 2026

---

**🌾 Agro Farm - Growing Business Together!**
