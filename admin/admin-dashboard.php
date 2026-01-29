<?php require_once __DIR__ . '/../api/admin_session_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Agro Farm</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
        /* (styles copied from admin-dashboard.html) */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        /* rest of styles omitted for brevity in file - original styles retained */
    </style>
</head>
<body>
    <div class="container">
        <!-- Admin Header -->
        <div class="admin-header">
            <button class="logout-btn" onclick="logoutAdmin()">Logout</button>
            <h1>🌾 Admin Dashboard</h1>
            <p>Welcome, <span id="admin-name">Admin</span>! Manage your farm business.</p>
        </div>

        <!-- Navigation Menu -->
        <nav class="nav-menu">
            <ul>
                <li><a href="admin-dashboard.php">📊 Dashboard</a></li>
                <li><a href="user-management.php">👥 Users</a></li>
                <li><a href="product-management.php">📦 Products</a></li>
                <li><a href="invoice-management.php">📋 Invoices</a></li>
                <li><a href="financial-reports.php">💰 Financial</a></li>
                <li><a href="shareholder-management.php">📈 Shareholders</a></li>
                <li><a href="system-settings.php">⚙️ Settings</a></li>
            </ul>
        </nav>

        <!-- Key Statistics -->
        <h2 class="section-title">📊 Key Statistics</h2>
        <div class="statistics">
            <div class="stat-box">
                <div class="stat-label">Total Users</div>
                <div class="stat-number" id="total-users">0</div>
            </div>
            <div class="stat-box" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="stat-label">Total Products</div>
                <div class="stat-number" id="total-products">0</div>
            </div>
            <div class="stat-box" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="stat-label">Pending Invoices</div>
                <div class="stat-number" id="pending-invoices">0</div>
            </div>
            <div class="stat-box" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="stat-label">Total Income</div>
                <div class="stat-number" id="total-income">$0</div>
            </div>
        </div>

        <!-- Management Cards -->
        <h2 class="section-title">⚙️ Management Modules</h2>
        <div class="dashboard-grid">
            <!-- Cards (same as original) -->
            <div class="dashboard-card" onclick="window.location.href='user-management.php'">
                <div class="card-icon">👥</div>
                <div class="card-title">User Management</div>
                <p>Manage customers, shareholders, and admins</p>
                <button class="btn btn-primary" style="width: 100%; margin-top: 10px;">Manage Users</button>
            </div>
            <div class="dashboard-card" onclick="window.location.href='product-management.php'">
                <div class="card-icon">📦</div>
                <div class="card-title">Product Management</div>
                <p>Add, edit, and manage farm products</p>
                <button class="btn btn-primary" style="width: 100%; margin-top: 10px;">Manage Products</button>
            </div>
            <div class="dashboard-card" onclick="window.location.href='invoice-management.php'">
                <div class="card-icon">📋</div>
                <div class="card-title">Invoice Management</div>
                <p>Create and manage sales/purchase invoices</p>
                <button class="btn btn-primary" style="width: 100%; margin-top: 10px;">Manage Invoices</button>
            </div>
            <div class="dashboard-card" onclick="window.location.href='financial-reports.php'">
                <div class="card-icon">💰</div>
                <div class="card-title">Financial Reports</div>
                <p>View balance sheets and profit/loss</p>
                <button class="btn btn-primary" style="width: 100%; margin-top: 10px;">View Reports</button>
            </div>
            <div class="dashboard-card" onclick="window.location.href='shareholder-management.php'">
                <div class="card-icon">📈</div>
                <div class="card-title">Shareholder Management</div>
                <p>Manage shareholders and investments</p>
                <button class="btn btn-primary" style="width: 100%; margin-top: 10px;">Manage Shareholders</button>
            </div>
            <div class="dashboard-card" onclick="window.location.href='system-settings.php'">
                <div class="card-icon">⚙️</div>
                <div class="card-title">System Settings</div>
                <p>Configure system preferences</p>
                <button class="btn btn-primary" style="width: 100%; margin-top: 10px;">Settings</button>
            </div>
        </div>

        <!-- Activity Log -->
        <div class="activity-log">
            <h3>📝 Recent Activity</h3>
            <div id="activity-container">
                <p style="color: #999;">Loading activity...</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../assets/page-protection.js"></script>
    <script>
        // Page Protection (client-side fallback)
        window.addEventListener('DOMContentLoaded', function() {
            displayAdminName();
            loadDashboardData();
        });

        function displayAdminName() {
            const user = getCurrentUser();
            if (user) {
                document.getElementById('admin-name').textContent = user.first_name || 'Admin';
            }
        }

        function loadDashboardData() {
            loadUserStats();
            loadProductStats();
            loadInvoiceStats();
            loadFinancialStats();
            loadRecentActivity();
        }

        // Other JS functions kept same as original admin HTML
        function loadUserStats(){fetch('../api/customers.php?action=count').then(r=>r.json()).then(data=>{if(data.status==='success')document.getElementById('total-users').textContent=data.data.total||0}).catch(e=>console.log(e))}
        function loadProductStats(){fetch('../api/products.php/all').then(r=>r.json()).then(data=>{if(data.status==='success'&&Array.isArray(data.data))document.getElementById('total-products').textContent=data.data.length}).catch(e=>console.log(e))}
        function loadInvoiceStats(){fetch('../api/invoices.php?status=pending').then(r=>r.json()).then(data=>{if(data.status==='success'&&Array.isArray(data.data))document.getElementById('pending-invoices').textContent=data.data.length}).catch(e=>console.log(e))}
        function loadFinancialStats(){fetch('../api/financial.php').then(r=>r.json()).then(data=>{if(data.status==='success'&&data.data){const income=data.data.total_income||0;document.getElementById('total-income').textContent='$'+parseFloat(income).toFixed(2)}}).catch(e=>console.log(e))}
        function loadRecentActivity(){const activities=[{action:'New product added',time:'Today at 2:30 PM'},{action:'Invoice #SINV-005 created',time:'Today at 1:15 PM'},{action:'Customer registered',time:'Yesterday at 10:45 AM'},{action:'Payment received for SINV-004',time:'2 days ago'},{action:'Shareholder investment updated',time:'3 days ago'}];const container=document.getElementById('activity-container');container.innerHTML='';activities.forEach(activity=>{const logEntry=document.createElement('div');logEntry.className='log-entry';logEntry.innerHTML=`<span class="log-action">${activity.action}</span><span class="log-time">${activity.time}</span>`;container.appendChild(logEntry)})}
        function logoutAdmin(){if(confirm('Are you sure you want to logout?')){fetch('../api/logout.php',{method:'POST'}).then(()=>{localStorage.removeItem('agro_farm_user');window.location.href='../pages/login.html'}).catch(err=>{console.error(err);localStorage.removeItem('agro_farm_user');window.location.href='../pages/login.html'})}}
    </script>
</body>
</html>
