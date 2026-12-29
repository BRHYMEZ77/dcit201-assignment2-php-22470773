<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 3

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $paymentMethod, float $amount): string
{
    $fee = $paymentMethod->getFee($amount);

    return sprintf(
        'Amount: GHS %.2f     Method: %s     Fee: GHS %.2f      Total: GHS %.2f',
        $amount,
        $paymentMethod->getName(),
        $fee,
        $amount + $fee
    );
}
