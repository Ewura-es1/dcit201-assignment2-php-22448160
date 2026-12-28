<?php

require_once __DIR__ . "/Student/StudentRecord.php";

require_once __DIR__ . "/Product/Product.php";
require_once __DIR__ . "/Product/FoodItem.php";
require_once __DIR__ . "/Product/ElectronicItem.php";
require_once __DIR__ . "/Product/SmartPhone.php";

use Student\StudentRecord;
use Product\Product;
use Product\FoodItem;
use Product\ElectronicItem;
use Product\SmartPhone;

echo "<pre>";

$student = new StudentRecord("12345678", "Ama");

echo "QUESTION 1: STUDENT ACADEMIC RECORD\n";
echo "===================================\n";

echo "\nAdding valid scores:\n";
var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 101", 75));
var_dump($student->addScore("DBMS 202", 60));

echo "\nTesting score above 100:\n";
var_dump($student->addScore("DCIT 301", 110));

echo "\nTesting duplicate course:\n";
var_dump($student->addScore("DCIT 201", 90));

echo "\nTesting badly formatted course code:\n";
var_dump($student->addScore("dcit201", 80));

echo "\nStudent name:\n";
echo $student->getName() . "\n";

echo "\nNumber of courses:\n";
echo $student->getCourseCount() . "\n";

echo "\nDCIT 201 score:\n";
echo $student->getScore("DCIT 201") . "\n";

echo "\nStudent average:\n";
echo $student->getAverage() . "\n";

echo "\nStudent grades:\n";
echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 101: " . $student->getGrade("MATH 101") . "\n";
echo "DBMS 202: " . $student->getGrade("DBMS 202") . "\n";
echo "DCIT 401: " . $student->getGrade("DCIT 401") . "\n";

echo "\nTesting empty name:\n";
try {
    $student->setName("   ");
} catch (\InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTesting private scores:\n";
try {
    var_dump($student->scores);
} catch (\Error $e) {
    echo "Error: Cannot access private scores.\n";
}

echo "\nTesting readonly student ID:\n";
try {
    $student->studentId = "87654321";
} catch (\Error $e) {
    echo "Error: Student ID cannot be changed.\n";
}

echo "\n\nQUESTION 2: CAMPUS SHOP PRODUCTS\n";
echo "=================================\n";

$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2025-10-15");

$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-06-30");

$electronic = new ElectronicItem("Laptop", 6500.00, "EL-001", 24);

$phone = new SmartPhone("Samsung Galaxy", 4500.00, "SP-001", 12, 256);

echo "\nPRODUCT SUMMARIES:\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nFOOD EXPIRY CHECK:\n";

$today = date("Y-m-d");

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk Powder expired: ";
var_dump($food2->isExpired($today));

echo "\nSMARTPHONE DISCOUNT:\n";

echo "Before discount:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "After 10% discount:\n";
echo $phone->getSummary() . "\n";

echo "\nINHERITANCE CHECK:\n";

echo "Is SmartPhone an instance of Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone a subclass of Product? ";
var_dump(is_subclass_of(SmartPhone::class, Product::class));

echo "Direct parent class of SmartPhone: ";
echo get_parent_class($phone) . "\n";

echo "\nALL TESTS COMPLETED\n";

echo "</pre>";

?>
