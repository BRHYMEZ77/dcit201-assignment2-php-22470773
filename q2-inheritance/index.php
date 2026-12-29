<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 2
require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice    = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-31');
$milk    = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-11-15');
$charger = new ElectronicItem('USB-C Charger', 85.00, 'EL-001', 6);
$phone   = new SmartPhone('Galaxy A15', 1800.00, 'SP-001', 12, 128);

echo " Product summaries \n";
foreach ([$rice, $milk, $charger, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = '2026-12-29';

echo "\n Expiry check (today: $today) \n";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ': ' . ($food->isExpired($today) ? 'Expired' : 'Not expired') . "\n";
}

echo "\n 10% discount on the phone \n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

echo "\n Is a SmartPhone a Product? \n";
echo 'SmartPhone instanceof SmartPhone:     ';
var_dump($phone instanceof SmartPhone);
echo 'SmartPhone instanceof ElectronicItem: ';
var_dump($phone instanceof ElectronicItem);
echo 'SmartPhone instanceof Product:        ';
var_dump($phone instanceof Product);
echo 'Parent of SmartPhone:     ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(get_parent_class($phone)) . "\n";
