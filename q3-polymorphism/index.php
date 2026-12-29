<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 3

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount), PHP_EOL;
    $totalFees += $payment->getFee($amount);
}

printf('Total fees: GHS %.2f%s', $totalFees, PHP_EOL);

try {
    new MobileMoney(Network::Telecel, '12345');
    echo 'Error: the invalid number was accepted.', PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ', $e->getMessage(), PHP_EOL;
}