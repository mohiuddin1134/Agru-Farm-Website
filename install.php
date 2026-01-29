<?php
/**
 * Agro Farm Setup/Installation Script
 * Run this once to initialize the database and create initial data
 */

require_once 'config.php';

$setupMessage = '';
$setupStatus = 'info';

// Check if setup is already complete
if (isset($_GET['action']) && $_GET['action'] === 'install') {
    $setupMessage .= installDatabase();
} elseif (isset($_GET['action']) && $_GET['action'] === 'sample_data') {
    $setupMessage .= insertSampleData();
}

function installDatabase() {
    global $conn;
    $message = '';
    
    // Read and execute database.sql
    $sqlFile = file_get_contents('database.sql');
    
    // Split statements by semicolon
    $statements = explode(';', $sqlFile);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            if ($conn->query($statement) !== TRUE) {
                return "<div class='error-message'>Error executing query: " . $conn->error . "</div>";
            }
        }
    }
    
    return "<div class='success-message'>✓ Database tables created successfully!</div>";
}

function insertSampleData() {
    global $conn;
    $message = '';
    
    // Insert sample products
    $products = [
        ['Dairy Cow', 'cow', 'Healthy dairy cow for milk production', 2500.00, 10, 'Local Farms'],
        ['Fresh Milk', 'milk', 'Fresh organic milk, 1 liter', 5.50, 100, 'Farm'],
        ['Chicken', 'animal', 'Healthy laying hen', 15.00, 50, 'Farm'],
        ['Goat', 'animal', 'Young goat for dairy production', 200.00, 20, 'Local Breeder'],
        ['Farm Equipment', 'goods', 'Quality farming tools and equipment', 150.00, 30, 'Equipment Supplier'],
        ['Organic Vegetables', 'goods', 'Fresh farm vegetables', 10.00, 200, 'Farm']
    ];
    
    foreach ($products as $product) {
        $sql = "INSERT INTO products (product_name, category, description, unit_price, quantity_in_stock, supplier)
                VALUES ('{$product[0]}', '{$product[1]}', '{$product[2]}', {$product[3]}, {$product[4]}, '{$product[5]}')";
        if ($conn->query($sql) === TRUE) {
            $message .= "✓ Added product: {$product[0]}<br>";
        } else {
            $message .= "✗ Error adding product: {$product[0]}<br>";
        }
    }
    
    // Insert sample admin user
    $admin_password = password_hash('admin123', PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (first_name, last_name, email, phone, user_type, password_hash)
            VALUES ('Admin', 'User', 'mohiuddinsarker204@gmail.com', '+1234567890', 'admin', '$admin_password')";
    
    if ($conn->query($sql) === TRUE) {
        $message .= "✓ Added admin user (Email: mohiuddinsarker204@gmail.com, Password: admin123)<br>";
    } else {
        $message .= "✗ Error adding admin user<br>";
    }
    
    // Insert sample shareholder
    $shareholder_password = password_hash('shareholder123', PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (first_name, last_name, email, phone, user_type, password_hash)
            VALUES ('John', 'Shareholder', 'john@agrofarm.com', '+9876543210', 'shareholder', '$shareholder_password')";
    
    if ($conn->query($sql) === TRUE) {
        $user_id = $conn->insert_id;
        $sql = "INSERT INTO shareholders (user_id, share_percentage, investment_amount, investment_date, status)
                VALUES ($user_id, 30.00, 50000.00, '2025-01-01', 'active')";
        if ($conn->query($sql) === TRUE) {
            $message .= "✓ Added shareholder: John Shareholder (Share: 30%, Investment: \$50,000)<br>";
        }
    }
    
    // Insert sample customer
    $customer_password = password_hash('customer123', PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (first_name, last_name, email, phone, address, user_type, password_hash)
            VALUES ('Jane', 'Customer', 'jane@customer.com', '+1111111111', '123 Main St', 'customer', '$customer_password')";
    
    if ($conn->query($sql) === TRUE) {
        $message .= "✓ Added sample customer: Jane Customer<br>";
    }
    
    return "<div class='success-message'>Sample data inserted successfully!<br><br>$message</div>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agro Farm - Setup</title>
    <link rel="stylesheet" href="assets/styles.css">
    <style>
        .setup-container {
            max-width: 800px;
            margin: 50px auto;
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .setup-container h1 {
            color: #2c3e50;
            margin-bottom: 2rem;
            text-align: center;
        }
        .setup-step {
            margin: 1.5rem 0;
            padding: 1.5rem;
            background-color: #f9f9f9;
            border-left: 5px solid #2ecc71;
            border-radius: 4px;
        }
        .setup-step h3 {
            color: #2ecc71;
            margin-bottom: 1rem;
        }
        .setup-step p {
            margin: 0.5rem 0;
            color: #34495e;
        }
        .setup-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }
        .setup-info {
            background-color: #ecf0f1;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
            border-left: 4px solid #3498db;
        }
        .message {
            margin: 1rem 0;
            padding: 1rem;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <h1>🌾 Agro Farm - Setup Wizard</h1>
        
        <?php if ($setupMessage): ?>
            <?php echo $setupMessage; ?>
            <hr style="margin: 2rem 0;">
        <?php endif; ?>
        
        <div class="setup-step">
            <h3>Step 1: Database Installation</h3>
            <p>This will create all necessary database tables for the Agro Farm system.</p>
            <p><strong>Tables to be created:</strong></p>
            <ul>
                <li>users</li>
                <li>shareholders</li>
                <li>products</li>
                <li>purchase_invoices</li>
                <li>sales_invoices</li>
                <li>payments</li>
                <li>balance_sheet</li>
            </ul>
            <div class="setup-buttons">
                <a href="?action=install" class="btn btn-primary">Install Database</a>
            </div>
        </div>

        <div class="setup-step">
            <h3>Step 2: Insert Sample Data</h3>
            <p>Add sample products, users, shareholders, and customers to the database for testing.</p>
            <p><strong>Sample data includes:</strong></p>
            <ul>
                <li>6 products (cows, milk, animals, equipment)</li>
                <li>Admin user (admin@agrofarm.com)</li>
                <li>Sample shareholder</li>
                <li>Sample customer</li>
            </ul>
            <div class="setup-buttons">
                <a href="?action=sample_data" class="btn btn-secondary">Insert Sample Data</a>
            </div>
        </div>

        <div class="setup-info">
            <h4>📌 Database Configuration</h4>
            <p><strong>Host:</strong> <?php echo DB_HOST; ?></p>
            <p><strong>Database:</strong> <?php echo DB_NAME; ?></p>
            <p><strong>User:</strong> <?php echo DB_USER; ?></p>
            <p>If connection fails, update the credentials in <code>config.php</code></p>
        </div>

        <div class="setup-info">
            <h4>👤 Test Credentials</h4>
            <p><strong>Admin:</strong><br>
            Email: mohiuddinsarker204@gmail.com<br>
            Password: admin123</p>
            
            <p><strong>Shareholder:</strong><br>
            Email: john@agrofarm.com<br>
            Password: shareholder123</p>
            
            <p><strong>Customer:</strong><br>
            Email: jane@customer.com<br>
            Password: customer123</p>
        </div>

        <div class="setup-info">
            <h4>⚠️ Important Notes</h4>
            <ul>
                <li>Make sure XAMPP or your PHP server is running</li>
                <li>MySQL/MariaDB must be running and database "<strong><?php echo DB_NAME; ?></strong>" must exist</li>
                <li>Delete or rename this file after setup for security</li>
                <li>Test credentials should be changed in production</li>
            </ul>
        </div>

        <div style="margin-top: 2rem; text-align: center;">
            <p><a href="index.html" class="btn btn-secondary">Return to Home</a></p>
        </div>
    </div>
</body>
</html>
