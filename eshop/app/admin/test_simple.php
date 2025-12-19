<?php
require_once '../../core/init.php';

if (!Eshop::isAdmin()) {
    die('Not admin');
}

echo "<h2>Test Add Item - Detailed</h2>";

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>1. Testing Book object creation:</h3>";
try {
    $book = new Book('Class Test Book', 'Class Test Author', 777, 2024);
    echo "Book object created successfully<br>";
    echo "Title: " . $book->getTitle() . "<br>";
    echo "Author: " . $book->getAuthor() . "<br>";
    echo "Price: " . $book->getPrice() . "<br>";
    echo "Pubyear: " . $book->getPubyear() . "<br>";
} catch (Exception $e) {
    echo "Book creation FAILED: " . $e->getMessage() . "<br>";
    exit;
}

echo "<h3>2. Testing Eshop::addItemToCatalog:</h3>";
try {
    $result = Eshop::addItemToCatalog($book);
    echo "Method returned: " . ($result ? 'TRUE' : 'FALSE') . "<br>";
} catch (Exception $e) {
    echo "Method threw exception: " . $e->getMessage() . "<br>";
}

echo "<h3>3. Checking database:</h3>";
$db = Eshop::getDB();
$stmt = $db->query("SELECT * FROM catalog WHERE title LIKE '%Class Test%'");
$books = $stmt->fetchAll();
echo "Found " . count($books) . " test books<br>";
foreach ($books as $b) {
    echo "ID: {$b['id']}, Title: {$b['title']}<br>";
}
?>