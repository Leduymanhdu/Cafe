<?php
require_once 'core/Database.php';
require_once 'models/Review.php';

$db = new Database();
$review = new Review();

// Test get reviews
$reviews = $review->getProductReviews(13); // Product ID 13

echo "Number of reviews: " . count($reviews) . "\n\n";

if (!empty($reviews)) {
    echo "First review keys:\n";
    print_r(array_keys($reviews[0]));
    
    echo "\n\nFirst review data:\n";
    print_r($reviews[0]);
}
?>
