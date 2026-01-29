# Agro Farm - Quick Reference Guide

## 🚀 Quick Start (5 Minutes)

### 1. Start the Server
```
- Open XAMPP Control Panel
- Click "Start" next to Apache
- Click "Start" next to MySQL
```

### 2. Create Database
```
- Go to http://localhost/phpmyadmin
- Create new database: agro_farm_db
```

### 3. Run Installation
```
- Visit http://localhost/Agru-Farm-Website/install.php
- Click "Install Database"
- Click "Insert Sample Data"
```

### 4. Login
```
- Admin: admin@agrofarm.com / admin123
- Customer: jane@customer.com / customer123
- Shareholder: john@agrofarm.com / shareholder123
```

---

## 📁 File Structure

```
Agru-Farm-Website/
├── index.html                 ← Home page
├── config.php                 ← Database settings
├── install.php                ← Run this first!
├── database.sql               ← Database schema
├── README.md                  ← Full documentation
├── api/                       ← REST APIs
│   ├── products.php
│   ├── customers.php
│   ├── invoices.php
│   ├── shareholders.php
│   └── financial.php
├── pages/                     ← Web pages
│   ├── login.html
│   ├── register.html
│   ├── products.html
│   ├── invoices.html
│   ├── customers.html
│   ├── shareholders.html
│   └── balance-sheet.html
└── assets/                    ← Resources
    ├── styles.css
    └── script.js
```

---

## 🗄️ Database Tables Quick Reference

### Users (Customers, Shareholders, Admins)
```sql
SELECT * FROM users;
SELECT * FROM users WHERE user_type = 'customer';
SELECT * FROM users WHERE user_type = 'shareholder';
```

### Products
```sql
SELECT * FROM products;
SELECT * FROM products WHERE category = 'cow';
SELECT * FROM products WHERE quantity_in_stock < 5;
```

### Sales Invoices
```sql
SELECT * FROM sales_invoices;
SELECT * FROM sales_invoices WHERE payment_status = 'pending';
SELECT SUM(total_price) FROM sales_invoices;
```

### Shareholders
```sql
SELECT * FROM shareholders;
SELECT u.first_name, s.share_percentage 
FROM shareholders s JOIN users u ON s.user_id = u.user_id;
```

### Financial Data
```sql
SELECT * FROM balance_sheet;
SELECT SUM(total_income) FROM balance_sheet;
```

---

## 🔌 API Endpoints Quick Reference

### Products
```
GET  /api/products.php/all          → Get all products
POST /api/products.php              → Add product
```

### Customers
```
GET  /api/customers.php/all         → Get all customers
POST /api/customers.php             → Register customer
```

### Invoices
```
GET  /api/invoices.php/all          → Get all invoices
POST /api/invoices.php              → Create invoice
```

### Shareholders
```
GET  /api/shareholders.php/all      → Get all shareholders
POST /api/shareholders.php          → Add shareholder
```

### Financial
```
GET  /api/financial.php/summary     → Financial summary
GET  /api/financial.php/balance-sheet → Balance sheet
```

---

## 👥 User Types & Access

### Customer
- ✓ View Products
- ✓ Make Purchases
- ✓ View Own Invoices
- ✓ Track Payments
- ✗ Cannot manage system

### Shareholder
- ✓ View Investments
- ✓ View Profit/Loss
- ✓ View Business Performance
- ✓ Track Shares
- ✗ Cannot make transactions

### Admin
- ✓ Full System Access
- ✓ Manage Users
- ✓ Manage Products
- ✓ View All Reports
- ✓ System Settings

---

## 🔧 Common Tasks

### Add a New Product
```
1. Login as Admin
2. Go to Products Admin Page
3. Click "Add Product"
4. Fill in details
5. Save
```

### Create an Invoice
```
1. Go to Invoices page
2. Click "Create Invoice"
3. Select Customer
4. Select Product
5. Enter Quantity
6. Save
```

### Check Financial Status
```
1. Go to Balance Sheet page
2. View Total Income
3. View Total Expenses
4. Check Profit/Loss
```

### Register New Customer
```
1. Go to Register page
2. Fill in email and password
3. Submit
4. Login with new credentials
```

---

## ⚠️ Important Notes

### Security
- Change default passwords immediately
- Delete install.php after setup
- Keep MySQL updated
- Use HTTPS in production
- Don't share database credentials

### Database
- Regular backups recommended
- Check database size monthly
- Archive old invoices periodically
- Monitor unused products

### Performance
- Clear browser cache if issues
- Restart XAMPP if slow
- Check database integrity
- Optimize queries in API

---

## 🐛 Troubleshooting

### Can't Access Website?
```
✓ Apache running? Check XAMPP Control Panel
✓ Database running? Check XAMPP Control Panel
✓ Correct URL? http://localhost/Agru-Farm-Website/
```

### Database Error?
```
✓ MySQL running?
✓ Database exists? (agro_farm_db)
✓ Credentials in config.php correct?
✓ Tables created? Run install.php
```

### API Not Working?
```
✓ Check browser console (F12)
✓ Verify endpoint URL
✓ Check request method (GET/POST)
✓ Verify JSON format
```

### Login Failed?
```
✓ Email is case-sensitive
✓ Password is case-sensitive
✓ User type selected correctly
✓ Account exists in database
```

---

## 📞 Key Contacts

### Database
- Host: localhost
- User: root
- Password: (empty)
- Database: agro_farm_db

### Admin Contact
- Email: mohiuddinsarker204@gmail.com
- Password: admin123

---

## 📚 Documentation Files

| File | Purpose |
|------|---------|
| README.md | Complete documentation |
| XAMPP-SETUP.md | XAMPP installation guide |
| PHP-DATABASE-GUIDE.md | Database operations |
| QUICK-REFERENCE.md | This file! |

---

## 🌾 Module Features Summary

| Module | Features |
|--------|----------|
| **Customers** | Register, Browse Products, Purchase, Track Invoices |
| **Products** | Add/Edit/Delete, Manage Inventory, Track Stock |
| **Invoices** | Create Sales/Purchase, Track Payments, Payment Status |
| **Shareholders** | Track Investment, Monitor P&L, View Shares, Analytics |
| **Financial** | Balance Sheet, Income Statement, Profit Analysis |
| **Admin** | User Management, Product Management, Reports |

---

## 🎯 Next Steps

1. ✓ Install XAMPP
2. ✓ Create database
3. ✓ Run install.php
4. ✓ Login with test account
5. ✓ Explore features
6. ✓ Change default passwords
7. ✓ Add real data
8. ✓ Configure for production

---

**Made with 🌾 for Agricultural Businesses**

Last Updated: January 2026 | Version: 1.0.0
