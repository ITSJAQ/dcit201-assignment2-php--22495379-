/**John Afotey Quaye
 22495379
 Question Number 2*/
 <?php

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');$milk = new FoodItem('Fresh Milk 1L', 28.50, 'FD-002', '2026-11-15');
$mouse = new ElectronicItem('Wireless Mouse', 145.00, 'EL-010', 12); $phone= new SmartPhone('Pixel 9a', 4800.00, 'PH-101', 24, 256);

echo $rice->getFoodSummary() . "\n";
echo $milk->getFoodSummary() . "\n";
echo $mouse->getElectronicSummary() . "\n";
echo $phone-> getSmartPhoneSummary() . "\n\n";

echo 'Rice expired on ' . $today . ' ? ' . ($rice->isExpired($today) ? ' Yes ' : ' No ') . "\n";
echo 'Milk expired on ' . $today . ' ? ' . ($milk->isExpired($today) ? ' Yes ' : ' No ') . "\n\n";

//Apply 10% discount to the phone and print again
$phone->applyDiscount(10);
echo "After 10% discount:\n";
echo $phone->getSmartPhoneSummary() . "\n\n";

//Inheritance checks

echo 'phone instanceof SmartPhone: ' . ($phone instanceof SmartPhone ? 'true' : 'false') . "\n";
echo 'phone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'true' : 'false') . "\n";
echo 'phone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'get_parent_class(SmartPhone): ' . get_parent_class($phone). "\n";
echo 'get_parent_class(ElectronicItem): ' . get_parent_class(ElectronicItem::class). "\n";