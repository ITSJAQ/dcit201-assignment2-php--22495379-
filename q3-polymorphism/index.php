/**John Afotey Quaye
 22495379
 Question Number 3*/
 <?php

declare(strict_types=1);

require_once __DIR__. '/Network.php';
require_once __DIR__. '/MobileMoney.php';
require_once __DIR__. '/CardPayment.php';
require_once __DIR__. '/CashPayment.php';
require_once __DIR__. '/BankTransfer.php';
require_once __DIR__. '/checkout.php';

$amount = 200.00;
/** @var PaymentMethod[] $methods  */
$methods = [
    new MobileMoney(Network::MTN, '0241234568'),
    new CardPayment('4532 9607 4567 3648'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
    ];

    $totalFees = 0.0;

    foreach ($methods as $method){
        echo checkout($method, $amount) . "\n";
        $totalFees += $method->getFee($amount);
        }
    echo sprintf("\nTotal of all fees: GHS %.2f\n\n", $totalFees);

    //  Validation test: invalid mobile money number
    try{
        new MobileMoney(Network::Telecel, '241234568');
        } catch (InvalidArgumentException $e){
            echo 'Invalid mobile money test: '. $e->getMessage() . "\n";
            }
