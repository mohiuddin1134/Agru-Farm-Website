# PHP Database Guide for Agro Farm

## Database Connection Basics

### Connecting to MySQL with PHP

```php
<?php
// Method 1: MySQLi (Recommended)
$connection = new mysqli("localhost", "root", "", "agro_farm_db");

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
?>
```

## CRUD Operations

### CREATE (Insert Data)

```php
// Insert a new customer
$firstName = "John";
$lastName = "Doe";
$email = "john@example.com";

$sql = "INSERT INTO users (first_name, last_name, email, user_type) 
        VALUES ('$firstName', '$lastName', '$email', 'customer')";

if ($connection->query($sql) === TRUE) {
    $newId = $connection->insert_id;
    echo "New record created. ID: " . $newId;
} else {
    echo "Error: " . $sql . "<br>" . $connection->error;
}
```

### READ (Fetch Data)

```php
// Fetch all customers
$sql = "SELECT * FROM users WHERE user_type = 'customer'";
$result = $connection->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["user_id"] . " - Name: " . $row["first_name"] . "<br>";
    }
} else {
    echo "0 results";
}
```

### UPDATE (Modify Data)

```php
// Update customer information
$userId = 1;
$newPhone = "+1234567890";

$sql = "UPDATE users SET phone = '$newPhone' WHERE user_id = $userId";

if ($connection->query($sql) === TRUE) {
    echo "Record updated successfully";
} else {
    echo "Error: " . $connection->error;
}
```

### DELETE (Remove Data)

```php
// Delete a customer
$userId = 1;

$sql = "DELETE FROM users WHERE user_id = $userId";

if ($connection->query($sql) === TRUE) {
    echo "Record deleted successfully";
} else {
    echo "Error: " . $connection->error;
}
```

## Common Queries for Agro Farm

### Business Analytics

```php
// Total Sales Amount
$sql = "SELECT SUM(total_price) as total_sales 
        FROM sales_invoices 
        WHERE payment_status = 'paid'";

// Total Expenses
$sql = "SELECT SUM(total_price) as total_expenses 
        FROM purchase_invoices 
        WHERE payment_status = 'paid'";

// Profit/Loss
$sql = "SELECT 
        (SELECT SUM(total_price) FROM sales_invoices WHERE payment_status = 'paid') as income,
        (SELECT SUM(total_price) FROM purchase_invoices WHERE payment_status = 'paid') as expenses";

// Customer Purchases
$sql = "SELECT users.first_name, users.last_name, COUNT(*) as total_purchases
        FROM users
        LEFT JOIN sales_invoices ON users.user_id = sales_invoices.user_id
        GROUP BY users.user_id";

// Product Inventory Status
$sql = "SELECT product_name, quantity_in_stock, unit_price
        FROM products
        WHERE quantity_in_stock < 10
        ORDER BY quantity_in_stock ASC";
```

### Shareholder Analytics

```php
// All Active Shareholders
$sql = "SELECT s.*, u.first_name, u.last_name, u.email
        FROM shareholders s
        JOIN users u ON s.user_id = u.user_id
        WHERE s.status = 'active'
        ORDER BY s.share_percentage DESC";

// Shareholder Dividend Calculation
$sql = "SELECT 
        u.first_name,
        u.last_name,
        s.share_percentage,
        s.investment_amount,
        (SELECT SUM(total_price) FROM sales_invoices WHERE payment_status = 'paid') * (s.share_percentage / 100) as profit_share
        FROM shareholders s
        JOIN users u ON s.user_id = u.user_id";
```

## Best Practices

### 1. Use Prepared Statements (Prevent SQL Injection)

```php
// Safer method using prepared statements
$stmt = $connection->prepare("INSERT INTO users (first_name, last_name, email) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $firstName, $lastName, $email);

$firstName = "John";
$lastName = "Doe";
$email = "john@example.com";

$stmt->execute();
```

### 2. Sanitize User Input

```php
// Always sanitize input
$userInput = $_GET['search'];
$sanitized = $connection->real_escape_string($userInput);

$sql = "SELECT * FROM products WHERE product_name LIKE '%$sanitized%'";
```

### 3. Use Transactions

```php
// Start transaction
$connection->begin_transaction();

try {
    // Multiple related queries
    $connection->query("INSERT INTO sales_invoices ...");
    $connection->query("UPDATE products SET quantity_in_stock = ...");
    
    // Commit if all succeed
    $connection->commit();
    echo "Transaction successful";
} catch (Exception $e) {
    // Rollback if any fails
    $connection->rollback();
    echo "Transaction failed: " . $e->getMessage();
}
```

### 4. Use Indexes for Performance

```sql
-- Already created in database.sql
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_sale_date ON sales_invoices(sale_date);
CREATE INDEX idx_product_category ON products(category);
```

## JSON Response Format

```php
// Standard API response format
function jsonResponse($status, $message, $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => $status,      // 'success' or 'error'
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Usage
if ($result->num_rows > 0) {
    jsonResponse('success', 'Data retrieved', $result->fetch_all(MYSQLI_ASSOC));
} else {
    jsonResponse('error', 'No data found');
}
```

## Error Handling

```php
try {
    // Database operation
    $result = $connection->query($sql);
    
    if (!$result) {
        throw new Exception("Query failed: " . $connection->error);
    }
} catch (Exception $e) {
    // Log error
    error_log($e->getMessage());
    
    // Send error response
    http_response_code(500);
    jsonResponse('error', 'An error occurred');
}
```

## Connection Closing

```php
// Close connection when done
$connection->close();
```

## Database Design Notes

### Relationships
- Users can be customers, shareholders, or admins
- Shareholders belong to users
- Sales invoices reference customers (users) and products
- Purchase invoices reference products and suppliers
- Payments reference either sales or purchase invoices

### Data Types
- Dates: DATE format (YYYY-MM-DD)
- Currency: DECIMAL(15, 2) for precision
- Status: ENUM for predefined values
- Passwords: VARCHAR(255) for hashed values

### Constraints
- Primary Keys: Each table has unique ID
- Foreign Keys: Maintain referential integrity
- NOT NULL: Required fields
- UNIQUE: Email addresses

## Performance Optimization

1. **Use LIMIT for large datasets**
   ```php
   $sql = "SELECT * FROM users LIMIT 10 OFFSET 0";
   ```

2. **Index frequently searched columns**
   ```sql
   CREATE INDEX idx_email ON users(email);
   ```

3. **Use aggregation functions**
   ```php
   $sql = "SELECT COUNT(*) as total FROM users";
   ```

4. **Cache frequently accessed data**
   ```php
   $cacheKey = 'products_list';
   if ($cache->exists($cacheKey)) {
       $products = $cache->get($cacheKey);
   } else {
       $products = fetchProducts();
       $cache->set($cacheKey, $products, 3600);
   }
   ```

## Backup and Restore

### Backup Database
```bash
mysqldump -u root -p agro_farm_db > backup.sql
```

### Restore Database
```bash
mysql -u root -p agro_farm_db < backup.sql
```

---

**Happy Farming! 🌾**
