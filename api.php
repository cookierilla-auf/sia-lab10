<?php
// Set the header to tell the browser this is JSON data
header('Content-Type: application/json');

// 1. DATABASE CONNECTION
$host = 'localhost';
$dbname = 'northwind';
$username = 'root'; 
$password = '';     

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

// 2. FETCH DATA
$response = [];

// Chart 1: Total Revenue
$sql1 = "SELECT YEAR(o.OrderDate) AS year, SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS total_revenue 
         FROM orders o JOIN order_details od ON o.OrderID = od.OrderID 
         GROUP BY YEAR(o.OrderDate) ORDER BY year";
$data1 = $pdo->query($sql1)->fetchAll(PDO::FETCH_ASSOC);
$response['revenue'] = [
    'labels' => array_column($data1, 'year'),
    'values' => array_column($data1, 'total_revenue')
];

// Chart 2: Monthly Demand
$sql2 = "SELECT DATE_FORMAT(o.OrderDate, '%Y-%m') AS month, SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS revenue 
         FROM orders o JOIN order_details od ON o.OrderID = od.OrderID 
         GROUP BY month ORDER BY month";
$data2 = $pdo->query($sql2)->fetchAll(PDO::FETCH_ASSOC);
$response['monthly'] = [
    'labels' => array_column($data2, 'month'),
    'values' => array_column($data2, 'revenue')
];

// Chart 3: Revenue by Product
$sql3 = "SELECT p.ProductName AS productname, SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS revenue 
         FROM products p JOIN order_details od ON p.ProductID = od.ProductID 
         GROUP BY p.ProductName ORDER BY revenue DESC LIMIT 11";
$data3 = $pdo->query($sql3)->fetchAll(PDO::FETCH_ASSOC);
$response['products'] = [
    'labels' => array_column($data3, 'productname'),
    'values' => array_column($data3, 'revenue')
];

// Chart 4: Top 10 Customers
$sql4 = "SELECT c.CompanyName AS companyname, SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS total_spent 
         FROM customers c JOIN orders o ON c.CustomerID = o.CustomerID 
         JOIN order_details od ON o.OrderID = od.OrderID 
         GROUP BY c.CompanyName ORDER BY total_spent DESC LIMIT 10";
$data4 = $pdo->query($sql4)->fetchAll(PDO::FETCH_ASSOC);
$response['customers'] = [
    'labels' => array_column($data4, 'companyname'),
    'values' => array_column($data4, 'total_spent')
];

// Calendar Data
$sql5 = "SELECT o.OrderID, c.CompanyName, o.OrderDate, SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS total_order_value 
        FROM orders o 
        JOIN customers c ON o.CustomerID = c.CustomerID 
        JOIN order_details od ON o.OrderID = od.OrderID 
        GROUP BY o.OrderID, c.CompanyName, o.OrderDate";
$orders = $pdo->query($sql5)->fetchAll(PDO::FETCH_ASSOC);

$events = [];
foreach ($orders as $order) {
    $formattedValue = number_format($order['total_order_value'], 2);
    $events[] = [
        'title' => $order['CompanyName'] . ' ($' . $formattedValue . ')',
        'start' => $order['OrderDate'],
        'allDay' => true
    ];
}
$response['calendar'] = $events;

// Output everything as a JSON string
echo json_encode($response);
?>