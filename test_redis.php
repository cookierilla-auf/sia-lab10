<?php
// Include Composer's autoloader so PHP knows where to find the Predis library
require 'vendor/autoload.php';

// Start a timer to measure performance
$startTime = microtime(true);

// 1. Connect to Redis using Predis
$redis = new Predis\Client([
    'scheme' => 'tcp',
    'host'   => '127.0.0.1',
    'port'   => 6379,
]);

// Define a unique name for our cached data
$cacheKey = 'northwind_calendar_data';

// =========================================================
// CODE THAT RETRIEVES DATA FROM REDIS
// =========================================================
$cachedData = $redis->get($cacheKey);

if ($cachedData) {
    // Data exists in Redis! Decode it and use it.
    $events = json_decode($cachedData, true);
    $dataSource = "Redis Cache";

} else {
    // =========================================================
    // CODE THAT SAVES DATA TO REDIS (Fallback to MySQL)
    // =========================================================
    $pdo = new PDO("mysql:host=localhost;dbname=northwind;charset=utf8", "root", "");
    
    // Run the heavy SQL Query
    $sql = "SELECT o.OrderID, c.CompanyName, o.OrderDate, SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS total_order_value 
            FROM orders o JOIN customers c ON o.CustomerID = c.CustomerID 
            JOIN order_details od ON o.OrderID = od.OrderID 
            GROUP BY o.OrderID, c.CompanyName, o.OrderDate";
    $orders = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    // Format the data
    $events = [];
    foreach ($orders as $order) {
        $events[] = [
            'title' => $order['CompanyName'] . ' ($' . number_format($order['total_order_value'], 2) . ')',
            'start' => $order['OrderDate'],
            'allDay' => true
        ];
    }
    
    // Save the formatted JSON string to Redis for 1 hour (3600 seconds)
    $redis->setex($cacheKey, 3600, json_encode($events));
    $dataSource = "MySQL Database";
}

// Stop the timer
$endTime = microtime(true);
$executionTime = ($endTime - $startTime) * 1000; // Convert to milliseconds

// Display the results so you can see the performance difference
echo "<h3>Performance Test</h3>";
echo "<strong>Data Source:</strong> " . $dataSource . "<br>";
echo "<strong>Execution Time:</strong> " . round($executionTime, 2) . " milliseconds<br>";
?>