<?php
declare(strict_types=1);
// Name: Prince Kyei Baffour
// Student ID: 22440987
// Question 2

require_once __DIR__. '/FoodItem.php';
require_once __DIR__. '/ElectronicItem.php';
require_once __DIR__. '/SmartPhone.php';



 $expiredFood = new FoodItem("Milk 1L", 25.00, "FD-002", "2024-01-01");
 $freshFood = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-12-31");
 $electronic = new ElectronicItem("Blender", 350.00, "EL-001", 12);
 $phone = new SmartPhone("Samsung A15", 1800.00, "SP-001", 24, 128);

 echo $expiredFood->getSummary() . "\n";
 echo $freshFood->getSummary() . "\n";
 echo $electronic->getSummary() . "\n";
 echo $phone->getSummary() . "\n";

 echo "Expired food expired? " . ($expiredFood->isExpired("2026-12-27") ? "Yes" : "No") . "\n";
 echo "Fresh food expired? " . ($freshFood->isExpired("2026-12-27") ? "Yes" : "No") . "\n";

 $phone->applyDiscount(10.0);
 echo "After 10% discount: " . $phone->getSummary() . "\n";

 echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? "Yes" : "No") . "\n";
 echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";
 echo "Parent class of ElectronicItem: " . get_parent_class('ElectronicItem') . "\n";


 j
 