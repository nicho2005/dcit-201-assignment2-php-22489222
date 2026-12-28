<?php

declare(strict_types=1);

// Name: Nicholas
// Student ID: 22489222
// Question 2: Inheritance - Test Program

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCTS\n";
echo "====================\n\n";


$food1 = new FoodItem(
    "Bread",
    20.00,
    "FD-001",
    "2026-12-20"
);

$food2 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-002",
    "2027-12-20"
);


$electronic = new ElectronicItem(
    "Laptop",
    4500.00,
    "EL-001",
    24
);


$phone = new SmartPhone(
    "Samsung Galaxy",
    3500.00,
    "SP-001",
    12,
    256
);


echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";


echo "\nFOOD EXPIRY CHECK\n";

var_dump($food1->isExpired("2026-12-28"));
var_dump($food2->isExpired("2026-12-28"));


echo "\nSMARTPHONE DISCOUNT\n";

$phone->applyDiscount(10);

echo "New Price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";


echo "\nINHERITANCE CHECK\n";

var_dump($phone instanceof Product);

echo get_parent_class($phone) . "\n";


echo "\nSMARTPHONE SKU: " . $phone->getSku() . "\n";