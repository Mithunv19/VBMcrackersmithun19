<?php
require_once("includes/product_img_helper.php");

echo "Test 1: Root level, existing image path in DB\n";
echo "Input: (c001, images/crackerimg/Classis-color-spackerls-scaled.jpg, '')\n";
echo "Output: " . getProductImage('c001', 'images/crackerimg/Classis-color-spackerls-scaled.jpg', '') . "\n\n";

echo "Test 2: Admin level, existing image path in DB\n";
echo "Input: (c001, images/crackerimg/Classis-color-spackerls-scaled.jpg, '../')\n";
echo "Output: " . getProductImage('c001', 'images/crackerimg/Classis-color-spackerls-scaled.jpg', '../') . "\n\n";

echo "Test 3: Root level, missing DB image but matching code file (c100)\n";
echo "Input: (c100, '', '')\n";
echo "Output: " . getProductImage('c100', '', '') . "\n\n";

echo "Test 4: Admin level, missing DB image but matching code file (c100)\n";
echo "Input: (c100, '', '../')\n";
echo "Output: " . getProductImage('c100', '', '../') . "\n\n";

echo "Test 5: Fallback to logo\n";
echo "Input: (nonexistent, '', '')\n";
echo "Output: " . getProductImage('nonexistent', '', '') . "\n\n";
?>
